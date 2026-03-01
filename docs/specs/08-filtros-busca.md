# SPEC #08 - Filtros e Busca

**Prioridade:** ⭐ Média
**Estimativa:** 3h
**Depende de:** -
**Status:** ⚪ Aguardando

---

## Objetivo

Implementar sistema completo de filtros e busca na página de listagem de NF-es, permitindo que o usuário encontre rapidamente notas fiscais específicas usando múltiplos critérios de busca.

---

## Contexto

Com o crescimento do volume de NF-es emitidas, a listagem pode ficar muito grande. É necessário:
- Filtrar por status (múltipla seleção)
- Buscar por chave de acesso
- Filtrar por período (data inicial/final)
- Buscar por nome do cliente
- Buscar por número da NF-e
- Exportar resultados filtrados para CSV

---

## Arquitetura

```
[Fiscal List Page]
  ↓
[Filter Component]
  - Status (multi-select)
  - Data inicial/final
  - Busca por texto
  ↓
[Build Query String]
  ↓
[GET /api/fiscal/nfe?status=AUTORIZADA&dataInicio=2026-01-01&q=João]
  ↓
[Prisma where + filter]
  ↓
[Return filtered results]
```

---

## Implementação

### 1. API Route - Filtros

**Arquivo:** `app/api/fiscal/nfe/route.ts` (atualizar)

```typescript
import { NextRequest, NextResponse } from 'next/server'
import { PrismaClient, Prisma } from '@prisma/client'

const prisma = new PrismaClient()

export async function GET(req: NextRequest) {
  try {
    const searchParams = req.nextUrl.searchParams

    // Filtros
    const status = searchParams.get('status')?.split(',').filter(Boolean) || []
    const dataInicio = searchParams.get('dataInicio')
    const dataFim = searchParams.get('dataFim')
    const q = searchParams.get('q') // busca texto
    const numero = searchParams.get('numero')
    const chave = searchParams.get('chave')

    // Build where clause
    const where: Prisma.NFeWhereInput = {}

    // Filtro por status (multi-select)
    if (status.length > 0) {
      where.status = { in: status }
    }

    // Filtro por período
    if (dataInicio || dataFim) {
      where.createdAt = {}
      if (dataInicio) {
        where.createdAt.gte = new Date(dataInicio)
      }
      if (dataFim) {
        const fim = new Date(dataFim)
        fim.setHours(23, 59, 59, 999) // Incluir dia inteiro
        where.createdAt.lte = fim
      }
    }

    // Busca por número
    if (numero) {
      where.numero = parseInt(numero)
    }

    // Busca por chave (parcial)
    if (chave) {
      where.chave = {
        contains: chave,
        mode: 'insensitive'
      }
    }

    // Busca por texto (nome do cliente)
    if (q) {
      where.venda = {
        cliente: {
          nome: {
            contains: q,
            mode: 'insensitive'
          }
        }
      }
    }

    const nfes = await prisma.nFe.findMany({
      where,
      orderBy: { createdAt: 'desc' },
      include: {
        venda: {
          include: {
            cliente: {
              select: {
                nome: true,
                cpf: true
              }
            },
            moto: {
              select: {
                marca: true,
                modelo: true,
                chassi: true
              }
            }
          }
        }
      }
    })

    return NextResponse.json(nfes)

  } catch (error: any) {
    return NextResponse.json(
      { error: error.message },
      { status: 500 }
    )
  }
}
```

---

### 2. Componente de Filtros

**Arquivo:** `app/components/FiscalFilters.tsx` (novo)

