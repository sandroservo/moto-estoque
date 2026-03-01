'use client'
import { useEffect, useState, useCallback } from 'react'
import { motosService } from '@/services/api'
import { formatCurrency } from '@/lib/utils'
import { Topbar } from '@/components/Topbar'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Select } from '@/components/ui/select'
import { Badge } from '@/components/ui/badge'
import { Modal } from '@/components/ui/modal'
import { Plus, Search, Pencil, Trash2, Bike } from 'lucide-react'

const emptyForm = {
  marca: '', modelo: '', ano: new Date().getFullYear(), cor: '', chassi: '',
  preco: '', custo: '', km: 0, status: 'DISPONIVEL', descricao: '', estoque: 1,
  placa: '', renavam: '', cilindradas: '', combustivel: 'GASOLINA', categoria: 'SPORT',
  alienada: false, dataAquisicao: new Date().toISOString().split('T')[0], observacoes: ''
}

const statusOpts = [
  { value: 'DISPONIVEL', label: 'Disponível' },
  { value: 'RESERVADA', label: 'Reservada' },
  { value: 'VENDIDA', label: 'Vendida' },
]

const combustivelOpts = [
  { value: 'GASOLINA', label: 'Gasolina' },
  { value: 'FLEX', label: 'Flex' },
  { value: 'ELETRICA', label: 'Elétrica' },
]

const categoriaOpts = [
  { value: 'SPORT', label: 'Sport' },
  { value: 'CUSTOM', label: 'Custom' },
  { value: 'TOURING', label: 'Touring' },
  { value: 'TRAIL', label: 'Trail/Adventure' },
  { value: 'NAKED', label: 'Naked' },
  { value: 'SCOOTER', label: 'Scooter' },
  { value: 'OFF-ROAD', label: 'Off-Road' },
]

