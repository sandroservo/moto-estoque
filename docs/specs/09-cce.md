# SPEC #09 - Carta de Correção Eletrônica (CC-e)

**Prioridade:** ⭐⭐ Alta
**Estimativa:** 4h
**Depende de:** SPEC #05
**Status:** ⚪ Aguardando

---

## Objetivo

Implementar funcionalidade de Carta de Correção Eletrônica (CC-e), permitindo corrigir informações de NF-es autorizadas que não alteram valores fiscais (ex: endereço, descrição do produto, etc).

---

## Contexto

A CC-e é um evento da NF-e que permite corrigir erros em campos não fiscais após a autorização. Não é permitido corrigir valores, tributos, data de emissão, identificação do emitente/destinatário.

**Limitações:**
- Apenas para NF-es AUTORIZADA
- Máximo de 20 CC-es por NF-e
- Não pode corrigir: valores, impostos, CNPJ/CPF, data de emissão

---

## Implementação

### 1. Schema - Adicionar Tabela CCe

**Arquivo:** `prisma/schema.prisma`

```prisma
model CCe {
  id              String   @id @default(cuid())
  nfeId           String
  sequencia       Int      // 1 a 20
  correcao        String   @db.Text
  protocolo       String?
  xml             String?
  status          String   @default("PENDENTE") // PENDENTE, ENVIADA, PROCESSADA, REJEITADA
  motivoRejeicao  String?
  createdAt       DateTime @default(now())
  updatedAt       DateTime @updatedAt

  nfe             NFe      @relation(fields: [nfeId], references: [id])

  @@unique([nfeId, sequencia])
  @@index([nfeId])
}
```

Migration:
```bash
npx prisma migrate dev --name add_cce
```

---

### 2. API Route - Enviar CC-e

**Arquivo:** `app/api/fiscal/nfe/[vendaId]/cce/route.ts`

```typescript
import { NextRequest, NextResponse } from 'next/server'
import { PrismaClient } from '@prisma/client'

const prisma = new PrismaClient()

export async function POST(
    req: NextRequest,
    { params }: { params: { vendaId: string } }
) {
    try {
        const { correcao } = await req.json()

        if (!correcao || correcao.length < 15) {
            return NextResponse.json(
                { error: 'Correção deve ter no mínimo 15 caracteres' },
                { status: 400 }
            )
        }

        const nfe = await prisma.nFe.findFirst({
            where: { vendaId: params.vendaId },
            include: { cces: true }
        })

        if (!nfe) {
            return NextResponse.json(
                { error: 'NF-e não encontrada' },
                { status: 404 }
            )
        }

        if (nfe.status !== 'AUTORIZADA') {
            return NextResponse.json(
                { error: 'Apenas NF-e AUTORIZADA pode receber CC-e' },
                { status: 400 }
            )
        }

        if (nfe.cces.length >= 20) {
            return NextResponse.json(
                { error: 'Limite de 20 CC-es por NF-e atingido' },
                { status: 400 }
            )
        }

        const sequencia = nfe.cces.length + 1

        // Criar CC-e
        const cce = await prisma.cCe.create({
            data: {
                nfeId: nfe.id,
                sequencia,
                correcao,
                status: 'PENDENTE'
            }
        })

        // Criar job para processar
        await prisma.outboxJob.create({
            data: {
                tipo: 'ENVIAR_CCE',
                referenceId: cce.id,
                payload: JSON.stringify({ correcao, sequencia }),
                status: 'PENDING'
            }
        })

        return NextResponse.json({
            message: 'CC-e enfileirada para envio',
            cceId: cce.id,
            sequencia
        })

    } catch (error: any) {
        return NextResponse.json(
            { error: error.message },
            { status: 500 }
        )
    }
}

// Listar CC-es de uma NF-e
export async function GET(
    req: NextRequest,
    { params }: { params: { vendaId: string } }
) {
    try {
        const nfe = await prisma.nFe.findFirst({
            where: { vendaId: params.vendaId },
            include: {
                cces: {
                    orderBy: { sequencia: 'asc' }
                }
            }
        })

        if (!nfe) {
            return NextResponse.json(
                { error: 'NF-e não encontrada' },
                { status: 404 }
            )
        }

        return NextResponse.json(nfe.cces)

    } catch (error: any) {
        return NextResponse.json(
            { error: error.message },
            { status: 500 }
        )
    }
}
```

