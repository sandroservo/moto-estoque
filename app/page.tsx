'use client'
import { useEffect, useState } from 'react'
import { dashboardService } from '@/services/api'
import { formatCurrency, formatDate } from '@/lib/utils'
import { Topbar } from '@/components/Topbar'
import { Badge } from '@/components/ui/badge'
import { TrendingUp, TrendingDown, Bike, Users, ShoppingCart, DollarSign, Sparkles } from 'lucide-react'

export default function DashboardPage() {
  const [data, setData] = useState<any>(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    dashboardService.obter().then(setData).finally(() => setLoading(false))
  }, [])

  if (loading) return (
    <div className="min-h-screen bg-zinc-950">
      <Topbar title="Dashboard" />
      <div className="p-6 flex items-center justify-center h-96">
        <div className="flex bg-zinc-900 border border-zinc-800 p-4 gap-3 items-center">
          <div className="w-1.5 h-1.5 bg-zinc-700 animate-pulse"></div>
          <div className="w-1.5 h-1.5 bg-red-700 animate-pulse delay-75"></div>
          <div className="w-1.5 h-1.5 bg-zinc-700 animate-pulse delay-150"></div>
          <span className="text-zinc-500 font-bold tracking-widest uppercase text-xs">Carregando dados...</span>
        </div>
      </div>
    </div>
  )

  const cards = [
    {
      label: 'Receita do Mês',
      value: formatCurrency(data?.vendas?.receitaMes || 0),
      icon: DollarSign,
      sub: `${data?.vendas?.crescimento >= 0 ? '+' : ''}${data?.vendas?.crescimento}% vs mês anterior`,
      up: Number(data?.vendas?.crescimento) >= 0,
      color: 'text-zinc-100',
    },
    {
      label: 'Vendas no Mês',
      value: data?.vendas?.qtdMes || 0,
      icon: ShoppingCart,
      sub: `${data?.vendas?.qtdMesAnterior} no mês anterior`,
      color: 'text-zinc-100',
    },
    {
      label: 'Motos Disponíveis',
      value: data?.estoque?.disponivel || 0,
      icon: Bike,
      sub: `${data?.estoque?.total} total no estoque`,
      color: 'text-zinc-100',
    },
    {
      label: 'Total de Clientes',
      value: data?.totalClientes || 0,
      icon: Users,
      sub: 'Clientes cadastrados',
      color: 'text-zinc-100',
    },
  ]

  return (
    <div className="min-h-screen bg-zinc-950">
      <Topbar title="Dashboard" />
      <div className="p-8 space-y-8">

        {/* Header */}
        <div>
          <h2 className="text-3xl font-extrabold tracking-tighter text-white uppercase">Visão<span className="text-red-700">/</span>Geral</h2>
          <p className="text-sm font-bold tracking-widest text-zinc-500 uppercase mt-1">Status Operacional da Concessionária</p>
        </div>

        {/* Cards */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          {cards.map((card) => (
            <div key={card.label} className="bg-zinc-950 border-2 border-zinc-800 p-6 hover:border-zinc-700 transition-colors relative group">
              <div className="absolute top-0 left-0 w-full h-1 bg-transparent group-hover:bg-red-700 transition-colors"></div>
              <div className="flex items-start justify-between mb-8">
                <div className="text-zinc-500 group-hover:text-red-500 transition-colors">
                  <card.icon size={24} strokeWidth={2} />
                </div>
                {card.up !== undefined && (
                  <div className={`flex items-center gap-1 font-bold tracking-wider uppercase text-[10px] ${card.up ? 'text-emerald-500' : 'text-red-500'}`}>
                    {card.up ? <TrendingUp size={12} /> : <TrendingDown size={12} />}
                    <span>{Math.abs(Number(data?.vendas?.crescimento))}%</span>
                  </div>
                )}
              </div>
              <div>
                <div className="text-[10px] text-zinc-500 font-bold uppercase tracking-widest mb-1">{card.label}</div>
                <div className={`text-4xl font-extrabold tracking-tighter ${card.color} mb-3`}>
                  {card.value}
                </div>
                <div className="text-xs text-zinc-600 font-medium">{card.sub}</div>
              </div>
            </div>
          ))}
        </div>

        {/* Estoque Status + Últimas Vendas */}
        <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
          <div className="bg-zinc-950 border-2 border-zinc-800 p-6">
            <h3 className="text-xs font-bold text-zinc-400 uppercase tracking-widest mb-8 flex items-center justify-between">
              <span>Status do Estoque</span>
              <div className="w-2 h-2 bg-red-700"></div>
            </h3>
            <div className="space-y-6">
              {[
                { label: 'Disponíveis', count: data?.estoque?.disponivel, color: 'text-emerald-500', barCol: 'bg-emerald-500', total: data?.estoque?.total },
                { label: 'Vendidas', count: data?.estoque?.vendida, color: 'text-zinc-100', barCol: 'bg-zinc-500', total: data?.estoque?.total },
                { label: 'Reservadas', count: data?.estoque?.reservada, color: 'text-amber-500', barCol: 'bg-amber-500', total: data?.estoque?.total },
              ].map(item => (
                <div key={item.label}>
                  <div className="flex justify-between items-baseline mb-2">
                    <span className="text-[10px] text-zinc-500 font-bold uppercase tracking-widest">{item.label}</span>
                    <span className={`text-xl font-extrabold tracking-tighter ${item.color}`}>{item.count}</span>
                  </div>
                  <div className="h-1 bg-zinc-900 w-full">
                    <div
                      className={`h-full ${item.barCol}`}
                      style={{ width: item.total > 0 ? `${(item.count / item.total) * 100}%` : '0%' }}
                    />
                  </div>
                </div>
              ))}
            </div>
          </div>

          <div className="lg:col-span-2 bg-zinc-950 border-2 border-zinc-800 p-0">
            <div className="p-6 border-b border-zinc-800 flex items-center justify-between">
              <h3 className="text-xs font-bold text-zinc-400 uppercase tracking-widest flex items-center gap-3">
                <Bike size={16} /> Últimas Vendas
              </h3>
            </div>
            <div className="divide-y divide-zinc-800">
              {data?.ultimasVendas?.length === 0 && (
                <div className="text-zinc-600 font-bold uppercase tracking-widest text-xs text-center py-12">Nenhuma venda registrada</div>
              )}
              {data?.ultimasVendas?.map((v: any) => (
                <div key={v.id} className="flex items-center justify-between p-4 px-6 hover:bg-zinc-900 group transition-colors">
                  <div className="flex items-center gap-4">
                    <div>
                      <div className="text-sm font-bold text-zinc-100 uppercase tracking-wide group-hover:text-red-500 transition-colors">{v.moto?.marca} {v.moto?.modelo}</div>
                      <div className="text-[10px] text-zinc-500 font-bold uppercase tracking-widest">{v.cliente?.nome} · {formatDate(v.createdAt)}</div>
                    </div>
                  </div>
                  <div className="text-right flex items-center gap-6">
                    <Badge label={v.formaPgto} />
                    <div className="text-lg font-extrabold tracking-tighter text-zinc-100 w-24 text-right">{formatCurrency(v.valor)}</div>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </div>
      </div>
    </div>
  )
}