export default function MotosPage() {
  const [motos, setMotos] = useState<any[]>([])
  const [loading, setLoading] = useState(true)
  const [search, setSearch] = useState('')
  const [statusFilter, setStatusFilter] = useState('')
  const [modal, setModal] = useState(false)
  const [form, setForm] = useState<any>(emptyForm)
  const [editing, setEditing] = useState<string | null>(null)
  const [saving, setSaving] = useState(false)
  const [error, setError] = useState('')

  const load = useCallback(() => {
    setLoading(true)
    motosService.listar({ search, status: statusFilter })
      .then(setMotos)
      .finally(() => setLoading(false))
  }, [search, statusFilter])

  useEffect(() => { load() }, [load])

  const openCreate = () => { setForm(emptyForm); setEditing(null); setError(''); setModal(true) }
  const openEdit = (m: any) => {
    setForm({ ...m, preco: m.preco.toString(), custo: m.custo.toString() })
    setEditing(m.id)
    setError('')
    setModal(true)
  }

  const handleSave = async () => {
    setSaving(true)
    setError('')
    try {
      const payload = { ...form, preco: Number(form.preco), custo: Number(form.custo), ano: Number(form.ano), km: Number(form.km) }
      if (editing) await motosService.atualizar(editing, payload)
      else await motosService.criar(payload)
      setModal(false)
      load()
    } catch (e: any) {
      setError(e.response?.data?.error || 'Erro ao salvar')
    } finally {
      setSaving(false)
    }
  }

  const handleDelete = async (id: string) => {
    if (!confirm('Deletar esta moto?')) return
    await motosService.deletar(id)
    load()
  }

  const set = (k: string, v: any) => setForm((f: any) => ({ ...f, [k]: v }))

  return (
    <div>
      <Topbar title="Estoque de Motos" />
      <div className="p-6 space-y-4">
        {/* Filters */}
        <div className="flex gap-3 flex-wrap items-end justify-between">
          <div className="flex gap-3 flex-wrap">
            <div className="relative">
              <Search size={15} className="absolute left-3 top-1/2 -translate-y-1/2 text-zinc-500" />
              <input
                placeholder="Buscar por marca, modelo, chassi..."
                value={search}
                onChange={e => setSearch(e.target.value)}
                className="pl-9 pr-4 py-2 rounded-none bg-zinc-800 border border-zinc-700 text-white text-sm w-72 focus:outline-none focus:ring-2 focus:ring-red-700 placeholder-zinc-500"
              />
            </div>
            <select
              value={statusFilter}
              onChange={e => setStatusFilter(e.target.value)}
              className="px-3 py-2 rounded-none bg-zinc-800 border border-zinc-700 text-white text-sm focus:outline-none focus:ring-2 focus:ring-red-700"
            >
              <option value="">Todos os status</option>
              {statusOpts.map(o => <option key={o.value} value={o.value}>{o.label}</option>)}
            </select>
          </div>
          <Button onClick={openCreate}><Plus size={16} />Nova Moto</Button>
        </div>

        {/* Table */}
        <div className="bg-zinc-900 border border-zinc-800 rounded-none overflow-hidden">
          {loading ? (
            <div className="py-16 text-center text-zinc-500">Carregando...</div>
          ) : motos.length === 0 ? (
            <div className="py-16 text-center">
              <Bike size={40} className="text-zinc-700 mx-auto mb-3" />
              <div className="text-zinc-500">Nenhuma moto encontrada</div>
              <Button className="mt-4" onClick={openCreate}><Plus size={16} />Cadastrar Moto</Button>
            </div>
          ) : (
            <table className="w-full text-sm">
              <thead>
                <tr className="border-b border-zinc-800 text-xs text-zinc-500 uppercase tracking-wide">
                  <th className="text-left px-4 py-3">Moto</th>
                  <th className="text-left px-4 py-3">Chassi</th>
                  <th className="text-left px-4 py-3">Ano/KM</th>
                  <th className="text-left px-4 py-3">Custo</th>
                  <th className="text-left px-4 py-3">Preço</th>
                  <th className="text-left px-4 py-3">Status</th>
                  <th className="text-right px-4 py-3">Ações</th>
                </tr>
              </thead>
              <tbody>
                {motos.map(m => (
                  <tr key={m.id} className="border-b border-zinc-800/50 hover:bg-zinc-800/30 transition-colors">
                    <td className="px-4 py-3">
                      <div className="font-medium text-white">{m.marca} {m.modelo}</div>
                      <div className="text-xs text-zinc-500">{m.cor}</div>
                    </td>
                    <td className="px-4 py-3 text-zinc-400 font-mono text-xs">{m.chassi}</td>
                    <td className="px-4 py-3 text-zinc-400">{m.ano} · {m.km?.toLocaleString()} km</td>
                    <td className="px-4 py-3 text-zinc-400">{formatCurrency(m.custo)}</td>
                    <td className="px-4 py-3 text-red-500 font-semibold">{formatCurrency(m.preco)}</td>
                    <td className="px-4 py-3"><Badge label={m.status} variant={m.status} /></td>
                    <td className="px-4 py-3 text-right">
                      <div className="flex gap-1 justify-end">
                        <Button variant="ghost" size="icon" onClick={() => openEdit(m)}><Pencil size={14} /></Button>
                        <Button variant="ghost" size="icon" onClick={() => handleDelete(m.id)} className="text-red-400 hover:text-red-300"><Trash2 size={14} /></Button>
                      </div>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          )}
        </div>
      </div>

      {/* Modal Form */}
      <Modal open={modal} onClose={() => setModal(false)} title={editing ? 'Editar Moto' : 'Nova Moto'} size="lg">
        <div className="space-y-4">
          {/* Identificação */}
          <div className="border-b border-zinc-800 pb-4">
            <h3 className="text-[10px] text-zinc-500 font-bold uppercase tracking-widest mb-3">Identificação</h3>
            <div className="grid grid-cols-2 gap-3">
              <Input label="Marca *" value={form.marca} onChange={e => set('marca', e.target.value)} placeholder="Honda" />
              <Input label="Modelo *" value={form.modelo} onChange={e => set('modelo', e.target.value)} placeholder="CG 160" />
              <Input label="Ano *" type="number" value={form.ano} onChange={e => set('ano', e.target.value)} />
              <Input label="Cor *" value={form.cor} onChange={e => set('cor', e.target.value)} placeholder="Preta" />
              <Select label="Categoria" value={form.categoria} onChange={e => set('categoria', e.target.value)} options={categoriaOpts} />
              <Input label="Cilindrada (cc)" type="number" value={form.cilindradas || ''} onChange={e => set('cilindradas', e.target.value ? Number(e.target.value) : '')} placeholder="160" />
            </div>
          </div>

          {/* Documentação */}
          <div className="border-b border-zinc-800 pb-4">
            <h3 className="text-[10px] text-zinc-500 font-bold uppercase tracking-widest mb-3">Documentação</h3>
            <div className="grid grid-cols-2 gap-3">
              <Input label="Chassi *" value={form.chassi} onChange={e => set('chassi', e.target.value)} placeholder="9C2JC4110PR000001" className="col-span-2" />
              <Input label="Placa" value={form.placa || ''} onChange={e => set('placa', e.target.value.toUpperCase())} placeholder="ABC-1234" />
              <Input label="RENAVAM" value={form.renavam || ''} onChange={e => set('renavam', e.target.value)} placeholder="00000000000" />
              <Input label="Data de Aquisição" type="date" value={form.dataAquisicao ? form.dataAquisicao.split('T')[0] : ''} onChange={e => set('dataAquisicao', e.target.value ? new Date(e.target.value).toISOString() : null)} />

              <div className="flex items-end pb-2">
                <label className="flex items-center gap-2 text-xs font-bold text-zinc-400 cursor-pointer">
                  <input type="checkbox" checked={form.alienada || false} onChange={e => set('alienada', e.target.checked)} className="accent-red-500 w-4 h-4" />
                  VEÍCULO ALIENADO?
                </label>
              </div>
            </div>
          </div>

          {/* Especificações */}
          <div className="border-b border-zinc-800 pb-4">
            <h3 className="text-[10px] text-zinc-500 font-bold uppercase tracking-widest mb-3">Especificações</h3>
            <div className="grid grid-cols-3 gap-3">
              <Input label="KM" type="number" value={form.km} onChange={e => set('km', e.target.value)} />
              <Select label="Combustível" value={form.combustivel} onChange={e => set('combustivel', e.target.value)} options={combustivelOpts} />
              <Select label="Status" value={form.status} onChange={e => set('status', e.target.value)} options={statusOpts} />
            </div>
          </div>

          {/* Financeiro */}
          <div className="border-b border-zinc-800 pb-4">
            <h3 className="text-[10px] text-zinc-500 font-bold uppercase tracking-widest mb-3">Valores</h3>
            <div className="grid grid-cols-2 gap-3">
              <Input label="Custo (R$) *" type="number" value={form.custo} onChange={e => set('custo', e.target.value)} placeholder="8000" />
              <Input label="Preço de Venda (R$) *" type="number" value={form.preco} onChange={e => set('preco', e.target.value)} placeholder="10000" />
            </div>
          </div>

          {/* Observações */}
          <div>
            <h3 className="text-[10px] text-zinc-500 font-bold uppercase tracking-widest mb-3">Observações Adicionais</h3>
            <div className="space-y-3">
              <Input label="Descrição Pública (Exibida em Vendas)" value={form.descricao || ''} onChange={e => set('descricao', e.target.value)} placeholder="Moto revisada, único dono..." />
              <div>
                <label className="text-[10px] font-bold text-zinc-500 uppercase tracking-widest block mb-1">Anotações Internas (Avarias, Controles)</label>
                <textarea
                  value={form.observacoes || ''}
                  onChange={e => set('observacoes', e.target.value)}
                  rows={2}
                  className="w-full rounded-none bg-zinc-800 border border-zinc-700 px-3 py-2 text-white text-sm focus:outline-none focus:ring-2 focus:ring-red-700"
                  placeholder="Ex: Risco no tanque lado direito, IPVA atrasado..."
                />
              </div>
            </div>
          </div>
          {error && <div className="col-span-2 text-red-400 text-sm bg-red-500/10 rounded-none px-3 py-2">{error}</div>}
          <div className="col-span-2 flex justify-end gap-3 pt-2">
            <Button variant="outline" onClick={() => setModal(false)}>Cancelar</Button>
            <Button onClick={handleSave} disabled={saving}>{saving ? 'Salvando...' : 'Salvar'}</Button>
          </div>
        </div>
      </Modal>
    </div>
  )
}
