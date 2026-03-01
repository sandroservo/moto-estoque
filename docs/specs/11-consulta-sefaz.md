# SPEC #11 - Consulta Status SEFAZ

**Prioridade:** ⭐ Média
**Estimativa:** 2h
**Depende de:** SPEC #01
**Status:** ⚪ Aguardando

---

## Objetivo

Implementar consulta de status de NF-e diretamente na SEFAZ, permitindo verificar o status atual de uma NF-e já autorizada.

---

## Contexto

A consulta à SEFAZ permite verificar:
- Se a NF-e está realmente autorizada
- Se foi cancelada
- Dados do protocolo de autorização
- Validar integridade da chave de acesso

**Útil para:**
- Verificar status de NF-es antigas
- Reconciliação com SEFAZ
- Troubleshooting de problemas

---

## API Route

**Arquivo:** `app/api/fiscal/nfe/[vendaId]/consultar/route.ts`

```typescript
import { NextRequest, NextResponse } from 'next/server'
import { PrismaClient } from '@prisma/client'
import { fiscalClient } from '@/lib/fiscal/client'

const prisma = new PrismaClient()

export async function POST(
    req: NextRequest,
    { params }: { params: { vendaId: string } }
) {
    try {
        const nfe = await prisma.nFe.findFirst({
            where: { vendaId: params.vendaId }
        })

        if (!nfe) {
            return NextResponse.json(
                { error: 'NF-e não encontrada' },
                { status: 404 }
            )
        }

        if (!nfe.chave) {
            return NextResponse.json(
                { error: 'NF-e não possui chave de acesso' },
                { status: 400 }
            )
        }

        // Consultar SEFAZ
        const result = await fiscalClient.consultar(nfe.chave)

        if (!result.ok) {
            return NextResponse.json(
                { error: result.error },
                { status: 500 }
            )
        }

        // Registrar evento de consulta
        await prisma.nFeEvent.create({
            data: {
                nfeId: nfe.id,
                tipo: 'CONSULTA_SEFAZ',
                response: JSON.stringify(result.data)
            }
        })

        return NextResponse.json(result.data)

    } catch (error: any) {
        return NextResponse.json(
            { error: error.message },
            { status: 500 }
        )
    }
}
```

---

## Fiscal Client

```typescript
export const fiscalClient = {
    // ... outros métodos
    consultar: (chave: string) => request('POST', '/v1/nfe/consultar', { chave }),
}
```

---

## Fiscal Service (PHP)

```php
public function consultar(array $payload): array
{
    try {
        $chave = $payload['chave'];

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
                    'status' => 'AUTORIZADA',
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
                'data' => ['status' => 'AUTORIZADA', 'mock' => true]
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

        $response = $tools->sefazConsultaChave($chave);

        $stdCl = new \NFePHP\NFe\Common\Standardize($response);
        $std = $stdCl->toStd();

        if ($std->cStat == 100) {
            // Autorizada
            return [
                'ok' => true,
                'data' => [
                    'status' => 'AUTORIZADA',
                    'protocolo' => $std->protNFe->infProt->nProt ?? null,
                    'dataHora' => $std->protNFe->infProt->dhRecbto ?? null,
                    'cStat' => $std->cStat,
                    'xMotivo' => $std->xMotivo
                ]
            ];
        } elseif ($std->cStat == 101) {
            // Cancelada
            return [
                'ok' => true,
                'data' => [
                    'status' => 'CANCELADA',
                    'protocolo' => $std->protNFe->infProt->nProt ?? null,
                    'cStat' => $std->cStat,
                    'xMotivo' => $std->xMotivo
                ]
            ];
        } else {
            // Outro status
            return [
                'ok' => true,
                'data' => [
                    'status' => 'DESCONHECIDO',
                    'cStat' => $std->cStat,
                    'xMotivo' => $std->xMotivo
                ]
            ];
        }

    } catch (\Exception $e) {
        return ['ok' => false, 'error' => $e->getMessage()];
    }
}
```

Rota:

```php
} elseif ($method === 'POST' && $uri === '/v1/nfe/consultar') {
    $body = json_decode(file_get_contents('php://input'), true);
    $result = $service->consultar($body);
    echo json_encode($result);
```

---

## Frontend

Adicionar botão na página de detalhes:

```typescript
const [consultando, setConsultando] = useState(false)
const [statusSefaz, setStatusSefaz] = useState<any>(null)

async function handleConsultarSefaz() {
    setConsultando(true)

    try {
        const response = await fetch(`/api/fiscal/nfe/${nfe.vendaId}/consultar`, {
            method: 'POST'
        })

        const data = await response.json()

        if (!response.ok) {
            throw new Error(data.error)
        }

        setStatusSefaz(data)
        alert(`Status SEFAZ: ${data.status}\n${data.xMotivo || ''}`)

    } catch (error: any) {
        alert(error.message)
    } finally {
        setConsultando(false)
    }
}

// No JSX
{nfe.chave && (
    <button
        onClick={handleConsultarSefaz}
        disabled={consultando}
        className="px-4 py-2.5 bg-zinc-900 border-2 border-zinc-800 hover:border-zinc-600 text-xs font-bold uppercase tracking-widest text-white"
    >
        {consultando ? 'Consultando...' : 'Consultar SEFAZ'}
    </button>
)}

{statusSefaz && (
    <div className="mt-4 p-4 bg-blue-900/30 border-2 border-blue-700">
        <div className="text-xs font-bold uppercase tracking-widest text-blue-400 mb-2">
            Resultado da Consulta SEFAZ
        </div>
        <div className="text-sm text-white">
            <div>Status: {statusSefaz.status}</div>
            <div>Código: {statusSefaz.cStat}</div>
            <div>Motivo: {statusSefaz.xMotivo}</div>
            {statusSefaz.protocolo && <div>Protocolo: {statusSefaz.protocolo}</div>}
        </div>
    </div>
)}
```

---

## Checklist

- [ ] Criar API route POST `/api/fiscal/nfe/[vendaId]/consultar`
- [ ] Adicionar método consultar() no fiscalClient
- [ ] Implementar consultar() no NfeService.php
- [ ] Adicionar rota /v1/nfe/consultar
- [ ] Adicionar botão de consulta no frontend
- [ ] Exibir resultado da consulta
- [ ] Registrar evento de consulta
- [ ] Testar em homologação

---

## Códigos de Status SEFAZ

- **100**: Autorizado o uso da NF-e
- **101**: Cancelamento de NF-e homologado
- **217**: NF-e não consta na base de dados da SEFAZ
- **301**: Uso Denegado

---

**Data de Criação:** 2026-02-28
**Próxima Spec:** [12-contingencia.md](12-contingencia.md)
