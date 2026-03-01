# SPEC #05 - Cancelamento de NF-e

**Prioridade:** ⭐⭐ Alta
**Estimativa:** 4h
**Depende de:** SPEC #01, #02
**Status:** ⚪ Aguardando

---

## Objetivo

Implementar funcionalidade completa de cancelamento de NF-e, permitindo que vendas autorizadas possam ser canceladas dentro do prazo legal (24h após autorização).

---

## Contexto

Após uma NF-e ser autorizada, ela pode ser cancelada em até 24 horas (conforme legislação). O cancelamento deve:
- Enviar evento de cancelamento para SEFAZ
- Atualizar status da NFe para `CANCELADA`
- Registrar evento no histórico
- Salvar XML do evento de cancelamento
- Validar regras de negócio (prazo, status)

---

## Arquitetura

```
[Fiscal Detail Page]
  ↓ (click "Cancelar NFe")
[Modal de Confirmação]
  ↓ (confirma + justificativa)
[POST /api/fiscal/nfe/{vendaId}/cancelar]
  ↓ (valida regras)
  ↓ (cria OutboxJob tipo CANCELAR_NFE)
[Worker Poll]
  ↓ (processa job)
[Fiscal Service - cancelarNfe()]
  ↓ (sped-nfe → SEFAZ)
[Atualiza NFe → CANCELADA]
  ↓
[Salva XML do evento]
```

---

## Validações de Negócio

### Regras de Cancelamento

```typescript
// src/lib/fiscal/rules.ts

export interface CancelamentoGate {
  allowed: boolean
  reason?: string
}

export function checkCancelamentoGate(nfe: {
  status: string
  dataAutorizacao: Date | null
}): CancelamentoGate {

  // 1. Apenas NF-e AUTORIZADA pode ser cancelada
  if (nfe.status !== 'AUTORIZADA') {
    return {
      allowed: false,
      reason: 'Apenas NF-e AUTORIZADA pode ser cancelada'
    }
  }

  // 2. Validar prazo de 24h
  if (!nfe.dataAutorizacao) {
    return {
      allowed: false,
      reason: 'Data de autorização não encontrada'
    }
  }

  const now = new Date()
  const diff = now.getTime() - nfe.dataAutorizacao.getTime()
  const hoursElapsed = diff / (1000 * 60 * 60)

  if (hoursElapsed > 24) {
    return {
      allowed: false,
      reason: `Prazo expirado. Cancelamento permitido apenas em até 24h (${hoursElapsed.toFixed(1)}h)`
    }
  }

  return { allowed: true }
}
```

---

## Implementação

### 1. API Route - Cancelamento

**Arquivo:** `app/api/fiscal/nfe/[vendaId]/cancelar/route.ts`

```typescript
import { NextRequest, NextResponse } from 'next/server'
import { PrismaClient } from '@prisma/client'
import { checkCancelamentoGate } from '@/lib/fiscal/rules'

const prisma = new PrismaClient()

export async function POST(
  req: NextRequest,
  { params }: { params: { vendaId: string } }
) {
  try {
    const { justificativa } = await req.json()

    if (!justificativa || justificativa.length < 15) {
      return NextResponse.json(
        { error: 'Justificativa deve ter no mínimo 15 caracteres' },
        { status: 400 }
      )
    }

    const nfe = await prisma.nFe.findFirst({
      where: { vendaId: params.vendaId }
    })

    if (!nfe) {
      return NextResponse.json(
        { error: 'NF-e não encontrada' },
        { status: 404 }
      )
    }

    // Validar regras de cancelamento
    const gate = checkCancelamentoGate({
      status: nfe.status,
      dataAutorizacao: nfe.updatedAt // ou campo específico
    })

    if (!gate.allowed) {
      return NextResponse.json(
        { error: gate.reason },
        { status: 400 }
      )
    }

    // Criar job de cancelamento
    const job = await prisma.outboxJob.create({
      data: {
        tipo: 'CANCELAR_NFE',
        referenceId: params.vendaId,
        payload: JSON.stringify({ justificativa }),
        status: 'PENDING'
      }
    })

    return NextResponse.json({
      message: 'Cancelamento enfileirado',
      jobId: job.id
    })

  } catch (error: any) {
    return NextResponse.json(
      { error: error.message },
      { status: 500 }
    )
  }
}
```

---

### 2. Worker - Processar Cancelamento

