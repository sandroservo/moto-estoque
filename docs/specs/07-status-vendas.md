# SPEC #07 - Status NFe em Vendas

**Prioridade:** ⭐ Média
**Estimativa:** 2h
**Depende de:** SPEC #01
**Status:** ⚪ Aguardando

---

## Objetivo

Exibir o status da NF-e diretamente na página de listagem de vendas, permitindo que o usuário veja de forma visual e rápida quais vendas possuem NF-e emitida, pendente, ou sem NF-e.

---

## Contexto

Atualmente, a página de vendas não mostra informações sobre NF-e. O usuário precisa:
1. Ir para a página de vendas
2. Clicar em "Emitir NFe"
3. Verificar na página de NF-es se foi autorizada

Com esta feature:
- Badge visual na listagem de vendas
- Link direto para detalhes da NF-e
- Desabilitar botão "Emitir NFe" se já autorizada
- Indicador de status (Sem NFe / Pendente / Autorizada / Rejeitada / Cancelada)

---

## Arquitetura

```
[Vendas Page]
  ↓ (incluir NFe na query)
[Prisma include: { nfe: true }]
  ↓
[Render NFeBadge]
  - Sem NFe → Badge cinza
  - PENDENTE → Badge amarelo
  - AUTORIZADA → Badge verde + link
  - REJEITADA → Badge vermelho
  - CANCELADA → Badge laranja
```

---

## Implementação

### 1. API Route - Listar Vendas com NFe

**Arquivo:** `app/api/vendas/route.ts` (atualizar)

```typescript
import { NextResponse } from 'next/server'
import { PrismaClient } from '@prisma/client'

const prisma = new PrismaClient()

export async function GET() {
  try {
    const vendas = await prisma.venda.findMany({
      orderBy: { createdAt: 'desc' },
      include: {
        cliente: {
          select: {
            id: true,
            nome: true,
            cpf: true
          }
        },
        moto: {
          select: {
            id: true,
            marca: true,
            modelo: true,
            ano: true,
            placa: true
          }
        },
        nfe: {  // ← INCLUIR NFE
          select: {
            id: true,
            status: true,
            numero: true,
            chave: true,
            serie: true,
            createdAt: true
          }
        }
      }
    })

    return NextResponse.json(vendas)
  } catch (error: any) {
    return NextResponse.json(
      { error: error.message },
      { status: 500 }
    )
  }
}
```

---

### 2. Componente NFeBadge

**Arquivo:** `app/components/NFeBadge.tsx` (novo)

```typescript
interface NFe {
  id: string
  status: string
  numero: number | null
  chave: string | null
}

interface NFeBadgeProps {
  nfe: NFe | null
}

export function NFeBadge({ nfe }: NFeBadgeProps) {
  if (!nfe) {
    return (
      <span className="px-2 py-1 rounded text-xs bg-zinc-800 text-zinc-400">
        Sem NF-e
      </span>
    )
  }

  const configs: Record<string, { bg: string; text: string; label: string }> = {
    PENDENTE: {
      bg: 'bg-zinc-700',
      text: 'text-zinc-300',
      label: 'Pendente'
    },
    ASSINADA: {
      bg: 'bg-blue-700',
      text: 'text-blue-200',
      label: 'Assinada'
    },
    ENVIADA: {
      bg: 'bg-yellow-700',
      text: 'text-yellow-200',
      label: 'Enviada'
    },
    AUTORIZADA: {
      bg: 'bg-green-700',
      text: 'text-green-200',
      label: `Nº ${nfe.numero || '?'}`
    },
    REJEITADA: {
      bg: 'bg-red-700',
      text: 'text-red-200',
      label: 'Rejeitada'
    },
    CANCELADA: {
      bg: 'bg-orange-700',
      text: 'text-orange-200',
      label: 'Cancelada'
    }
  }

  const config = configs[nfe.status] || configs.PENDENTE

  return (
    <a
      href={`/fiscal/${nfe.id}`}
      className={`inline-block px-2 py-1 rounded text-xs font-medium ${config.bg} ${config.text} hover:opacity-80 transition-opacity`}
      title={`Ver detalhes da NF-e (${nfe.status})`}
    >
      {config.label}
    </a>
  )
}
```

