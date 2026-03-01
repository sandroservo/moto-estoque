# SPEC #10 - Inutilização de Numeração

**Prioridade:** ⭐⭐ Alta
**Estimativa:** 3h
**Depende de:** SPEC #01
**Status:** ⚪ Aguardando

---

## Objetivo

Implementar funcionalidade de inutilização de numeração de NF-e, permitindo marcar números de NF-e como inutilizados quando houver quebra de sequência (números pulados).

---

## Contexto

Quando ocorre um erro e um número de NF-e não é utilizado, é necessário inutilizá-lo perante a SEFAZ para evitar problemas fiscais. A inutilização informa que aquele número não será mais usado.

**Quando usar:**
- Erro ao emitir NF-e e número foi consumido
- Necessidade de pular números por qualquer motivo
- Ajuste de numeração

---

## Schema

```prisma
model NFeInutilizacao {
  id            String   @id @default(cuid())
  serie         Int
  numeroInicial Int
  numeroFinal   Int
  ano           Int
  justificativa String
  protocolo     String?
  xml           String?
  status        String   @default("PENDENTE") // PENDENTE, PROCESSADA, REJEITADA
  motivoRejeicao String?
  createdAt     DateTime @default(now())
  updatedAt     DateTime @updatedAt

  @@index([serie, numeroInicial, numeroFinal])
}
```

---

## API Route

**Arquivo:** `app/api/fiscal/inutilizacao/route.ts`

```typescript
import { NextRequest, NextResponse } from 'next/server'
import { PrismaClient } from '@prisma/client'

const prisma = new PrismaClient()

export async function POST(req: NextRequest) {
    try {
        const { serie, numeroInicial, numeroFinal, justificativa } = await req.json()

        if (!justificativa || justificativa.length < 15) {
            return NextResponse.json(
                { error: 'Justificativa deve ter no mínimo 15 caracteres' },
                { status: 400 }
            )
        }

        if (numeroInicial > numeroFinal) {
            return NextResponse.json(
                { error: 'Número inicial deve ser menor ou igual ao final' },
                { status: 400 }
            )
        }

        const config = await prisma.fiscalConfig.findFirst()
        if (!config) {
            return NextResponse.json(
                { error: 'Configuração fiscal não encontrada' },
                { status: 404 }
            )
        }

        const ano = new Date().getFullYear()

        // Criar inutilização
        const inut = await prisma.nFeInutilizacao.create({
            data: {
                serie,
                numeroInicial,
                numeroFinal,
                ano,
                justificativa,
                status: 'PENDENTE'
            }
        })

        // Criar job
        await prisma.outboxJob.create({
            data: {
                tipo: 'INUTILIZAR_NUMERACAO',
                referenceId: inut.id,
                payload: JSON.stringify({ serie, numeroInicial, numeroFinal, ano, justificativa }),
                status: 'PENDING'
            }
        })

        return NextResponse.json({
            message: 'Inutilização enfileirada',
            inutilizacaoId: inut.id
        })

    } catch (error: any) {
        return NextResponse.json(
            { error: error.message },
            { status: 500 }
        )
    }
}

export async function GET() {
    try {
        const inutilizacoes = await prisma.nFeInutilizacao.findMany({
            orderBy: { createdAt: 'desc' }
        })

        return NextResponse.json(inutilizacoes)

    } catch (error: any) {
        return NextResponse.json(
            { error: error.message },
            { status: 500 }
        )
    }
}
```

---

## Worker

```typescript
case 'INUTILIZAR_NUMERACAO':
    await processInutilizarNumeracao(prisma, referenceId, jobId, payload)
    break

async function processInutilizarNumeracao(
    prisma: PrismaClient,
    inutId: string,
    jobId: string,
    payload: string
) {
    const { serie, numeroInicial, numeroFinal, ano, justificativa } = JSON.parse(payload)

    const config = await prisma.fiscalConfig.findFirst()
    if (!config) throw new Error('FiscalConfig não encontrado')

    const result = await fiscalClient.inutilizar({
        cnpj: config.cnpj,
        serie,
        numeroInicial,
        numeroFinal,
        ano,
        justificativa
    })

    if (!result.ok) {
        await prisma.nFeInutilizacao.update({
            where: { id: inutId },
            data: {
                status: 'REJEITADA',
                motivoRejeicao: result.error
            }
        })
        throw new Error(`Inutilização rejeitada: ${result.error}`)
    }

    await prisma.nFeInutilizacao.update({
        where: { id: inutId },
        data: {
            status: 'PROCESSADA',
            protocolo: result.data?.protocolo,
            xml: result.data?.xml
        }
    })

    console.log(`[worker] Inutilização ${inutId} processada`)
}
```

---

## Fiscal Service (PHP)