```typescript
'use client'

import { useState, useEffect } from 'react'

interface FiltersState {
  status: string[]
  dataInicio: string
  dataFim: string
  q: string
  numero: string
  chave: string
}

interface FiscalFiltersProps {
  onFilter: (filters: FiltersState) => void
  onClear: () => void
}

const STATUS_OPTIONS = [
  { value: 'PENDENTE', label: 'Pendente', color: 'bg-zinc-700' },
  { value: 'ASSINADA', label: 'Assinada', color: 'bg-blue-700' },
  { value: 'ENVIADA', label: 'Enviada', color: 'bg-yellow-700' },
  { value: 'AUTORIZADA', label: 'Autorizada', color: 'bg-green-700' },
  { value: 'REJEITADA', label: 'Rejeitada', color: 'bg-red-700' },
  { value: 'CANCELADA', label: 'Cancelada', color: 'bg-orange-700' }
]

export function FiscalFilters({ onFilter, onClear }: FiscalFiltersProps) {
  const [filters, setFilters] = useState<FiltersState>({
    status: [],
    dataInicio: '',
    dataFim: '',
    q: '',
    numero: '',
    chave: ''
  })

  const [showFilters, setShowFilters] = useState(false)

  function handleStatusToggle(status: string) {
    setFilters(prev => ({
      ...prev,
      status: prev.status.includes(status)
        ? prev.status.filter(s => s !== status)
        : [...prev.status, status]
    }))
  }

  function handleApply() {
    onFilter(filters)
  }

  function handleClear() {
    setFilters({
      status: [],
      dataInicio: '',
      dataFim: '',
      q: '',
      numero: '',
      chave: ''
    })
    onClear()
  }

  // Auto-apply em mudanças de texto (debounce)
  useEffect(() => {
    const timeout = setTimeout(() => {
      if (filters.q || filters.numero || filters.chave) {
        onFilter(filters)
      }
    }, 500) // 500ms debounce

    return () => clearTimeout(timeout)
  }, [filters.q, filters.numero, filters.chave])

  const hasActiveFilters =
    filters.status.length > 0 ||
    filters.dataInicio ||
    filters.dataFim ||
    filters.q ||
    filters.numero ||
    filters.chave

  return (
    <div className="mb-6 bg-zinc-900 border border-zinc-800 rounded-lg p-4">
      {/* Header */}
      <div className="flex items-center justify-between mb-4">
        <button
          onClick={() => setShowFilters(!showFilters)}
          className="flex items-center gap-2 text-sm font-medium"
        >
          <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
          </svg>
          Filtros
          {hasActiveFilters && (
            <span className="px-2 py-0.5 bg-blue-600 text-white text-xs rounded-full">
              {filters.status.length + (filters.dataInicio ? 1 : 0) + (filters.q ? 1 : 0) + (filters.numero ? 1 : 0) + (filters.chave ? 1 : 0)}
            </span>
          )}
        </button>

        {hasActiveFilters && (
          <button
            onClick={handleClear}
            className="text-sm text-red-400 hover:text-red-300"
          >
            Limpar filtros
          </button>
        )}
      </div>

      {/* Filtros */}
      {showFilters && (
        <div className="space-y-4">
          {/* Busca por texto */}
          <div>
            <label className="block text-sm mb-2">Buscar cliente</label>
            <input
              type="text"
              value={filters.q}
              onChange={(e) => setFilters({ ...filters, q: e.target.value })}
              placeholder="Nome do cliente..."
              className="w-full p-2 bg-zinc-800 border border-zinc-700 rounded"
            />
          </div>

          {/* Busca por número */}
          <div className="grid grid-cols-2 gap-4">
            <div>
              <label className="block text-sm mb-2">Número da NF-e</label>
              <input
                type="number"
                value={filters.numero}
                onChange={(e) => setFilters({ ...filters, numero: e.target.value })}
                placeholder="123"
                className="w-full p-2 bg-zinc-800 border border-zinc-700 rounded"
              />
            </div>

            <div>
              <label className="block text-sm mb-2">Chave de acesso</label>
              <input
                type="text"
                value={filters.chave}
                onChange={(e) => setFilters({ ...filters, chave: e.target.value })}
                placeholder="35260..."
                className="w-full p-2 bg-zinc-800 border border-zinc-700 rounded"
              />
            </div>
          </div>

          {/* Filtro por período */}
          <div className="grid grid-cols-2 gap-4">
            <div>
              <label className="block text-sm mb-2">Data inicial</label>
              <input
                type="date"
                value={filters.dataInicio}
                onChange={(e) => setFilters({ ...filters, dataInicio: e.target.value })}
                className="w-full p-2 bg-zinc-800 border border-zinc-700 rounded"
              />
            </div>

            <div>
              <label className="block text-sm mb-2">Data final</label>
              <input
                type="date"
                value={filters.dataFim}
                onChange={(e) => setFilters({ ...filters, dataFim: e.target.value })}
                className="w-full p-2 bg-zinc-800 border border-zinc-700 rounded"
              />
            </div>
          </div>

          {/* Filtro por status */}
          <div>
            <label className="block text-sm mb-2">Status (múltipla seleção)</label>
            <div className="flex flex-wrap gap-2">
              {STATUS_OPTIONS.map(option => (
                <button
                  key={option.value}
                  onClick={() => handleStatusToggle(option.value)}
                  className={`px-3 py-1 rounded text-sm transition-all ${
                    filters.status.includes(option.value)
                      ? `${option.color} text-white`
                      : 'bg-zinc-800 text-zinc-400 hover:bg-zinc-700'
                  }`}
                >
                  {option.label}
                </button>
              ))}
            </div>
          </div>

          {/* Botão Aplicar */}
          <button
            onClick={handleApply}
            className="w-full px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
          >
            Aplicar Filtros
          </button>
        </div>
      )}
    </div>
  )
}
```