---

### 3. Página de Vendas Atualizada

**Arquivo:** `app/vendas/page.tsx`

```typescript
'use client'

import { useEffect, useState } from 'react'
import { NFeBadge } from '@/components/NFeBadge'

interface Venda {
  id: string
  valor: number
  desconto: number
  status: string
  createdAt: string
  cliente: {
    id: string
    nome: string
    cpf: string
  }
  moto: {
    id: string
    marca: string
    modelo: string
    ano: number
    placa: string
  }
  nfe: {
    id: string
    status: string
    numero: number | null
    chave: string | null
  } | null
}

export default function VendasPage() {
  const [vendas, setVendas] = useState<Venda[]>([])
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    fetch('/api/vendas')
      .then(res => res.json())
      .then(data => {
        setVendas(data)
        setLoading(false)
      })
      .catch(err => {
        console.error(err)
        setLoading(false)
      })
  }, [])

  if (loading) {
    return <div className="p-8">Carregando...</div>
  }

  return (
    <div className="p-8 max-w-7xl mx-auto">
      <h1 className="text-2xl font-bold mb-6">Vendas</h1>

      <table className="w-full border border-zinc-800">
        <thead className="bg-zinc-900">
          <tr>
            <th className="p-3 text-left">Cliente</th>
            <th className="p-3 text-left">Moto</th>
            <th className="p-3 text-right">Valor</th>
            <th className="p-3 text-center">Status Venda</th>
            <th className="p-3 text-center">NF-e</th>
            <th className="p-3 text-center">Ações</th>
          </tr>
        </thead>
        <tbody>
          {vendas.map(venda => (
            <VendaRow key={venda.id} venda={venda} />
          ))}
        </tbody>
      </table>
    </div>
  )
}

function VendaRow({ venda }: { venda: Venda }) {
  const [emitindo, setEmitindo] = useState(false)

  // Desabilitar botão se já tem NFe AUTORIZADA
  const nfeAutorizada = venda.nfe?.status === 'AUTORIZADA'
  const nfeCancelada = venda.nfe?.status === 'CANCELADA'
  const podeEmitir = venda.status === 'CONCLUIDA' && !nfeAutorizada

  async function handleEmitir() {
    if (!confirm('Deseja emitir NF-e para esta venda?')) {
      return
    }

    setEmitindo(true)

    try {
      const response = await fetch(`/api/fiscal/nfe/${venda.id}/enviar`, {
        method: 'POST'
      })

      const data = await response.json()

      if (!response.ok) {
        throw new Error(data.error || 'Erro ao emitir NF-e')
      }

      alert('NF-e enfileirada para emissão!')
      window.location.reload()

    } catch (error: any) {
      alert(error.message)
      setEmitindo(false)
    }
  }

  return (
    <tr className="border-t border-zinc-800 hover:bg-zinc-900/50">
      <td className="p-3">
        <div className="font-medium">{venda.cliente.nome}</div>
        <div className="text-sm text-zinc-500">{venda.cliente.cpf}</div>
      </td>

      <td className="p-3">
        <div className="font-medium">{venda.moto.marca} {venda.moto.modelo}</div>
        <div className="text-sm text-zinc-500">
          {venda.moto.ano} · {venda.moto.placa}
        </div>
      </td>

      <td className="p-3 text-right font-mono">
        R$ {venda.valor.toLocaleString('pt-BR', { minimumFractionDigits: 2 })}
      </td>

      <td className="p-3 text-center">
        <VendaStatusBadge status={venda.status} />
      </td>

      <td className="p-3 text-center">
        <NFeBadge nfe={venda.nfe} />
      </td>

      <td className="p-3 text-center">
        {nfeAutorizada ? (
          <span className="text-xs text-zinc-500">NF-e autorizada</span>
        ) : nfeCancelada ? (
          <button
            onClick={handleEmitir}
            disabled={emitindo || !podeEmitir}
            className="px-3 py-1 bg-blue-600 text-white text-sm rounded hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            {emitindo ? 'Emitindo...' : 'Reemitir NF-e'}
          </button>
        ) : venda.nfe ? (
          <a
            href={`/fiscal/${venda.nfe.id}`}
            className="text-blue-400 text-sm hover:underline"
          >
            Ver status
          </a>
        ) : (
          <button
            onClick={handleEmitir}
            disabled={emitindo || !podeEmitir}
            className="px-3 py-1 bg-blue-600 text-white text-sm rounded hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed"
            title={!podeEmitir ? 'Venda deve estar CONCLUIDA' : ''}
          >
            {emitindo ? 'Emitindo...' : 'Emitir NF-e'}
          </button>
        )}
      </td>
    </tr>
  )
}

function VendaStatusBadge({ status }: { status: string }) {
  const configs: Record<string, { bg: string; text: string }> = {
    PENDENTE: { bg: 'bg-yellow-700', text: 'text-yellow-200' },
    CONCLUIDA: { bg: 'bg-green-700', text: 'text-green-200' },
    CANCELADA: { bg: 'bg-red-700', text: 'text-red-200' }
  }

  const config = configs[status] || { bg: 'bg-zinc-700', text: 'text-zinc-300' }

  return (
    <span className={`px-2 py-1 rounded text-xs font-medium ${config.bg} ${config.text}`}>
      {status}
    </span>
  )
}
```

