# SPEC #12 - Contingência Offline

**Prioridade:** ⭐⭐⭐ Alta (Produção)
**Estimativa:** 7h
**Depende de:** SPEC #01, #02
**Status:** ⚪ Aguardando

---

## Objetivo

Implementar modo de contingência offline (FS-DA) para permitir emissão de NF-e quando a SEFAZ estiver indisponível.

---

## Contexto

Quando a SEFAZ está indisponível, é possível emitir NF-e em contingência. A NF-e é gerada localmente e transmitida posteriormente quando a SEFAZ voltar a funcionar.

**Tipos de Contingência:**
- **FS-DA** (Formulário de Segurança - Documento Auxiliar): Mais comum
- **SVC** (SEFAZ Virtual de Contingência): Alternativa
- **EPEC** (Evento Prévio de Emissão em Contingência): Para casos específicos

**Implementaremos FS-DA** por ser o mais simples e adequado para pequenas empresas.

---

## Fluxo

```
1. Detectar SEFAZ offline
   ↓
2. Emitir NF-e em contingência (tpEmis = 9)
   ↓
3. Salvar XML localmente
   ↓
4. Imprimir DANFE com "EMITIDA EM CONTINGÊNCIA"
   ↓
5. Quando SEFAZ voltar:
   - Transmitir NF-e
   - Atualizar protocolo
```

---

## Schema

```prisma
model FiscalConfig {
  // ... campos existentes
  modoContingencia Boolean @default(false)
  motivoContingencia String?
  dataEntradaContingencia DateTime?
}
```

---

## Detecção de SEFAZ Offline

**Arquivo:** `src/lib/fiscal/contingencia.ts`

```typescript
export async function checkSefazStatus(): Promise<boolean> {
    try {
        const response = await fetch('https://www.nfe.fazenda.gov.br/portal/disponibilidade.aspx', {
            method: 'HEAD',
            signal: AbortSignal.timeout(5000) // 5s timeout
        })
        return response.ok
    } catch {
        return false
    }
}

export async function shouldUseContingencia(): Promise<boolean> {
    // Verificar se modo manual está ativado
    const config = await prisma.fiscalConfig.findFirst()
    if (config?.modoContingencia) {
        return true
    }

    // Verificar status da SEFAZ
    const sefazOnline = await checkSefazStatus()
    return !sefazOnline
}
```

---

## Emissão em Contingência

**Arquivo:** `src/worker/processor.ts`

Modificar `processEmitirNFe`:

```typescript
async function processEmitirNFe(prisma: PrismaClient, vendaId: string, jobId: string) {
    // ... código existente ...

    // Verificar contingência
    const useContingencia = await shouldUseContingencia()

    const payload = buildNFePayload(
        {
            id: venda.id,
            numero,
            serie: config.serieNfe,
            valor: venda.valor,
            desconto: venda.desconto,
            formaPgto: venda.formaPgto,
            moto: venda.moto,
            cliente: venda.cliente,
            contingencia: useContingencia // ← NOVO
        },
        config
    )

    // Se em contingência, registrar evento
    if (useContingencia) {
        await prisma.nFeEvent.create({
            data: {
                nfeId: nfe.id,
                tipo: 'CONTINGENCIA_ATIVADA',
                payload: JSON.stringify({ motivo: 'SEFAZ indisponível' })
            }
        })
    }

    // ... resto do código
}
```

**Arquivo:** `src/lib/fiscal/payload.ts`

Adicionar flag de contingência:

```typescript
export function buildNFePayload(venda: any, config: any) {
    return {
        // ... campos existentes
        contingencia: venda.contingencia || false,
        tpEmis: venda.contingencia ? 9 : 1, // 9 = FS-DA, 1 = Normal
    }
}
```

---

## Fiscal Service (PHP)

**Arquivo:** `fiscal-service/src/NfeService.php`

Modificar `buildNFeXml`:

```php
private function buildNFeXml(array $payload, array $config): string
{
    // ... código existente IDE tag ...

    $std->tpEmis = $payload['tpEmis'] ?? 1; // ← Usar do payload

    if ($std->tpEmis == 9) {
        // Contingência FS-DA
        $std->dhCont = date('c'); // Data/hora entrada em contingência
        $std->xJust = 'SEFAZ indisponível'; // Justificativa
    }

    // ... resto do código
}
```

---

## Transmissão Posterior

**Arquivo:** `app/api/fiscal/contingencia/transmitir/route.ts`

