# SPEC #01 - Numeração Sequencial de NF-e

**Status:** 🔴 Não Implementado
**Prioridade:** ⭐⭐⭐ Crítica
**Estimativa:** 4h

---

## Objetivo

Implementar controle sequencial de numeração de NF-e por série, conforme exigência da SEFAZ. Cada NF-e deve ter um número único e crescente.

## Problema Atual

```php
// fiscal-service/src/NfeService.php:209
$std->nNF = rand(1, 999999); // ❌ NÚMERO ALEATÓRIO!
```

Isso causa:
- ❌ Rejeição pela SEFAZ (numeração duplicada ou fora de ordem)
- ❌ Impossibilidade de rastrear lacunas
- ❌ Não atende legislação fiscal

---

## Solução Proposta

### 1. Banco de Dados

**Nova Tabela: `NFeCounter`**

```prisma
model NFeCounter {
  id          String   @id @default(cuid())
  serie       Int      @unique  // Série da NF-e (ex: 1)
  ultimoNumero Int     @default(0)  // Último número emitido
  createdAt   DateTime @default(now())
  updatedAt   DateTime @updatedAt

  @@index([serie])
}
```

**Migration:**
```bash
npx prisma migrate dev --name add_nfe_counter
```

**Seed Inicial:**
```typescript
// prisma/seed.ts (adicionar)
await prisma.nFeCounter.upsert({
  where: { serie: 1 },
  update: {},
  create: { serie: 1, ultimoNumero: 0 }
})
```

---

### 2. Serviço de Numeração

**Arquivo:** `src/lib/fiscal/numbering.ts`

```typescript
import { PrismaClient } from '@prisma/client'

export async function getNextNumber(
  prisma: PrismaClient,
  serie: number
): Promise<number> {
  return await prisma.$transaction(async (tx) => {
    // Busca ou cria o contador para a série
    let counter = await tx.nFeCounter.findUnique({ where: { serie } })

    if (!counter) {
      counter = await tx.nFeCounter.create({
        data: { serie, ultimoNumero: 0 }
      })
    }

    // Incrementa e retorna
    const proximoNumero = counter.ultimoNumero + 1

    await tx.nFeCounter.update({
      where: { serie },
      data: { ultimoNumero: proximoNumero }
    })

    return proximoNumero
  })
}

export async function getCurrentNumber(
  prisma: PrismaClient,
  serie: number
): Promise<number> {
  const counter = await prisma.nFeCounter.findUnique({ where: { serie } })
  return counter?.ultimoNumero || 0
}

export async function getNextNumberPreview(
  prisma: PrismaClient,
  serie: number
): Promise<number> {
  const current = await getCurrentNumber(prisma, serie)
  return current + 1
}
```

**Características:**
- ✅ Usa transação para evitar race condition
- ✅ Cria contador automaticamente se não existir
- ✅ Thread-safe (múltiplos workers)

---

### 3. Integração no Worker

**Arquivo:** `src/worker/processor.ts`

```typescript
import { getNextNumber } from '../lib/fiscal/numbering'

async function processEmitirNFe(prisma: PrismaClient, vendaId: string, jobId: string) {
  const nfe = await prisma.nFe.findFirst({ where: { vendaId } })
  if (!nfe) throw new Error(`NFe não encontrada para venda ${vendaId}`)

  // ... código existente ...

  const config = await prisma.fiscalConfig.findFirst()
  if (!config) throw new Error('FiscalConfig não cadastrado')

  // ✅ OBTER NÚMERO SEQUENCIAL
  const numero = await getNextNumber(prisma, config.serieNfe)

  // ✅ SALVAR NÚMERO NA NFe ANTES DE ENVIAR
  await prisma.nFe.update({
    where: { id: nfe.id },
    data: { numero, serie: config.serieNfe }
  })

  const payload = buildNFePayload(
    {
      id: venda.id,
      numero,  // ✅ Passar número
      serie: config.serieNfe,
      valor: venda.valor,
      desconto: venda.desconto,
      formaPgto: venda.formaPgto,
      moto: venda.moto,
      cliente: venda.cliente,
    },
    config
  )

  // ... resto do código ...
}
```

---

### 4. Atualizar Payload Builder

**Arquivo:** `src/lib/fiscal/payload.ts`

```typescript
interface VendaPayload {
  id: string
  numero: number      // ✅ ADICIONAR
  serie: number       // ✅ ADICIONAR
  valor: number
  desconto: number
  // ... resto igual
}

export function buildNFePayload(venda: VendaPayload, config: FiscalConfigPayload) {
  // ... código existente ...

  return {
    ref: venda.id,
    numero: venda.numero,    // ✅ ADICIONAR
    serie: venda.serie,      // ✅ ADICIONAR
    ambiente: config.ambiente === 'PRODUCAO' ? 1 : 2,
    emitente: { /* ... */ },
    destinatario: { /* ... */ },
    itens: [ /* ... */ ],
    pagamento: { /* ... */ },
  }
}
```

---

### 5. Atualizar Fiscal Service (PHP)

**Arquivo:** `fiscal-service/src/NfeService.php`