---

### 4. Indicadores Visuais Adicionais

**Arquivo:** `app/vendas/page.tsx` (adicionar contadores)

Adicionar no topo da página:

```typescript
function VendasSummary({ vendas }: { vendas: Venda[] }) {
  const stats = {
    total: vendas.length,
    semNfe: vendas.filter(v => !v.nfe).length,
    pendente: vendas.filter(v => v.nfe?.status === 'PENDENTE' || v.nfe?.status === 'ENVIADA').length,
    autorizada: vendas.filter(v => v.nfe?.status === 'AUTORIZADA').length,
    rejeitada: vendas.filter(v => v.nfe?.status === 'REJEITADA').length,
    cancelada: vendas.filter(v => v.nfe?.status === 'CANCELADA').length
  }

  return (
    <div className="grid grid-cols-6 gap-4 mb-6">
      <StatCard label="Total" value={stats.total} color="zinc" />
      <StatCard label="Sem NF-e" value={stats.semNfe} color="zinc" />
      <StatCard label="Processando" value={stats.pendente} color="yellow" />
      <StatCard label="Autorizadas" value={stats.autorizada} color="green" />
      <StatCard label="Rejeitadas" value={stats.rejeitada} color="red" />
      <StatCard label="Canceladas" value={stats.cancelada} color="orange" />
    </div>
  )
}

function StatCard({ label, value, color }: { label: string; value: number; color: string }) {
  const colors: Record<string, string> = {
    zinc: 'bg-zinc-900 border-zinc-700',
    yellow: 'bg-yellow-900/30 border-yellow-700',
    green: 'bg-green-900/30 border-green-700',
    red: 'bg-red-900/30 border-red-700',
    orange: 'bg-orange-900/30 border-orange-700'
  }

  return (
    <div className={`p-4 border rounded ${colors[color]}`}>
      <div className="text-2xl font-bold">{value}</div>
      <div className="text-sm text-zinc-400">{label}</div>
    </div>
  )
}

// Usar no return do VendasPage:
<VendasSummary vendas={vendas} />
```

---

## Checklist de Implementação

### Backend
- [ ] Atualizar `GET /api/vendas` para incluir `nfe` na query
- [ ] Adicionar `select` específico para otimizar (apenas campos necessários)

### Frontend
- [ ] Criar componente `NFeBadge`
- [ ] Atualizar `app/vendas/page.tsx`
- [ ] Adicionar coluna "NF-e" na tabela
- [ ] Desabilitar botão "Emitir NF-e" se já autorizada
- [ ] Link direto para detalhes da NF-e
- [ ] Criar componente `VendasSummary` (contador de stats)
- [ ] Adicionar tooltips explicativos