---

### 3. Worker - Processar CC-e

**Arquivo:** `src/worker/processor.ts`

Adicionar case:

```typescript
case 'ENVIAR_CCE':
    await processEnviarCCe(prisma, referenceId, jobId, payload)
    break
```

Implementar função:

```typescript
async function processEnviarCCe(
    prisma: PrismaClient,
    cceId: string,
    jobId: string,
    payload: string
) {
    const { correcao, sequencia } = JSON.parse(payload)

    const cce = await prisma.cCe.findUnique({
        where: { id: cceId },
        include: { nfe: true }
    })

    if (!cce) throw new Error(`CC-e não encontrada: ${cceId}`)

    if (!cce.nfe.chave) {
        throw new Error('NF-e não possui chave de acesso')
    }

    // Atualizar status
    await prisma.cCe.update({
        where: { id: cceId },
        data: { status: 'ENVIADA' }
    })

    // Chamar fiscal service
    const result = await fiscalClient.enviarCCe({
        chave: cce.nfe.chave,
        correcao,
        sequencia
    })

    if (!result.ok) {
        await prisma.cCe.update({
            where: { id: cceId },
            data: {
                status: 'REJEITADA',
                motivoRejeicao: result.error
            }
        })
        throw new Error(`CC-e rejeitada: ${result.error}`)
    }

    // Atualizar com protocolo
    await prisma.cCe.update({
        where: { id: cceId },
        data: {
            status: 'PROCESSADA',
            protocolo: result.data?.protocolo,
            xml: result.data?.xml
        }
    })

    console.log(`[worker] CC-e ${cceId} processada com sucesso`)
}
```

---

### 4. Fiscal Client - Método enviarCCe

**Arquivo:** `src/lib/fiscal/client.ts`

```typescript
export const fiscalClient = {
    emitir: (payload: any) => request('POST', '/v1/nfe/emitir', payload),
    cancelar: (payload: { chave: string; justificativa: string; protocolo: string }) =>
        request('POST', '/v1/nfe/cancelar', payload),
    enviarCCe: (payload: { chave: string; correcao: string; sequencia: number }) =>
        request('POST', '/v1/nfe/cce', payload),
    // ... outros métodos
}
```

---

### 5. Fiscal Service (PHP)

**Arquivo:** `fiscal-service/src/NfeService.php`