```php
private function buildNFeXml(array $payload, array $config): string
{
    $make = new \NFePHP\NFe\Make();

    // ... taginfNFe ...

    // IDE
    $std = new \stdClass();
    $std->cUF = $this->getUfCode($payload['emitente']['uf'] ?? 'MA');
    $std->cNF = str_pad(rand(1, 99999999), 8, '0', STR_PAD_LEFT);
    $std->natOp = 'VENDA DE MERCADORIA';
    $std->mod = 55;

    // ✅ USAR NÚMERO DO PAYLOAD AO INVÉS DE RAND()
    $std->serie = $payload['serie'] ?? 1;
    $std->nNF = $payload['numero'] ?? 1;  // ❌ Antes: rand(1, 999999)

    $std->dhEmi = date('c');
    // ... resto igual ...

    return $make->getXML();
}
```

---

### 6. UI - Visualização de Numeração

**Arquivo:** `app/fiscal/config/page.tsx`

Adicionar seção na página de configuração:

```tsx
// Após a seção de "Tributação"
const [currentNumber, setCurrentNumber] = useState(0)

useEffect(() => {
  fetch('/api/fiscal/numeracao')
    .then(r => r.json())
    .then(data => setCurrentNumber(data.ultimoNumero))
}, [])

// JSX:
<div className="bg-zinc-950 border-2 border-zinc-800 p-5">
  <div className="text-[10px] text-zinc-500 font-bold uppercase tracking-widest mb-4">
    Numeração de NF-e
  </div>
  <div className="grid grid-cols-3 gap-6">
    <div>
      <div className="text-[10px] text-zinc-600 font-bold uppercase tracking-widest mb-1">
        Série Atual
      </div>
      <div className="text-2xl font-black text-white">{form.serieNfe}</div>
    </div>
    <div>
      <div className="text-[10px] text-zinc-600 font-bold uppercase tracking-widest mb-1">
        Último Número Emitido
      </div>
      <div className="text-2xl font-black text-emerald-500">{currentNumber}</div>
    </div>
    <div>
      <div className="text-[10px] text-zinc-600 font-bold uppercase tracking-widest mb-1">
        Próximo Número
      </div>
      <div className="text-2xl font-black text-yellow-500">{currentNumber + 1}</div>
    </div>
  </div>
  <div className="mt-4 text-[10px] text-zinc-600">
    A numeração é sequencial e automática. Não é possível alterar manualmente.
  </div>
</div>
```

---

### 7. API para Consultar Numeração

**Arquivo:** `app/api/fiscal/numeracao/route.ts`

```typescript
import { NextResponse } from 'next/server'
import { prisma } from '@/lib/prisma'
import { getCurrentNumber, getNextNumberPreview } from '@/src/lib/fiscal/numbering'

export async function GET() {
  try {
    const config = await prisma.fiscalConfig.findFirst()
    if (!config) {
      return NextResponse.json({ error: 'Config não encontrada' }, { status: 404 })
    }

    const ultimoNumero = await getCurrentNumber(prisma, config.serieNfe)
    const proximoNumero = await getNextNumberPreview(prisma, config.serieNfe)

    return NextResponse.json({
      serie: config.serieNfe,
      ultimoNumero,
      proximoNumero,
    })
  } catch (error: any) {
    return NextResponse.json({ error: error.message }, { status: 500 })
  }
}
```

---

## Casos de Teste

### Teste 1: Primeira NF-e
```
DADO que não existe nenhuma NF-e emitida
QUANDO emitir a primeira NF-e da série 1
ENTÃO o número deve ser 1
```

### Teste 2: Sequência
```
DADO que a última NF-e foi número 5
QUANDO emitir uma nova NF-e
ENTÃO o número deve ser 6
```

### Teste 3: Concorrência
```
DADO que 3 workers tentam emitir simultaneamente
QUANDO todos chamarem getNextNumber() ao mesmo tempo
ENTÃO os números devem ser únicos (ex: 10, 11, 12)
E não deve haver duplicação
```

### Teste 4: Séries Diferentes
```
DADO que existe série 1 no número 50
E série 2 no número 10
QUANDO emitir NF-e série 1
ENTÃO o número deve ser 51
E ao emitir série 2, deve ser 11
```

---

## Validações

- ✅ Número é sempre incrementado (+1)
- ✅ Não pode haver duplicação
- ✅ Transação garante atomicidade
- ✅ Suporta múltiplas séries independentes
- ✅ Thread-safe (múltiplos workers)

---

## Rollback / Reversão

Se houver erro na emissão após incrementar o número:
- ❌ **NÃO reverter** o número (gera lacuna)
- ✅ Marcar NF-e como REJEITADA
- ✅ Permitir inutilização posterior (SPEC #10)

---

## Checklist de Implementação

- [ ] Criar migration `NFeCounter`
- [ ] Implementar `src/lib/fiscal/numbering.ts`
- [ ] Atualizar `src/worker/processor.ts`
- [ ] Atualizar `src/lib/fiscal/payload.ts`
- [ ] Atualizar `fiscal-service/src/NfeService.php`
- [ ] Criar `app/api/fiscal/numeracao/route.ts`
- [ ] Atualizar `app/fiscal/config/page.tsx`
- [ ] Rodar migration
- [ ] Seed inicial (série 1)
- [ ] Testar emissão sequencial
- [ ] Testar concorrência (2+ workers)
- [ ] Documentar no README

---

## Dependências

- ❌ Nenhuma (pode ser implementado de forma independente)

## Desbloqueia

- ✅ SPEC #02 (XML Completo) - precisa do número correto
- ✅ SPEC #10 (Inutilização) - precisa rastrear lacunas

---

**Próximo Passo:** Implementar arquivos na ordem do checklist acima.