### UX
- [ ] Badge verde para AUTORIZADA com número da NF-e
- [ ] Badge vermelho para REJEITADA
- [ ] Badge amarelo para PENDENTE/ENVIADA
- [ ] Badge laranja para CANCELADA
- [ ] Badge cinza para "Sem NF-e"
- [ ] Hover effects nos badges
- [ ] Mensagem "NF-e autorizada" se tentar emitir novamente

---

## Testes

### Teste 1: Visualização de Badges
```bash
# Criar 5 vendas com diferentes status de NF-e:
# 1. Venda sem NF-e → Badge "Sem NF-e"
# 2. Venda com NFe PENDENTE → Badge "Pendente"
# 3. Venda com NFe AUTORIZADA → Badge "Nº 123"
# 4. Venda com NFe REJEITADA → Badge "Rejeitada"
# 5. Venda com NFe CANCELADA → Badge "Cancelada"

# Verificar cores corretas
# Verificar links funcionando
```

### Teste 2: Desabilitar Botão Emitir
```bash
# 1. Venda com NFe AUTORIZADA
# 2. Tentar clicar em "Emitir NF-e"
# 3. Deve mostrar "NF-e autorizada" (desabilitado)
```

### Teste 3: Contadores
```bash
# 1. Verificar que contadores estão corretos
# 2. Emitir nova NF-e
# 3. Recarregar página
# 4. Verificar que contadores atualizaram
```

---

## Mockups

### Badge States

```
┌─────────────┐
│  Sem NF-e   │  (cinza)
└─────────────┘

┌─────────────┐
│  Pendente   │  (amarelo)
└─────────────┘

┌─────────────┐
│  Enviada    │  (amarelo)
└─────────────┘

┌─────────────┐
│   Nº 123    │  (verde) → link para /fiscal/{id}
└─────────────┘

┌─────────────┐
│  Rejeitada  │  (vermelho) → link para /fiscal/{id}
└─────────────┘

┌─────────────┐
│  Cancelada  │  (laranja) → link para /fiscal/{id}
└─────────────┘
```

### Tabela de Vendas

```
┌────────────┬──────────┬────────┬──────────────┬───────────┬──────────────┐
│  Cliente   │   Moto   │ Valor  │ Status Venda │    NF-e   │    Ações     │
├────────────┼──────────┼────────┼──────────────┼───────────┼──────────────┤
│ João Silva │ Honda CG │ 15.000 │  CONCLUIDA   │  Nº 123   │ Ver detalhes │
│ CPF 123... │ 2020     │        │   (verde)    │ (verde)   │              │
├────────────┼──────────┼────────┼──────────────┼───────────┼──────────────┤
│ Maria S.   │ Yamaha   │ 12.000 │  CONCLUIDA   │ Pendente  │ Ver status   │
│ CPF 456... │ 2019     │        │   (verde)    │ (amarelo) │              │
├────────────┼──────────┼────────┼──────────────┼───────────┼──────────────┤
│ José A.    │ Suzuki   │ 8.000  │  CONCLUIDA   │ Sem NF-e  │ Emitir NF-e  │
│ CPF 789... │ 2018     │        │   (verde)    │  (cinza)  │   (botão)    │
└────────────┴──────────┴────────┴──────────────┴───────────┴──────────────┘
```

---

## Observações

- Incluir apenas campos necessários da NFe no `select` (otimização)
- Badge clicável leva direto para detalhes da NF-e
- Desabilitar botão "Emitir NF-e" se já autorizada
- Permitir reemissão se CANCELADA
- Contadores ajudam a ter visão geral rápida
- Usar cores consistentes com SPEC #06 (StatusBadge)

---

## Referências

- Prisma `include` docs: https://www.prisma.io/docs/concepts/components/prisma-client/relation-queries#nested-reads
- Tailwind CSS colors: https://tailwindcss.com/docs/customizing-colors

---

**Data de Criação:** 2026-02-28
**Próxima Spec:** [08-filtros-busca.md](08-filtros-busca.md)
