# SPEC #06 - Sincronização em Tempo Real

**Prioridade:** ⭐ Média
**Estimativa:** 2h
**Depende de:** SPEC #01
**Status:** ⚪ Aguardando

---

## Objetivo

Implementar sincronização automática em tempo real nas páginas de listagem e detalhes de NF-e, permitindo que o usuário veja atualizações de status sem precisar recarregar a página manualmente.

---

## Contexto

Atualmente, após solicitar a emissão de uma NF-e, o usuário precisa recarregar a página manualmente para ver a atualização de status (PENDENTE → ENVIADA → AUTORIZADA).

Com sincronização em tempo real:
- A página de detalhes atualiza automaticamente enquanto processa
- Indicador visual mostra "Processando..."
- Notificação quando a NF-e for autorizada ou rejeitada
- Polling automático com intervalo configurável

---

## Arquitetura

```
[Fiscal Detail Page]
  ↓ (useEffect on mount)
[Start Polling Loop]
  ↓ (every 2 seconds)
[GET /api/fiscal/nfe/{vendaId}]
  ↓ (compare status)
[Update UI if changed]
  ↓ (if AUTORIZADA or REJEITADA)
[Stop Polling + Notify User]
```

---

## Implementação

### 1. Hook de Polling

**Arquivo:** `app/hooks/usePolling.ts` (novo)

```typescript
import { useEffect, useRef, useState } from 'react'

interface UsePollingOptions<T> {
  fetchFn: () => Promise<T>
  interval?: number // ms
  shouldStop?: (data: T) => boolean
  onUpdate?: (data: T) => void
  enabled?: boolean
}

export function usePolling<T>({
  fetchFn,
  interval = 2000,
  shouldStop,
  onUpdate,
  enabled = true
}: UsePollingOptions<T>) {
  const [data, setData] = useState<T | null>(null)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState<string | null>(null)
  const intervalRef = useRef<NodeJS.Timeout | null>(null)

  useEffect(() => {
    if (!enabled) {
      return
    }

    async function poll() {
      try {
        const result = await fetchFn()
        setData(result)
        setLoading(false)
        setError(null)

        if (onUpdate) {
          onUpdate(result)
        }

        // Verificar se deve parar
        if (shouldStop && shouldStop(result)) {
          if (intervalRef.current) {
            clearInterval(intervalRef.current)
            intervalRef.current = null
          }
        }
      } catch (err: any) {
        setError(err.message)
        setLoading(false)
      }
    }

    // Poll imediato
    poll()

    // Polling periódico
    intervalRef.current = setInterval(poll, interval)

    // Cleanup
    return () => {
      if (intervalRef.current) {
        clearInterval(intervalRef.current)
      }
    }
  }, [enabled, interval])

  return { data, loading, error }
}
```

---

### 2. Página de Detalhes com Polling

**Arquivo:** `app/fiscal/[id]/page.tsx`