---

### 3. Página de Listagem Atualizada

**Arquivo:** `app/fiscal/page.tsx`

```typescript
'use client'

import { useState, useEffect } from 'react'
import { FiscalFilters } from '@/components/FiscalFilters'

interface FiltersState {
  status: string[]
  dataInicio: string
  dataFim: string
  q: string
  numero: string
  chave: string
}

export default function FiscalListPage() {
  const [nfes, setNfes] = useState<any[]>([])
  const [loading, setLoading] = useState(true)
  const [activeFilters, setActiveFilters] = useState<FiltersState>({
    status: [],
    dataInicio: '',
    dataFim: '',
    q: '',
    numero: '',
    chave: ''
  })

  async function fetchNfes(filters: FiltersState) {
    setLoading(true)

    try {
      // Build query string
      const params = new URLSearchParams()

      if (filters.status.length > 0) {
        params.set('status', filters.status.join(','))
      }
      if (filters.dataInicio) params.set('dataInicio', filters.dataInicio)
      if (filters.dataFim) params.set('dataFim', filters.dataFim)
      if (filters.q) params.set('q', filters.q)
      if (filters.numero) params.set('numero', filters.numero)
      if (filters.chave) params.set('chave', filters.chave)

      const queryString = params.toString()
      const url = `/api/fiscal/nfe${queryString ? `?${queryString}` : ''}`

      const res = await fetch(url)
      const data = await res.json()

      setNfes(data)
      setActiveFilters(filters)
    } catch (error) {
      console.error(error)
    } finally {
      setLoading(false)
    }
  }

  useEffect(() => {
    fetchNfes(activeFilters)
  }, [])

  function handleFilter(filters: FiltersState) {
    fetchNfes(filters)
  }

  function handleClear() {
    const emptyFilters = {
      status: [],
      dataInicio: '',
      dataFim: '',
      q: '',
      numero: '',
      chave: ''
    }
    fetchNfes(emptyFilters)
  }

  async function handleExportCSV() {
    if (nfes.length === 0) {
      alert('Nenhum resultado para exportar')
      return
    }

    const csvRows = [
      // Header
      ['Número', 'Série', 'Status', 'Chave', 'Cliente', 'Data'].join(','),
      // Data
      ...nfes.map(nfe =>
        [
          nfe.numero || '',
          nfe.serie || '',
          nfe.status,
          nfe.chave || '',
          nfe.venda?.cliente?.nome || '',
          new Date(nfe.createdAt).toLocaleDateString('pt-BR')
        ].join(',')
      )
    ]

    const csvContent = csvRows.join('\n')
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' })
    const link = document.createElement('a')
    link.href = URL.createObjectURL(blob)
    link.download = `nfes-${new Date().toISOString().split('T')[0]}.csv`
    link.click()
  }

  return (
    <div className="p-8 max-w-7xl mx-auto">
      <div className="flex items-center justify-between mb-6">
        <h1 className="text-2xl font-bold">Notas Fiscais</h1>

        <button
          onClick={handleExportCSV}
          disabled={nfes.length === 0}
          className="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed"
        >
          Exportar CSV ({nfes.length})
        </button>
      </div>

      <FiscalFilters onFilter={handleFilter} onClear={handleClear} />

      {loading ? (
        <div className="text-center p-8">Carregando...</div>
      ) : nfes.length === 0 ? (
        <div className="text-center p-8 text-zinc-500">
          Nenhuma NF-e encontrada com os filtros selecionados.
        </div>
      ) : (
        <table className="w-full border border-zinc-800">
          <thead className="bg-zinc-900">
            <tr>
              <th className="p-3 text-left">Número</th>
              <th className="p-3 text-left">Status</th>
              <th className="p-3 text-left">Cliente</th>
              <th className="p-3 text-left">Chave</th>
              <th className="p-3 text-left">Data</th>
              <th className="p-3 text-left">Ações</th>
            </tr>
          </thead>
          <tbody>
            {nfes.map(nfe => (
              <tr key={nfe.id} className="border-t border-zinc-800 hover:bg-zinc-900/50">
                <td className="p-3 font-mono">{nfe.numero || '-'}</td>
                <td className="p-3">
                  <StatusBadge status={nfe.status} />
                </td>
                <td className="p-3">{nfe.venda?.cliente?.nome || '-'}</td>
                <td className="p-3 font-mono text-xs">{nfe.chave || '-'}</td>
                <td className="p-3 text-sm text-zinc-400">
                  {new Date(nfe.createdAt).toLocaleString('pt-BR')}
                </td>
                <td className="p-3">
                  <a
                    href={`/fiscal/${nfe.id}`}
                    className="text-blue-400 hover:underline"
                  >
                    Ver detalhes
                  </a>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      )}

      {/* Contador de resultados */}
      <div className="mt-4 text-sm text-zinc-500 text-center">
        {nfes.length} resultado{nfes.length !== 1 ? 's' : ''} encontrado{nfes.length !== 1 ? 's' : ''}
      </div>
    </div>
  )
}

function StatusBadge({ status }: { status: string }) {
  const colors: Record<string, string> = {
    PENDENTE: 'bg-zinc-700 text-zinc-300',
    ASSINADA: 'bg-blue-700 text-blue-200',
    ENVIADA: 'bg-yellow-700 text-yellow-200',
    AUTORIZADA: 'bg-green-700 text-green-200',
    REJEITADA: 'bg-red-700 text-red-200',
    CANCELADA: 'bg-orange-700 text-orange-200'
  }

  return (
    <span className={`px-2 py-1 rounded text-xs font-medium ${colors[status] || 'bg-zinc-700'}`}>
      {status}
    </span>
  )
}
```

