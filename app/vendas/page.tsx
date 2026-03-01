'use client'
import { useEffect, useState, useCallback } from 'react'
import { vendasService, motosService, clientesService } from '@/services/api'
import { formatCurrency, formatDate } from '@/lib/utils'
import { Topbar } from '@/components/Topbar'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Select } from '@/components/ui/select'
import { Badge } from '@/components/ui/badge'
import { Modal } from '@/components/ui/modal'
import { NFeBadge } from '@/components/NFeBadge'
import { Plus, ShoppingCart, FileText, Loader2 } from 'lucide-react'
import { Toast, ToastType } from '@/components/ui/toast'

const emptyForm = {
  motoId: '', clienteId: '', valor: '', desconto: '0',
  formaPgto: 'DINHEIRO', parcelas: 1, status: 'CONCLUIDA', observacoes: ''
}

const pgtoOpts = [
  { value: 'DINHEIRO', label: 'Dinheiro' },
  { value: 'PIX', label: 'Pix' },
  { value: 'CARTAO', label: 'Cartão' },
  { value: 'FINANCIAMENTO', label: 'Financiamento' },
]

const statusOpts = [
  { value: 'CONCLUIDA', label: 'Concluída' },
  { value: 'PENDENTE', label: 'Pendente' },
  { value: 'CANCELADA', label: 'Cancelada' },
]