```typescript
'use client'

import { usePolling } from '@/hooks/usePolling'
import { useState, useEffect } from 'react'

interface NFe {
  id: string
  vendaId: string
  status: string
  numero: number | null
  chave: string | null
  // ... outros campos
}

export default function FiscalDetailPage({ params }: { params: { id: string } }) {
  const [previousStatus, setPreviousStatus] = useState<string | null>(null)
  const [notification, setNotification] = useState<string | null>(null)

  // Polling com auto-stop
  const { data: nfe, loading } = usePolling<NFe>({
    fetchFn: async () => {
      const res = await fetch(`/api/fiscal/nfe/${params.id}`)
      if (!res.ok) throw new Error('Erro ao carregar NFe')
      return res.json()
    },
    interval: 2000, // 2 segundos
    shouldStop: (data) => {
      // Parar polling quando atingir status final
      return ['AUTORIZADA', 'REJEITADA', 'CANCELADA', 'FAILED'].includes(data.status)
    },
    onUpdate: (data) => {
      // Detectar mudança de status
      if (previousStatus && previousStatus !== data.status) {
        handleStatusChange(previousStatus, data.status)
      }
      setPreviousStatus(data.status)
    },
    enabled: true
  })

  function handleStatusChange(from: string, to: string) {
    console.log(`Status changed: ${from} → ${to}`)

    if (to === 'AUTORIZADA') {
      setNotification('✅ NF-e autorizada com sucesso!')
      setTimeout(() => setNotification(null), 5000)
    } else if (to === 'REJEITADA') {
      setNotification('❌ NF-e rejeitada pela SEFAZ')
      setTimeout(() => setNotification(null), 5000)
    } else if (to === 'CANCELADA') {
      setNotification('⚠️ NF-e cancelada')
      setTimeout(() => setNotification(null), 5000)
    }
  }

  if (loading && !nfe) {
    return <div className="p-8">Carregando...</div>
  }

  if (!nfe) {
    return <div className="p-8">NF-e não encontrada</div>
  }

  const isProcessing = ['PENDENTE', 'ASSINADA', 'ENVIADA'].includes(nfe.status)

  return (
    <div className="p-8 max-w-4xl mx-auto">
      {/* Notificação Toast */}
      {notification && (
        <div className="fixed top-4 right-4 bg-green-600 text-white px-6 py-3 rounded shadow-lg z-50 animate-fade-in">
          {notification}
        </div>
      )}

      {/* Indicador de Processamento */}
      {isProcessing && (
        <div className="mb-6 p-4 bg-yellow-900/30 border border-yellow-600 rounded flex items-center gap-3">
          <div className="animate-spin h-5 w-5 border-2 border-yellow-500 border-t-transparent rounded-full"></div>
          <span className="text-yellow-200">
            Processando... A página será atualizada automaticamente.
          </span>
        </div>
      )}

      <h1 className="text-2xl font-bold mb-6">Detalhes da NF-e</h1>

      {/* Status Badge */}
      <div className="mb-6">
        <StatusBadge status={nfe.status} />
      </div>

      {/* Informações da NF-e */}
      <div className="bg-zinc-900 border border-zinc-800 rounded p-6 space-y-4">
        <div className="grid grid-cols-2 gap-4">
          <div>
            <div className="text-sm text-zinc-500">Número</div>
            <div className="text-lg font-mono">
              {nfe.numero || <span className="text-zinc-600">Aguardando...</span>}
            </div>
          </div>

          <div>
            <div className="text-sm text-zinc-500">Série</div>
            <div className="text-lg font-mono">
              {nfe.serie || <span className="text-zinc-600">Aguardando...</span>}
            </div>
          </div>

          <div className="col-span-2">
            <div className="text-sm text-zinc-500">Chave de Acesso</div>
            <div className="text-sm font-mono break-all">
              {nfe.chave || <span className="text-zinc-600">Aguardando...</span>}
            </div>
          </div>
        </div>
      </div>

      {/* Botões de Ação */}
      {nfe.status === 'AUTORIZADA' && (
        <div className="mt-6 flex gap-3">
          <a
            href={`/api/fiscal/nfe/${nfe.vendaId}/xml`}
            download
            className="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
          >
            Baixar XML
          </a>
          <a
            href={`/api/fiscal/nfe/${nfe.vendaId}/danfe`}
            download
            className="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700"
          >
            Baixar DANFE
          </a>
        </div>
      )}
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
    <span className={`px-3 py-1 rounded text-sm font-medium ${colors[status] || 'bg-zinc-700'}`}>
      {status}
    </span>
  )
}
```

---

### 3. Página de Listagem com Auto-Refresh

**Arquivo:** `app/fiscal/page.tsx`

