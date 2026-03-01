'use client'
import { useEffect, useState } from 'react'
import { vendasService, motosService } from '@/services/api'
import { formatCurrency } from '@/lib/utils'
import { Topbar } from '@/components/Topbar'
import { BarChart, Bar, XAxis, YAxis, CartesianGrid, Tooltip, ResponsiveContainer, PieChart, Pie, Cell, Legend } from 'recharts'

const COLORS = ['#f97316', '#3b82f6', '#10b981', '#8b5cf6']

export default function RelatoriosPage() {
  const [vendas, setVendas] = useState<any[]>([])
  const [motos, setMotos] = useState<any[]>([])
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    Promise.all([vendasService.listar(), motosService.listar()])
      .then(([v, m]) => { setVendas(v); setMotos(m) })
      .finally(() => setLoading(false))
  }, [])

  // Receita por mês (últimos 6 meses)
  const receitaPorMes = () => {
    const meses: Record<string, number> = {}
    vendas.filter(v => v.status === 'CONCLUIDA').forEach(v => {
      const d = new Date(v.createdAt)
      const key = `${d.getMonth() + 1}/${d.getFullYear()}`
      meses[key] = (meses[key] || 0) + v.valor
    })
    return Object.entries(meses).slice(-6).map(([mes, receita]) => ({ mes, receita }))
  }

  // Por forma de pgto
  const porPgto = () => {
    const counts: Record<string, number> = {}
    vendas.filter(v => v.status === 'CONCLUIDA').forEach(v => {
      counts[v.formaPgto] = (counts[v.formaPgto] || 0) + 1
    })
    return Object.entries(counts).map(([name, value]) => ({ name, value }))
  }

  // Top marcas por receita
  const topMarcas = () => {
    const marcas: Record<string, number> = {}
    vendas.filter(v => v.status === 'CONCLUIDA').forEach(v => {
      const marca = v.moto?.marca || 'Outros'
      marcas[marca] = (marcas[marca] || 0) + v.valor
    })
    return Object.entries(marcas)
      .sort((a, b) => b[1] - a[1])
      .slice(0, 5)
      .map(([marca, receita]) => ({ marca, receita }))
  }

  const totalReceita = vendas.filter(v => v.status === 'CONCLUIDA').reduce((s, v) => s + v.valor, 0)
  const totalCusto = motos.filter(m => m.status === 'VENDIDA').reduce((s, m) => s + m.custo, 0)
  const lucro = totalReceita - totalCusto
  const ticketMedio = vendas.filter(v => v.status === 'CONCLUIDA').length > 0
    ? totalReceita / vendas.filter(v => v.status === 'CONCLUIDA').length : 0

  if (loading) return (
    <div><Topbar title="Relatórios" />
      <div className="p-6 flex items-center justify-center h-96"><div className="text-zinc-500">Carregando...</div></div>
    </div>
  )

  return (
    <div>
      <Topbar title="Relatórios & Análises" />
      <div className="p-6 space-y-6">
        {/* KPIs */}
        <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
          {[
            { label: 'Receita Total', value: formatCurrency(totalReceita), color: 'text-green-400' },
            { label: 'Custo Total', value: formatCurrency(totalCusto), color: 'text-red-400' },
            { label: 'Lucro Bruto', value: formatCurrency(lucro), color: 'text-red-500' },
            { label: 'Ticket Médio', value: formatCurrency(ticketMedio), color: 'text-blue-400' },
          ].map(k => (
            <div key={k.label} className="bg-zinc-900 border border-zinc-800 rounded-none p-4">
              <div className="text-xs text-zinc-500 uppercase tracking-wide mb-1">{k.label}</div>
              <div className={`text-xl font-bold ${k.color}`}>{k.value}</div>
            </div>
          ))}
        </div>

        {/* Receita por mês */}
        <div className="bg-zinc-900 border border-zinc-800 rounded-none p-5">
          <h3 className="text-sm font-semibold text-white mb-4">Receita por Mês</h3>
          <ResponsiveContainer width="100%" height={220}>
            <BarChart data={receitaPorMes()}>
              <CartesianGrid strokeDasharray="3 3" stroke="#1f2937" />
              <XAxis dataKey="mes" tick={{ fill: '#6b7280', fontSize: 12 }} />
              <YAxis tick={{ fill: '#6b7280', fontSize: 12 }} tickFormatter={v => `R$${(v/1000).toFixed(0)}k`} />
              <Tooltip formatter={(v: any) => formatCurrency(v)} contentStyle={{ background: '#111827', border: '1px solid #1f2937', borderRadius: 0 }} />
              <Bar dataKey="receita" fill="#b91c1c" radius={[4, 4, 0, 0]} />
            </BarChart>
          </ResponsiveContainer>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-2 gap-4">
          {/* Formas de Pagamento */}
          <div className="bg-zinc-900 border border-zinc-800 rounded-none p-5">
            <h3 className="text-sm font-semibold text-white mb-4">Formas de Pagamento</h3>
            {porPgto().length === 0 ? (
              <div className="text-zinc-500 text-sm text-center py-8">Sem dados</div>
            ) : (
              <ResponsiveContainer width="100%" height={200}>
                <PieChart>
                  <Pie data={porPgto()} dataKey="value" nameKey="name" cx="50%" cy="50%" outerRadius={80} label>
                    {porPgto().map((_, i) => <Cell key={i} fill={COLORS[i % COLORS.length]} />)}
                  </Pie>
                  <Legend />
                  <Tooltip contentStyle={{ background: '#111827', border: '1px solid #1f2937', borderRadius: 0 }} />
                </PieChart>
              </ResponsiveContainer>
            )}
          </div>

          {/* Top Marcas */}
          <div className="bg-zinc-900 border border-zinc-800 rounded-none p-5">
            <h3 className="text-sm font-semibold text-white mb-4">Top Marcas por Receita</h3>
            <div className="space-y-3">
              {topMarcas().length === 0 ? (
                <div className="text-zinc-500 text-sm text-center py-8">Sem dados</div>
              ) : topMarcas().map((m, i) => (
                <div key={m.marca}>
                  <div className="flex justify-between text-sm mb-1">
                    <span className="text-zinc-300 flex items-center gap-2">
                      <span className="text-xs text-zinc-500">#{i + 1}</span> {m.marca}
                    </span>
                    <span className="text-red-500 font-semibold">{formatCurrency(m.receita)}</span>
                  </div>
                  <div className="h-1.5 bg-zinc-800 rounded-none">
                    <div
                      className="h-full rounded-none bg-red-700"
                      style={{ width: `${(m.receita / topMarcas()[0].receita) * 100}%` }}
                    />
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