**Arquivo:** `src/worker/processor.ts`

Adicionar novo case no switch:

```typescript
switch (tipo) {
  case 'EMITIR_NFE':
    await processEmitirNFe(prisma, referenceId, jobId)
    break

  case 'CANCELAR_NFE':
    await processCancelarNFe(prisma, referenceId, jobId, job.payload)
    break

  default:
    console.warn(`[worker] Tipo de job desconhecido: ${tipo}`)
    await markFailed(prisma, jobId, `Tipo desconhecido: ${tipo}`, maxAttempts, attempts)
    return
}
```

Implementar função:

```typescript
async function processCancelarNFe(
  prisma: PrismaClient,
  vendaId: string,
  jobId: string,
  payload: string
) {
  const { justificativa } = JSON.parse(payload)

  const nfe = await prisma.nFe.findFirst({ where: { vendaId } })
  if (!nfe) throw new Error(`NFe não encontrada para venda ${vendaId}`)

  if (nfe.status !== 'AUTORIZADA') {
    throw new Error(`NFe não está AUTORIZADA (status: ${nfe.status})`)
  }

  if (!nfe.chave) {
    throw new Error('Chave de acesso não encontrada')
  }

  // Registrar evento
  await prisma.nFeEvent.create({
    data: {
      nfeId: nfe.id,
      tipo: 'CANCELANDO',
      payload: JSON.stringify({ justificativa })
    }
  })

  // Chamar fiscal service
  const result = await fiscalClient.cancelar({
    chave: nfe.chave,
    justificativa,
    protocolo: nfe.protocolo || ''
  })

  if (!result.ok) {
    await prisma.nFeEvent.create({
      data: {
        nfeId: nfe.id,
        tipo: 'CANCELAMENTO_REJEITADO',
        response: result.error
      }
    })
    throw new Error(`Cancelamento rejeitado: ${result.error}`)
  }

  // Atualizar NFe
  await prisma.nFe.update({
    where: { id: nfe.id },
    data: {
      status: 'CANCELADA',
      motivoCancelamento: justificativa
    }
  })

  await prisma.nFeEvent.create({
    data: {
      nfeId: nfe.id,
      tipo: 'CANCELADA',
      response: JSON.stringify(result.data)
    }
  })

  console.log(`[worker] NFe ${nfe.id} cancelada com sucesso`)
}
```

---

### 3. Fiscal Service - PHP

**Arquivo:** `fiscal-service/src/NfeService.php`

Adicionar método:

```php
public function cancelarNfe(array $payload): array
{
    try {
        $chave = $payload['chave'];
        $justificativa = $payload['justificativa'];
        $protocolo = $payload['protocolo'];

        // Carregar configuração
        $configPath = '/data/cert/cert-info.json';
        if (!file_exists($configPath)) {
            throw new \Exception('Certificado não configurado');
        }

        $config = json_decode(file_get_contents($configPath), true);
        $pfxPath = '/data/cert/certificado.pfx';

        if (!file_exists($pfxPath)) {
            throw new \Exception('Arquivo PFX não encontrado');
        }

        $pfxContent = file_get_contents($pfxPath);

        // Criar Tools
        $configJson = json_encode([
            'atualizacao' => date('Y-m-d H:i:s'),
            'tpAmb' => (int) $config['ambiente'],
            'razaosocial' => $config['razaoSocial'],
            'cnpj' => $config['cnpj'],
            'siglaUF' => $config['uf'],
            'schemes' => 'PL_009_V4',
            'versao' => '4.00',
            'tokenIBPT' => '',
        ]);

        $tools = new Tools($configJson, Certificate::readPfx($pfxContent, $config['senhaCertificado']));
        $tools->model('55');

        // Evento de cancelamento
        $xJust = $justificativa;
        $nProt = $protocolo;

        $response = $tools->sefazCancela($chave, $xJust, $nProt);

        $stdCl = new Standardize($response);
        $std = $stdCl->toStd();

        if ($std->cStat != 128) { // 128 = Lote de Evento Processado
            $msg = "[$std->cStat] $std->xMotivo";
            return ['ok' => false, 'error' => $msg];
        }

        if (!isset($std->retEvento)) {
            return ['ok' => false, 'error' => 'Retorno do evento não encontrado'];
        }

        $retEvento = $std->retEvento;

        if ($retEvento->infEvento->cStat != 135) { // 135 = Evento registrado e vinculado
            $msg = "[$retEvento->infEvento->cStat] $retEvento->infEvento->xMotivo";
            return ['ok' => false, 'error' => $msg];
        }

        // Salvar XML do evento
        $xmlEvento = $response;
        $xmlPath = "/data/nfe/{$config['cnpj']}/eventos/{$chave}-cancelamento.xml";

        $dir = dirname($xmlPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents($xmlPath, $xmlEvento);

        return [
            'ok' => true,
            'data' => [
                'protocolo' => $retEvento->infEvento->nProt,
                'dataHora' => $retEvento->infEvento->dhRegEvento,
                'xml' => $xmlPath
            ]
        ];

    } catch (\Exception $e) {
        return [
            'ok' => false,
            'error' => $e->getMessage()
        ];
    }
}
```