```php
public function enviarCCe(array $payload): array
{
    try {
        $chave = $payload['chave'];
        $correcao = $payload['correcao'];
        $sequencia = $payload['sequencia'];

        $configPath = '/data/cert/cert-info.json';
        if (!file_exists($configPath)) {
            throw new \Exception('Certificado não configurado');
        }

        $certInfo = json_decode(file_get_contents($configPath), true);

        if (!file_exists($this->certPath) || filesize($this->certPath) === 0) {
            // Mock para homologação
            return [
                'ok' => true,
                'data' => [
                    'protocolo' => str_pad(rand(1, 99999999), 15, '0', STR_PAD_LEFT),
                    'dataHora' => date('c'),
                    'mock' => true
                ]
            ];
        }

        $nfeAutoload = __DIR__ . '/../sped-nfe-master/vendor/autoload.php';
        if (!file_exists($nfeAutoload)) {
            return [
                'ok' => true,
                'data' => [
                    'protocolo' => str_pad(rand(1, 99999999), 15, '0', STR_PAD_LEFT),
                    'mock' => true
                ]
            ];
        }

        require_once $nfeAutoload;

        $pfxContent = file_get_contents($this->certPath);

        $configJson = json_encode([
            'atualizacao' => date('Y-m-d H:i:s'),
            'tpAmb' => (int) $certInfo['ambiente'],
            'razaosocial' => $certInfo['razaoSocial'],
            'cnpj' => $certInfo['cnpj'],
            'siglaUF' => $certInfo['uf'],
            'schemes' => 'PL_009_V4',
            'versao' => '4.00',
        ]);

        $tools = new \NFePHP\NFe\Tools(
            $configJson,
            \NFePHP\Common\Certificate::readPfx($pfxContent, $this->certPassword)
        );
        $tools->model('55');

        // Enviar CC-e
        $xCorrecao = $correcao;
        $nSeqEvento = $sequencia;

        $response = $tools->sefazCCe($chave, $xCorrecao, $nSeqEvento);

        $stdCl = new \NFePHP\NFe\Common\Standardize($response);
        $std = $stdCl->toStd();

        if ($std->cStat != 128) {
            return ['ok' => false, 'error' => "[{$std->cStat}] {$std->xMotivo}"];
        }

        if (!isset($std->retEvento)) {
            return ['ok' => false, 'error' => 'Retorno do evento não encontrado'];
        }

        $retEvento = $std->retEvento;

        // 135 = Evento registrado e vinculado
        // 136 = Evento já existe (duplicado)
        if ($retEvento->infEvento->cStat != 135 && $retEvento->infEvento->cStat != 136) {
            return ['ok' => false, 'error' => "[{$retEvento->infEvento->cStat}] {$retEvento->infEvento->xMotivo}"];
        }

        // Salvar XML
        $cnpjClean = preg_replace('/\D/', '', $certInfo['cnpj']);
        $xmlPath = "/data/nfe/{$cnpjClean}/eventos/{$chave}-cce-{$sequencia}.xml";

        $dir = dirname($xmlPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents($xmlPath, $response);

        return [
            'ok' => true,
            'data' => [
                'protocolo' => $retEvento->infEvento->nProt,
                'dataHora' => $retEvento->infEvento->dhRegEvento,
                'xml' => $xmlPath
            ]
        ];

    } catch (\Exception $e) {
        return ['ok' => false, 'error' => $e->getMessage()];
    }
}
```

**Arquivo:** `fiscal-service/public/index.php`

Adicionar rota:

```php
} elseif ($method === 'POST' && $uri === '/v1/nfe/cce') {
    $body = json_decode(file_get_contents('php://input'), true);
    $result = $controller->enviarCCe($body);
    echo json_encode($result);
```

---

### 6. Frontend - Modal CC-e

**Arquivo:** `app/fiscal/[id]/page.tsx`

Adicionar botão e modal:

```typescript
const [showCCeModal, setShowCCeModal] = useState(false)
const [correcao, setCorrecao] = useState('')
const [enviandoCCe, setEnviandoCCe] = useState(false)
const [cces, setCces] = useState<any[]>([])

// Carregar CC-es
useEffect(() => {
    if (nfe?.vendaId) {
        fetch(`/api/fiscal/nfe/${nfe.vendaId}/cce`)
            .then(r => r.json())
            .then(data => setCces(Array.isArray(data) ? data : []))
    }
}, [nfe?.vendaId])

async function handleEnviarCCe() {
    if (correcao.length < 15) {
        alert('Correção deve ter no mínimo 15 caracteres')
        return
    }

    setEnviandoCCe(true)

    try {
        const response = await fetch(`/api/fiscal/nfe/${nfe.vendaId}/cce`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ correcao })
        })

        const data = await response.json()

        if (!response.ok) {
            throw new Error(data.error || 'Erro ao enviar CC-e')
        }

        alert(`CC-e ${data.sequencia} enfileirada com sucesso!`)
        setShowCCeModal(false)
        setCorrecao('')
        window.location.reload()

    } catch (error: any) {
        alert(error.message)
    } finally {
        setEnviandoCCe(false)
    }
}

// No JSX, adicionar botão
{nfe.status === 'AUTORIZADA' && cces.length < 20 && (
    <button
        onClick={() => setShowCCeModal(true)}
        className="px-4 py-2.5 bg-blue-900/30 border-2 border-blue-700 hover:bg-blue-900/50 text-xs font-bold uppercase tracking-widest text-blue-400"
    >
        Carta de Correção
    </button>
)}

// Modal
{showCCeModal && (
    <div className="fixed inset-0 bg-black/80 flex items-center justify-center z-50">
        <div className="bg-zinc-950 border-2 border-zinc-800 p-6 max-w-md w-full mx-4">
            <h2 className="text-xl font-bold mb-4 text-white">Carta de Correção Eletrônica</h2>

            <p className="text-sm text-zinc-400 mb-4">
                A CC-e permite corrigir erros em campos não fiscais. Não é permitido corrigir valores, impostos ou identificação.
            </p>

            <label className="block mb-2 text-xs font-bold uppercase tracking-widest text-zinc-500">
                Correção (mín. 15 caracteres):
            </label>
            <textarea
                value={correcao}
                onChange={(e) => setCorrecao(e.target.value)}
                className="w-full p-3 bg-zinc-900 border-2 border-zinc-800 text-white text-sm mb-4 focus:border-blue-700 outline-none"
                rows={4}
                placeholder="Ex: Corrigir endereço de entrega..."
            />

            <div className="text-xs text-zinc-500 mb-4">
                Caracteres: {correcao.length}/15 {correcao.length >= 15 && '✓'}
                <br />
                CC-es enviadas: {cces.length}/20
            </div>

            <div className="flex gap-3">
                <button
                    onClick={handleEnviarCCe}
                    disabled={enviandoCCe || correcao.length < 15}
                    className="flex-1 px-4 py-2.5 bg-blue-700 text-white border-2 border-blue-600 hover:bg-blue-800 disabled:opacity-50 text-xs font-bold uppercase tracking-widest"
                >
                    {enviandoCCe ? 'Enviando...' : 'Enviar CC-e'}
                </button>
                <button
                    onClick={() => setShowCCeModal(false)}
                    disabled={enviandoCCe}
                    className="flex-1 px-4 py-2.5 bg-zinc-900 border-2 border-zinc-800 text-white hover:border-zinc-600 text-xs font-bold uppercase tracking-widest"
                >
                    Fechar
                </button>
            </div>
        </div>
    </div>
)}

// Seção de CC-es
{cces.length > 0 && (
    <Section title="Cartas de Correção" icon={FileText}>
        <div className="space-y-2">
            {cces.map(cce => (
                <div key={cce.id} className="p-3 bg-zinc-900 border border-zinc-800">
                    <div className="flex items-center justify-between mb-2">
                        <span className="text-xs font-bold text-white">CC-e #{cce.sequencia}</span>
                        <span className={`text-xs px-2 py-0.5 border ${
                            cce.status === 'PROCESSADA' ? 'bg-green-900/30 border-green-700 text-green-400' :
                            cce.status === 'REJEITADA' ? 'bg-red-900/30 border-red-700 text-red-400' :
                            'bg-yellow-900/30 border-yellow-700 text-yellow-400'
                        }`}>
                            {cce.status}
                        </span>
                    </div>
                    <div className="text-xs text-zinc-400">{cce.correcao}</div>
                    {cce.motivoRejeicao && (
                        <div className="text-xs text-red-400 mt-2">{cce.motivoRejeicao}</div>
                    )}
                </div>
            ))}
        </div>
    </Section>
)}
```

---

## Checklist

- [ ] Criar model CCe no schema Prisma
- [ ] Criar migration
- [ ] Criar API route POST/GET `/api/fiscal/nfe/[vendaId]/cce`
- [ ] Adicionar case ENVIAR_CCE no worker
- [ ] Implementar processEnviarCCe()
- [ ] Adicionar método enviarCCe() no fiscalClient
- [ ] Implementar enviarCCe() no NfeService.php
- [ ] Adicionar rota /v1/nfe/cce no fiscal service
- [ ] Adicionar botão e modal no frontend
- [ ] Exibir lista de CC-es na página de detalhes
- [ ] Testar em homologação

---

## Observações

- Máximo 20 CC-es por NF-e
- Mínimo 15 caracteres na correção
- Apenas para NF-es AUTORIZADA
- Sequência incremental (1, 2, 3...)
- Não pode corrigir valores fiscais

---

**Data de Criação:** 2026-02-28
**Próxima Spec:** [10-inutilizacao.md](10-inutilizacao.md)