```typescript
import { NextRequest, NextResponse } from 'next/server'
import { PrismaClient } from '@prisma/client'

const prisma = new PrismaClient()

export async function POST(req: NextRequest) {
    try {
        const { vendaId } = await req.json()

        const nfe = await prisma.nFe.findFirst({
            where: { vendaId }
        })

        if (!nfe) {
            return NextResponse.json(
                { error: 'NF-e não encontrada' },
                { status: 404 }
            )
        }

        if (nfe.status !== 'CONTINGENCIA') {
            return NextResponse.json(
                { error: 'NF-e não está em contingência' },
                { status: 400 }
            )
        }

        // Criar job para transmitir
        await prisma.outboxJob.create({
            data: {
                tipo: 'TRANSMITIR_CONTINGENCIA',
                referenceId: vendaId,
                status: 'PENDING'
            }
        })

        return NextResponse.json({
            message: 'Transmissão enfileirada'
        })

    } catch (error: any) {
        return NextResponse.json(
            { error: error.message },
            { status: 500 }
        )
    }
}
```

Worker:

```typescript
case 'TRANSMITIR_CONTINGENCIA':
    await processTransmitirContingencia(prisma, referenceId, jobId)
    break

async function processTransmitirContingencia(
    prisma: PrismaClient,
    vendaId: string,
    jobId: string
) {
    const nfe = await prisma.nFe.findFirst({ where: { vendaId } })
    if (!nfe) throw new Error('NFe não encontrada')

    if (!nfe.xml) throw new Error('XML não encontrado')

    const config = await prisma.fiscalConfig.findFirst()
    if (!config) throw new Error('FiscalConfig não encontrado')

    // Transmitir XML salvo
    const result = await fiscalClient.transmitirContingencia({
        xml: nfe.xml,
        chave: nfe.chave
    })

    if (!result.ok) {
        throw new Error(`Erro ao transmitir: ${result.error}`)
    }

    // Atualizar status
    await prisma.nFe.update({
        where: { id: nfe.id },
        data: {
            status: 'AUTORIZADA',
            protocolo: result.data?.protocolo
        }
    })

    await prisma.nFeEvent.create({
        data: {
            nfeId: nfe.id,
            tipo: 'CONTINGENCIA_TRANSMITIDA',
            response: JSON.stringify(result.data)
        }
    })

    console.log(`[worker] NFe ${nfe.id} transmitida da contingência`)
}
```

---

## Frontend

**Página de Configuração:**

Adicionar toggle:

```typescript
<label className="flex items-center gap-2">
    <input
        type="checkbox"
        checked={modoContingencia}
        onChange={(e) => setModoContingencia(e.target.checked)}
    />
    <span className="text-sm">Modo Contingência (FS-DA)</span>
</label>

{modoContingencia && (
    <div className="mt-2 p-3 bg-yellow-900/30 border border-yellow-700 text-yellow-200 text-xs">
        ⚠️ Modo contingência ativado. NF-es serão emitidas offline e precisarão ser transmitidas posteriormente.
    </div>
)}
```

**Página de NF-e em Contingência:**

```typescript
{nfe.status === 'CONTINGENCIA' && (
    <div className="p-4 bg-yellow-900/30 border-2 border-yellow-700">
        <div className="text-yellow-200 font-bold mb-2">
            ⚠️ NF-e Emitida em Contingência
        </div>
        <div className="text-sm text-yellow-100 mb-3">
            Esta NF-e foi emitida em modo offline e precisa ser transmitida para a SEFAZ.
        </div>
        <button
            onClick={handleTransmitir}
            className="px-4 py-2 bg-yellow-700 text-white hover:bg-yellow-800"
        >
            Transmitir para SEFAZ
        </button>
    </div>
)}
```

---

## DANFE em Contingência

O DANFE deve exibir:
- Texto "EMITIDA EM CONTINGÊNCIA - FS-DA"
- Data/hora de entrada em contingência
- Justificativa da contingência

---

## Checklist

- [ ] Adicionar campos de contingência no FiscalConfig
- [ ] Criar migration
- [ ] Implementar checkSefazStatus()
- [ ] Modificar processEmitirNFe para detectar contingência
- [ ] Atualizar buildNFePayload com flag contingencia
- [ ] Modificar buildNFeXml (PHP) para suportar tpEmis=9
- [ ] Criar API route de transmissão posterior
- [ ] Adicionar case TRANSMITIR_CONTINGENCIA no worker
- [ ] Implementar processTransmitirContingencia()
- [ ] Adicionar toggle no frontend (config)
- [ ] Exibir indicador de contingência na NF-e
- [ ] Botão de transmissão posterior
- [ ] Testar emissão em contingência
- [ ] Testar transmissão posterior

---

## Observações

- **tpEmis = 9**: Formulário de Segurança (FS-DA)
- Limite de 24h para transmitir NF-e em contingência
- DANFE deve indicar claramente "EMITIDA EM CONTINGÊNCIA"
- Após transmissão, protocolo é atualizado

---

## Referências

- Manual NF-e 7.0 - Seção 5.4 (Contingência)
- NFePHP - Contingência FS-DA

---

**Data de Criação:** 2026-02-28
**Última Spec da Fase 3** ✅