---

## Checklist de Implementação

### Backend
- [ ] Atualizar `GET /api/fiscal/nfe` com query params
- [ ] Implementar filtro por `status` (multi-select)
- [ ] Implementar filtro por `dataInicio` e `dataFim`
- [ ] Implementar busca por `q` (nome do cliente)
- [ ] Implementar busca por `numero`
- [ ] Implementar busca por `chave` (parcial)
- [ ] Otimizar query com índices (se necessário)

### Frontend
- [ ] Criar componente `FiscalFilters`
- [ ] Multi-select de status com badges coloridos
- [ ] Campos de data (inicial/final)
- [ ] Campo de busca por cliente (debounce 500ms)
- [ ] Campo de busca por número
- [ ] Campo de busca por chave
- [ ] Botão "Aplicar Filtros"
- [ ] Botão "Limpar Filtros"
- [ ] Contador de filtros ativos
- [ ] Atualizar página de listagem
- [ ] Botão "Exportar CSV"

### UX
- [ ] Debounce em buscas de texto (500ms)
- [ ] Auto-apply em mudanças de texto
- [ ] Manual apply para status e datas
- [ ] Indicador visual de filtros ativos
- [ ] Mensagem "Nenhum resultado encontrado"
- [ ] Contador de resultados no rodapé
- [ ] Mostrar/ocultar painel de filtros