```typescript
'use client'

import { usePolling } from '@/hooks/usePolling'
import { useState } from 'react'

interface NFe {
  id: string
  vendaId: string
  status: string
  numero: number | null
  chave: string | null
  createdAt: string
}

export default function FiscalListPage() {
  const [autoRefresh, setAutoRefresh] = useState(true)

  const { data: nfes, loading } = usePolling<NFe[]>({
    fetchFn: async () => {
      const res = await fetch('/api/fiscal/nfe')
      if (!res.ok) throw new Error('Erro ao carregar NF-es')
      return res.json()
    },
    interval: 5000, // 5 segundos (mais lento que detalhes)
    enabled: autoRefresh
  })

  // Contar NF-es em processamento
  const processing = nfes?.filter(n =>
    ['PENDENTE', 'ASSINADA', 'ENVIADA'].includes(n.status)
  ).length || 0

  return (
    <div className="p-8 max-w-6xl mx-auto">
      <div className="flex items-center justify-between mb-6">
        <h1 className="text-2xl font-bold">Notas Fiscais</h1>

        {/* Toggle Auto-Refresh */}
        <label className="flex items-center gap-2 cursor-pointer">
          <input
            type="checkbox"
            checked={autoRefresh}
            onChange={(e) => setAutoRefresh(e.target.checked)}
            className="w-4 h-4"
          />
          <span className="text-sm">
            Atualização automática
            {processing > 0 && <span className="ml-2 text-yellow-400">({processing} processando)</span>}
          </span>
        </label>
      </div>

      {loading && !nfes ? (
        <div>Carregando...</div>
      ) : (
        <table className="w-full border border-zinc-800">
          <thead className="bg-zinc-900">
            <tr>
              <th className="p-3 text-left">Número</th>
              <th className="p-3 text-left">Status</th>
              <th className="p-3 text-left">Chave</th>
              <th className="p-3 text-left">Data</th>
              <th className="p-3 text-left">Ações</th>
            </tr>
          </thead>
          <tbody>
            {nfes?.map(nfe => (
              <tr key={nfe.id} className="border-t border-zinc-800 hover:bg-zinc-900/50">
                <td className="p-3 font-mono">{nfe.numero || '-'}</td>
                <td className="p-3">
                  <StatusBadge status={nfe.status} />
                </td>
                <td className="p-3 font-mono text-sm">{nfe.chave || '-'}</td>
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

### 4. Animações CSS

**Arquivo:** `app/globals.css`

Adicionar:

```css
@keyframes fade-in {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade-in {
  animation: fade-in 0.3s ease-out;
}
```

---

## Checklist de Implementação

### Backend
- [x] API routes já existentes (`GET /api/fiscal/nfe`, `GET /api/fiscal/nfe/[vendaId]`)
- [ ] Adicionar campo `lastStatusChange` na NFe (opcional)

### Frontend
- [ ] Criar hook `usePolling` em `app/hooks/usePolling.ts`
- [ ] Atualizar `app/fiscal/[id]/page.tsx` com polling
- [ ] Adicionar indicador "Processando..."
- [ ] Implementar notificações toast
- [ ] Adicionar animações CSS
- [ ] Atualizar `app/fiscal/page.tsx` com auto-refresh
- [ ] Adicionar toggle de auto-refresh na listagem
- [ ] Mostrar contador de NF-es em processamento

### UX
- [ ] Spinner visual enquanto processa
- [ ] Toast de notificação em mudanças de status
- [ ] Auto-stop quando status final
- [ ] Permitir desabilitar auto-refresh (economia de recursos)

---

## Testes

### Teste 1: Polling na Página de Detalhes
```bash
# 1. Abrir página de detalhes de uma NFe PENDENTE
# 2. Observar atualizações automáticas (2s)
# 3. Verificar que polling para quando AUTORIZADA
# 4. Verificar notificação toast
```

### Teste 2: Auto-Refresh na Listagem
```bash
# 1. Abrir listagem com NF-es em processamento
# 2. Verificar atualização a cada 5s
# 3. Desabilitar auto-refresh
# 4. Verificar que polling para
# 5. Reabilitar e verificar que retoma
```

### Teste 3: Performance
```bash
# Verificar com DevTools Network:
# - Intervalo correto (2s detalhes, 5s listagem)
# - Polling para quando esperado
# - Sem memory leaks (clearInterval on unmount)
```

---

## Otimizações

### Conditional Polling
Só fazer polling se houver NF-es em processamento:

```typescript
const hasProcessing = nfes?.some(n =>
  ['PENDENTE', 'ASSINADA', 'ENVIADA'].includes(n.status)
)

const { data } = usePolling({
  // ...
  enabled: hasProcessing // ← só poll se necessário
})
```

### Backoff Exponencial
Aumentar intervalo se nenhuma mudança:

```typescript
const [interval, setInterval] = useState(2000)

onUpdate: (data) => {
  if (data.status === previousStatus) {
    // Sem mudança, aumentar intervalo
    setInterval(prev => Math.min(prev * 1.5, 10000)) // max 10s
  } else {
    // Mudança detectada, voltar ao normal
    setInterval(2000)
  }
}
```

---

## Observações

- Polling mais rápido na página de detalhes (2s)
- Polling mais lento na listagem (5s) para economizar recursos
- Auto-stop quando atingir status final
- Permitir desabilitar auto-refresh manualmente
- Notificações visuais de mudança de status
- Cleanup adequado no unmount (evitar memory leaks)

---

## Referências

- [React useEffect Hook](https://react.dev/reference/react/useEffect)
- [setInterval Cleanup](https://developer.mozilla.org/en-US/docs/Web/API/clearInterval)

---

**Data de Criação:** 2026-02-28
**Próxima Spec:** [07-status-vendas.md](07-status-vendas.md)