export default function VendasPage() {
  const [vendas, setVendas] = useState<any[]>([])
  const [motos, setMotos] = useState<any[]>([])
  const [clientes, setClientes] = useState<any[]>([])
  const [loading, setLoading] = useState(true)
  const [modal, setModal] = useState(false)
  const [form, setForm] = useState<any>(emptyForm)
  const [saving, setSaving] = useState(false)
  const [error, setError] = useState('')
  const [emitindo, setEmitindo] = useState<string | null>(null)
  const [toast, setToast] = useState<{ message: string; type: ToastType } | null>(null)

  const load = useCallback(() => {
    setLoading(true)
    Promise.all([
      vendasService.listar(),
      motosService.listar({ status: 'DISPONIVEL' }),
      clientesService.listar(),
    ]).then(([v, m, c]) => {
      setVendas(v); setMotos(m); setClientes(c)
    }).finally(() => setLoading(false))
  }, [])

  useEffect(() => { load() }, [load])

  const openCreate = () => { setForm(emptyForm); setError(''); setModal(true) }

  const selectedMoto = motos.find(m => m.id === form.motoId)
  useEffect(() => {
    if (selectedMoto) set('valor', selectedMoto.preco.toString())
  }, [form.motoId])

  const handleSave = async () => {
    setSaving(true)
    setError('')
    try {
      const payload = {
        ...form,
        valor: Number(form.valor),
        desconto: Number(form.desconto),
        parcelas: Number(form.parcelas),
      }
      await vendasService.criar(payload)
      setModal(false)
      load()
    } catch (e: any) {
      setError(e.response?.data?.error || 'Erro ao registrar venda')
    } finally {
      setSaving(false)
    }
  }

  const set = (k: string, v: any) => setForm((f: any) => ({ ...f, [k]: v }))

  const emitirNfe = async (vendaId: string) => {
    setEmitindo(vendaId)
    try {
      const res = await fetch(`/api/fiscal/nfe/${vendaId}/enviar`, { method: 'POST' })
      const json = await res.json()
      if (!res.ok) setToast({ message: json.error || 'Erro ao emitir', type: 'error' })
      else setToast({ message: json.message || 'NFe enfileirada!', type: 'success' })
    } catch (e: any) {
      setToast({ message: 'Erro: ' + e.message, type: 'error' })
    } finally {
      setEmitindo(null)
    }
  }

  const valorFinal = Number(form.valor) - Number(form.desconto)

  return (
    <div>
      <Topbar title="Vendas" />
      <div className="p-6 space-y-4">
        <div className="flex justify-end">
          <Button onClick={openCreate}><Plus size={16} />Nova Venda</Button>
        </div>

        <div className="bg-zinc-900 border border-zinc-800 rounded-none overflow-hidden">
          {loading ? (
            <div className="py-16 text-center text-zinc-500">Carregando...</div>
          ) : vendas.length === 0 ? (
            <div className="py-16 text-center">
              <ShoppingCart size={40} className="text-zinc-700 mx-auto mb-3" />
              <div className="text-zinc-500">Nenhuma venda registrada</div>
              <Button className="mt-4" onClick={openCreate}><Plus size={16} />Registrar Venda</Button>
            </div>
          ) : (
            <table className="w-full text-sm">
              <thead>
                <tr className="border-b border-zinc-800 text-xs text-zinc-500 uppercase tracking-wide">
                  <th className="text-left px-4 py-3">Data</th>
                  <th className="text-left px-4 py-3">Moto</th>
                  <th className="text-left px-4 py-3">Cliente</th>
                  <th className="text-left px-4 py-3">Pgto</th>
                  <th className="text-left px-4 py-3">Valor</th>
                  <th className="text-left px-4 py-3">Status</th>
                  <th className="text-left px-4 py-3">NFe</th>
                </tr>
              </thead>
              <tbody>
                {vendas.map(v => (
                  <tr key={v.id} className="border-b border-zinc-800/50 hover:bg-zinc-800/30 transition-colors">
                    <td className="px-4 py-3 text-zinc-400">{formatDate(v.createdAt)}</td>
                    <td className="px-4 py-3">
                      <div className="font-medium text-white">{v.moto?.marca} {v.moto?.modelo}</div>
                      <div className="text-xs text-zinc-500">{v.moto?.ano} · {v.moto?.cor}</div>
                    </td>
                    <td className="px-4 py-3">
                      <div className="text-white">{v.cliente?.nome}</div>
                      <div className="text-xs text-zinc-500">{v.cliente?.cpf}</div>
                    </td>
                    <td className="px-4 py-3">
                      <div className="text-zinc-400">{v.formaPgto}</div>
                      {v.parcelas > 1 && <div className="text-xs text-zinc-500">{v.parcelas}x</div>}
                    </td>
                    <td className="px-4 py-3">
                      <div className="text-red-500 font-semibold">{formatCurrency(v.valor)}</div>
                      {v.desconto > 0 && <div className="text-xs text-zinc-500">-{formatCurrency(v.desconto)}</div>}
                    </td>
                    <td className="px-4 py-3"><Badge label={v.status} variant={v.status} /></td>
                    <td className="px-4 py-3">
                      {v.nfe ? (
                        <NFeBadge status={v.nfe?.status} />
                      ) : v.status === 'CONCLUIDA' ? (
                        <Button
                          variant="outline"
                          size="sm"
                          onClick={() => emitirNfe(v.id)}
                          disabled={emitindo === v.id}
                        >
                          {emitindo === v.id ? <Loader2 size={12} className="animate-spin" /> : <FileText size={12} />}
                          Emitir NFe
                        </Button>
                      ) : (
                        <span className="text-xs text-zinc-600">-</span>
                      )}
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          )}
        </div>
      </div>

      <Modal open={modal} onClose={() => setModal(false)} title="Registrar Venda" size="lg">
        <div className="grid grid-cols-2 gap-4">
          <div className="col-span-2">
            <label className="text-sm font-medium text-zinc-300">Moto *</label>
            <select
              value={form.motoId}
              onChange={e => set('motoId', e.target.value)}
              className="mt-1.5 w-full rounded-none bg-zinc-800 border border-zinc-700 px-3 py-2 text-white text-sm focus:outline-none focus:ring-2 focus:ring-red-700"
            >
              <option value="">Selecione a moto...</option>
              {motos.map(m => (
                <option key={m.id} value={m.id}>{m.marca} {m.modelo} {m.ano} - {m.cor} | {formatCurrency(m.preco)}</option>
              ))}
            </select>
          </div>
          <div className="col-span-2">
            <label className="text-sm font-medium text-zinc-300">Cliente *</label>
            <select
              value={form.clienteId}
              onChange={e => set('clienteId', e.target.value)}
              className="mt-1.5 w-full rounded-none bg-zinc-800 border border-zinc-700 px-3 py-2 text-white text-sm focus:outline-none focus:ring-2 focus:ring-red-700"
            >
              <option value="">Selecione o cliente...</option>
              {clientes.map(c => (
                <option key={c.id} value={c.id}>{c.nome} - CPF: {c.cpf}</option>
              ))}
            </select>
          </div>
          <Input label="Valor (R$) *" type="number" value={form.valor} onChange={e => set('valor', e.target.value)} />
          <Input label="Desconto (R$)" type="number" value={form.desconto} onChange={e => set('desconto', e.target.value)} />
          <Select label="Forma de Pgto *" value={form.formaPgto} onChange={e => set('formaPgto', e.target.value)} options={pgtoOpts} />
          <Input label="Parcelas" type="number" value={form.parcelas} onChange={e => set('parcelas', e.target.value)} min={1} />
          <Select label="Status" value={form.status} onChange={e => set('status', e.target.value)} options={statusOpts} />
          <div className="flex items-end">
            <div className="bg-zinc-800 rounded-none px-4 py-2.5 w-full">
              <div className="text-xs text-zinc-500">Valor Final</div>
              <div className="text-lg font-bold text-red-500">{formatCurrency(valorFinal)}</div>
            </div>
          </div>
          <div className="col-span-2">
            <label className="text-sm font-medium text-zinc-300">Observações</label>
            <textarea
              value={form.observacoes}
              onChange={e => set('observacoes', e.target.value)}
              rows={2}
              className="mt-1.5 w-full rounded-none bg-zinc-800 border border-zinc-700 px-3 py-2 text-white text-sm focus:outline-none focus:ring-2 focus:ring-red-700"
            />
          </div>
          {error && <div className="col-span-2 text-red-400 text-sm bg-red-500/10 rounded-none px-3 py-2">{error}</div>}
          <div className="col-span-2 flex justify-end gap-3 pt-2">
            <Button variant="outline" onClick={() => setModal(false)}>Cancelar</Button>
            <Button onClick={handleSave} disabled={saving}>{saving ? 'Salvando...' : 'Registrar Venda'}</Button>
          </div>
        </div>
      </Modal>
      {toast && <Toast message={toast.message} type={toast.type} onClose={() => setToast(null)} />}
    </div>
  )
}