---

## Testes

### Teste 1: Filtro por Status
```bash
# 1. Selecionar apenas "AUTORIZADA"
# 2. Clicar em "Aplicar Filtros"
# 3. Verificar que apenas NF-es AUTORIZADA aparecem
# 4. Adicionar "REJEITADA"
# 5. Verificar que ambos os status aparecem
```

### Teste 2: Filtro por Período
```bash
# 1. Definir data inicial: 2026-02-01
# 2. Definir data final: 2026-02-28
# 3. Aplicar filtros
# 4. Verificar que apenas NF-es desse período aparecem
```

### Teste 3: Busca por Cliente
```bash
# 1. Digitar "João" no campo de busca
# 2. Aguardar 500ms (debounce)
# 3. Verificar que apenas NF-es de clientes com "João" no nome aparecem
```

### Teste 4: Exportar CSV
```bash
# 1. Aplicar filtros (ex: status AUTORIZADA)
# 2. Clicar em "Exportar CSV"
# 3. Verificar que arquivo foi baixado
# 4. Abrir CSV e verificar que contém apenas resultados filtrados
```

### Teste 5: Limpar Filtros
```bash
# 1. Aplicar múltiplos filtros
# 2. Verificar contador de filtros ativos
# 3. Clicar em "Limpar Filtros"
# 4. Verificar que todos os filtros foram removidos
# 5. Verificar que listagem mostra todos os registros
```

---

## Observações

- **Debounce:** Aplicar automaticamente após 500ms em campos de texto
- **Multi-select:** Status pode ter múltiplos valores selecionados
- **Período:** Data final inclui o dia inteiro (23:59:59)
- **Busca parcial:** Chave de acesso permite busca parcial (útil para copiar/colar)
- **Export CSV:** Incluir apenas resultados filtrados
- **Performance:** Considerar paginação se listagem > 1000 registros

---

## Melhorias Futuras

### Paginação
```typescript
// Query params
const page = parseInt(searchParams.get('page') || '1')
const perPage = 50

const nfes = await prisma.nFe.findMany({
  where,
  skip: (page - 1) * perPage,
  take: perPage,
  orderBy: { createdAt: 'desc' }
})

const total = await prisma.nFe.count({ where })
```

### Ordenação
```typescript
const orderBy = searchParams.get('orderBy') || 'createdAt'
const order = searchParams.get('order') || 'desc'

const nfes = await prisma.nFe.findMany({
  where,
  orderBy: { [orderBy]: order }
})
```

### Salvar Filtros
```typescript
// Salvar no localStorage
localStorage.setItem('fiscal-filters', JSON.stringify(filters))

// Carregar ao montar componente
const savedFilters = localStorage.getItem('fiscal-filters')
if (savedFilters) {
  setFilters(JSON.parse(savedFilters))
}
```

---

## Referências

- Prisma filtering: https://www.prisma.io/docs/concepts/components/prisma-client/filtering-and-sorting
- URLSearchParams: https://developer.mozilla.org/en-US/docs/Web/API/URLSearchParams
- CSV export: https://www.npmjs.com/package/papaparse (alternativa)

---

**Data de Criação:** 2026-02-28
**Última Spec da Fase 2** ✅