**Arquivo:** `fiscal-service/src/NfeController.php`

Adicionar rota:

```php
if ($method === 'POST' && $path === '/cancelar') {
    $payload = json_decode(file_get_contents('php://input'), true);

    if (!isset($payload['chave'], $payload['justificativa'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Chave e justificativa são obrigatórias']);
        exit;
    }

    $result = $service->cancelarNfe($payload);
    echo json_encode($result);
    exit;
}
```

---

### 4. Fiscal Client - TypeScript

**Arquivo:** `src/lib/fiscal/client.ts`

Adicionar método:

```typescript
async cancelar(payload: {
  chave: string
  justificativa: string
  protocolo: string
}): Promise<FiscalResponse> {
  try {
    const response = await fetch(`${this.baseUrl}/cancelar`, {
      method: 'POST',
      headers: this.headers,
      body: JSON.stringify(payload)
    })

    return await response.json()
  } catch (error: any) {
    return { ok: false, error: error.message }
  }
}
```

---

### 5. Schema Prisma - Adicionar Campo

**Arquivo:** `prisma/schema.prisma`

```prisma
model NFe {
  id                  String     @id @default(cuid())
  vendaId             String     @unique
  status              String     // PENDENTE, ASSINADA, ENVIADA, AUTORIZADA, REJEITADA, CANCELADA
  numero              Int?
  serie               Int?
  chave               String?
  protocolo           String?
  xml                 String?
  motivoRejeicao      String?
  motivoCancelamento  String?    // ← NOVO CAMPO
  createdAt           DateTime   @default(now())
  updatedAt           DateTime   @updatedAt

  venda               Venda      @relation(fields: [vendaId], references: [id])
  events              NFeEvent[]

  @@index([status])
  @@index([vendaId])
}
```

Migration:

```bash
npx prisma migrate dev --name add_motivo_cancelamento
```

---

### 6. Frontend - Modal de Cancelamento

**Arquivo:** `app/fiscal/[id]/page.tsx`

Adicionar botão e modal:

```typescript
'use client'

import { useState } from 'react'

export default function FiscalDetailPage({ params }: { params: { id: string } }) {
  const [showCancelModal, setShowCancelModal] = useState(false)
  const [justificativa, setJustificativa] = useState('')
  const [loading, setLoading] = useState(false)

  // ... código existente ...

  async function handleCancelar() {
    if (justificativa.length < 15) {
      alert('Justificativa deve ter no mínimo 15 caracteres')
      return
    }

    if (!confirm('Tem certeza que deseja cancelar esta NF-e? Esta ação é irreversível.')) {
      return
    }

    setLoading(true)

    try {
      const response = await fetch(`/api/fiscal/nfe/${nfe.vendaId}/cancelar`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ justificativa })
      })

      const data = await response.json()

      if (!response.ok) {
        throw new Error(data.error || 'Erro ao cancelar NF-e')
      }

      alert('Cancelamento enfileirado com sucesso! Aguarde o processamento.')
      setShowCancelModal(false)
      window.location.reload()

    } catch (error: any) {
      alert(error.message)
    } finally {
      setLoading(false)
    }
  }

  return (
    <div>
      {/* ... conteúdo existente ... */}

      {nfe.status === 'AUTORIZADA' && (
        <div className="mt-4">
          <button
            onClick={() => setShowCancelModal(true)}
            className="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700"
          >
            Cancelar NF-e
          </button>
        </div>
      )}

      {/* Modal de Cancelamento */}
      {showCancelModal && (
        <div className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
          <div className="bg-zinc-900 p-6 rounded-lg max-w-md w-full">
            <h2 className="text-xl font-bold mb-4">Cancelar NF-e</h2>

            <p className="text-sm text-zinc-400 mb-4">
              Atenção: O cancelamento é irreversível e só pode ser feito em até 24h após a autorização.
            </p>

            <label className="block mb-2 text-sm">
              Justificativa (mín. 15 caracteres):
            </label>
            <textarea
              value={justificativa}
              onChange={(e) => setJustificativa(e.target.value)}
              className="w-full p-2 bg-zinc-800 border border-zinc-700 rounded mb-4"
              rows={4}
              placeholder="Ex: Venda cancelada a pedido do cliente"
            />

            <div className="flex gap-2">
              <button
                onClick={handleCancelar}
                disabled={loading || justificativa.length < 15}
                className="flex-1 px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 disabled:opacity-50"
              >
                {loading ? 'Cancelando...' : 'Confirmar Cancelamento'}
              </button>
              <button
                onClick={() => setShowCancelModal(false)}
                disabled={loading}
                className="flex-1 px-4 py-2 bg-zinc-700 text-white rounded hover:bg-zinc-600"
              >
                Fechar
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  )
}
```