```php
public function inutilizar(array $payload): array
{
    try {
        $cnpj = $payload['cnpj'];
        $serie = $payload['serie'];
        $nInicial = $payload['numeroInicial'];
        $nFinal = $payload['numeroFinal'];
        $ano = $payload['ano'];
        $xJust = $payload['justificativa'];

        $configPath = '/data/cert/cert-info.json';
        if (!file_exists($configPath)) {
            throw new \Exception('Certificado não configurado');
        }

        $certInfo = json_decode(file_get_contents($configPath), true);

        if (!file_exists($this->certPath) || filesize($this->certPath) === 0) {
            return [
                'ok' => true,
                'data' => [
                    'protocolo' => str_pad(rand(1, 99999999), 15, '0', STR_PAD_LEFT),
                    'mock' => true
                ]
            ];
        }

        $nfeAutoload = __DIR__ . '/../sped-nfe-master/vendor/autoload.php';
        if (!file_exists($nfeAutoload)) {
            return [
                'ok' => true,
                'data' => ['protocolo' => '123456789', 'mock' => true]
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

        $response = $tools->sefazInutiliza($serie, $nInicial, $nFinal, $xJust);

        $stdCl = new \NFePHP\NFe\Common\Standardize($response);
        $std = $stdCl->toStd();

        if ($std->infInut->cStat != 102) { // 102 = Inutilização homologada
            return ['ok' => false, 'error' => "[{$std->infInut->cStat}] {$std->infInut->xMotivo}"];
        }

        // Salvar XML
        $cnpjClean = preg_replace('/\D/', '', $certInfo['cnpj']);
        $xmlPath = "/data/nfe/{$cnpjClean}/inutilizacao/{$ano}-{$serie}-{$nInicial}-{$nFinal}.xml";

        $dir = dirname($xmlPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents($xmlPath, $response);

        return [
            'ok' => true,
            'data' => [
                'protocolo' => $std->infInut->nProt,
                'dataHora' => $std->infInut->dhRecbto,
                'xml' => $xmlPath
            ]
        ];

    } catch (\Exception $e) {
        return ['ok' => false, 'error' => $e->getMessage()];
    }
}
```

---

## Frontend

**Página:** `app/fiscal/inutilizacao/page.tsx`

```typescript
'use client'

import { useState } from 'react'
import { Topbar } from '@/components/Topbar'
import { Button } from '@/components/ui/button'

export default function InutilizacaoPage() {
    const [serie, setSerie] = useState('1')
    const [numeroInicial, setNumeroInicial] = useState('')
    const [numeroFinal, setNumeroFinal] = useState('')
    const [justificativa, setJustificativa] = useState('')
    const [loading, setLoading] = useState(false)

    async function handleInutilizar() {
        if (justificativa.length < 15) {
            alert('Justificativa deve ter no mínimo 15 caracteres')
            return
        }

        setLoading(true)

        try {
            const response = await fetch('/api/fiscal/inutilizacao', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    serie: parseInt(serie),
                    numeroInicial: parseInt(numeroInicial),
                    numeroFinal: parseInt(numeroFinal),
                    justificativa
                })
            })

            const data = await response.json()

            if (!response.ok) {
                throw new Error(data.error)
            }

            alert('Inutilização enfileirada com sucesso!')
            setSerie('1')
            setNumeroInicial('')
            setNumeroFinal('')
            setJustificativa('')

        } catch (error: any) {
            alert(error.message)
        } finally {
            setLoading(false)
        }
    }

    return (
        <div>
            <Topbar title="Inutilização de Numeração" />
            <div className="p-6 max-w-2xl">
                <div className="bg-zinc-950 border-2 border-zinc-800 p-6 space-y-4">
                    <p className="text-sm text-zinc-400">
                        Use esta função quando precisar inutilizar números de NF-e que não foram utilizados.
                    </p>

                    <div className="grid grid-cols-3 gap-4">
                        <div>
                            <label className="block text-xs font-bold uppercase tracking-widest text-zinc-500 mb-2">
                                Série
                            </label>
                            <input
                                type="number"
                                value={serie}
                                onChange={(e) => setSerie(e.target.value)}
                                className="w-full p-2.5 bg-zinc-900 border-2 border-zinc-800 text-white"
                            />
                        </div>
                        <div>
                            <label className="block text-xs font-bold uppercase tracking-widest text-zinc-500 mb-2">
                                Número Inicial
                            </label>
                            <input
                                type="number"
                                value={numeroInicial}
                                onChange={(e) => setNumeroInicial(e.target.value)}
                                className="w-full p-2.5 bg-zinc-900 border-2 border-zinc-800 text-white"
                            />
                        </div>
                        <div>
                            <label className="block text-xs font-bold uppercase tracking-widest text-zinc-500 mb-2">
                                Número Final
                            </label>
                            <input
                                type="number"
                                value={numeroFinal}
                                onChange={(e) => setNumeroFinal(e.target.value)}
                                className="w-full p-2.5 bg-zinc-900 border-2 border-zinc-800 text-white"
                            />
                        </div>
                    </div>

                    <div>
                        <label className="block text-xs font-bold uppercase tracking-widest text-zinc-500 mb-2">
                            Justificativa (mín. 15 caracteres)
                        </label>
                        <textarea
                            value={justificativa}
                            onChange={(e) => setJustificativa(e.target.value)}
                            className="w-full p-2.5 bg-zinc-900 border-2 border-zinc-800 text-white"
                            rows={3}
                            placeholder="Ex: Erro ao emitir NF-e, número não utilizado"
                        />
                        <div className="text-xs text-zinc-500 mt-1">
                            {justificativa.length}/15 caracteres
                        </div>
                    </div>

                    <Button
                        onClick={handleInutilizar}
                        disabled={loading || justificativa.length < 15}
                        className="w-full"
                    >
                        {loading ? 'Processando...' : 'Inutilizar Numeração'}
                    </Button>
                </div>
            </div>
        </div>
    )
}
```

---

## Checklist

- [ ] Criar model NFeInutilizacao
- [ ] Criar migration
- [ ] Criar API route POST/GET inutilizacao
- [ ] Adicionar case INUTILIZAR_NUMERACAO no worker
- [ ] Implementar processInutilizarNumeracao()
- [ ] Adicionar método inutilizar() no fiscalClient
- [ ] Implementar inutilizar() no NfeService.php
- [ ] Adicionar rota /v1/nfe/inutilizar
- [ ] Criar página de inutilização
- [ ] Testar em homologação

---

**Data de Criação:** 2026-02-28
**Próxima Spec:** [11-consulta-sefaz.md](11-consulta-sefaz.md)