---

## Checklist de Implementação

### Backend
- [ ] Adicionar `motivoCancelamento` no schema Prisma
- [ ] Criar migration
- [ ] Implementar `checkCancelamentoGate()` em `rules.ts`
- [ ] Criar API route `POST /api/fiscal/nfe/[vendaId]/cancelar`
- [ ] Adicionar case `CANCELAR_NFE` no worker
- [ ] Implementar `processCancelarNFe()`
- [ ] Adicionar método `cancelar()` no `fiscalClient`

### Fiscal Service (PHP)
- [ ] Implementar `cancelarNfe()` em `NfeService.php`
- [ ] Adicionar rota `/cancelar` em `NfeController.php`
- [ ] Criar diretório `/data/nfe/{cnpj}/eventos/`
- [ ] Testar em homologação

### Frontend
- [ ] Adicionar botão "Cancelar NF-e" na página de detalhes
- [ ] Implementar modal de confirmação
- [ ] Adicionar campo de justificativa
- [ ] Validar mínimo 15 caracteres
- [ ] Exibir feedback visual (loading, sucesso, erro)
- [ ] Badge CANCELADA na listagem

### Validações
- [ ] Testar cancelamento de NF-e AUTORIZADA (sucesso)
- [ ] Testar cancelamento de NF-e PENDENTE (deve falhar)
- [ ] Testar cancelamento após 24h (deve falhar)
- [ ] Testar justificativa < 15 caracteres (deve falhar)
- [ ] Testar integração com SEFAZ homologação

---

## Testes

### Teste 1: Cancelamento Válido
```bash
# 1. Emitir NFe
POST /api/fiscal/nfe/{vendaId}/enviar

# 2. Aguardar autorização
GET /api/fiscal/nfe/{vendaId}
# Status: AUTORIZADA

# 3. Cancelar
POST /api/fiscal/nfe/{vendaId}/cancelar
{
  "justificativa": "Venda cancelada a pedido do cliente"
}

# 4. Verificar
GET /api/fiscal/nfe/{vendaId}
# Status: CANCELADA
```

### Teste 2: Validação de Prazo
```typescript
// Simular NFe autorizada há 25h
const nfe = await prisma.nFe.update({
  where: { id: 'xxx' },
  data: { updatedAt: new Date(Date.now() - 25 * 60 * 60 * 1000) }
})

// Tentar cancelar
// Deve retornar: "Prazo expirado. Cancelamento permitido apenas em até 24h"
```

---

## Observações

- O cancelamento é **irreversível**
- Prazo legal: **24 horas** após autorização
- Justificativa mínima: **15 caracteres**
- XML do evento deve ser salvo em `/data/nfe/{cnpj}/eventos/`
- Status final: `CANCELADA`

---

## Referências

- [Manual de Orientação NF-e - Cancelamento](http://www.nfe.fazenda.gov.br/portal/principal.aspx)
- [sped-nfe - Método sefazCancela](https://github.com/nfephp-org/sped-nfe)
- Código de status SEFAZ: 135 = Evento registrado e vinculado à NF-e

---

**Data de Criação:** 2026-02-28
**Próxima Spec:** [06-sync-realtime.md](06-sync-realtime.md)
