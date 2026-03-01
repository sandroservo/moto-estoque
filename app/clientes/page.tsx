'use client'
import { useEffect, useState, useCallback } from 'react'
import { clientesService } from '@/services/api'
import { Topbar } from '@/components/Topbar'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Modal } from '@/components/ui/modal'
import { Plus, Search, Pencil, Trash2, Users } from 'lucide-react'

const emptyForm = {
  tipoPessoa: 'FISICA', nome: '', cpf: '', telefone: '', email: '',
  rg: '', orgaoEmissor: '', dataNascimento: '', genero: '', profissao: '', estadoCivil: '', inscricaoEstadual: '',
  endereco: '', cep: '', uf: 'MA', municipio: '', bairro: '', logradouro: '', numero: ''
}

function maskCPF(v: string) {
  return v.replace(/\D/g, '').replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d{1,2})$/, '$1-$2').slice(0, 14)
}

function maskCNPJ(v: string) {
  return v.replace(/\D/g, '').replace(/(\d{2})(\d)/, '$1.$2').replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d)/, '$1/$2').replace(/(\d{4})(\d{1,2})$/, '$1-$2').slice(0, 18)
}

function maskPhone(v: string) {
  return v.replace(/\D/g, '').replace(/(\d{2})(\d)/, '($1) $2').replace(/(\d{5})(\d)/, '$1-$2').slice(0, 15)
}

function maskCEP(v: string) {
  return v.replace(/\D/g, '').replace(/(\d{5})(\d)/, '$1-$2').slice(0, 9)
}

export default function ClientesPage() {
  const [clientes, setClientes] = useState<any[]>([])
  const [loading, setLoading] = useState(true)
  const [search, setSearch] = useState('')
  const [modal, setModal] = useState(false)
  const [form, setForm] = useState<any>(emptyForm)
  const [editing, setEditing] = useState<string | null>(null)
  const [saving, setSaving] = useState(false)
  const [error, setError] = useState('')

  const load = useCallback(() => {
    setLoading(true)
    clientesService.listar({ search }).then(setClientes).finally(() => setLoading(false))
  }, [search])

  useEffect(() => { load() }, [load])

  const openCreate = () => { setForm(emptyForm); setEditing(null); setError(''); setModal(true) }
  const openEdit = (c: any) => { setForm(c); setEditing(c.id); setError(''); setModal(true) }

  const handleSave = async () => {
    setSaving(true)
    setError('')
    try {
      if (editing) await clientesService.atualizar(editing, form)
      else await clientesService.criar(form)
      setModal(false)
      load()
    } catch (e: any) {
      setError(e.response?.data?.error || 'Erro ao salvar')
    } finally {
      setSaving(false)
    }
  }

  const handleDelete = async (id: string) => {
    if (!confirm('Deletar este cliente?')) return
    await clientesService.deletar(id)
    load()
  }

  const set = (k: string, v: any) => setForm((f: any) => ({ ...f, [k]: v }))

  return (
    <div>
      <Topbar title="Clientes" />
      <div className="p-6 space-y-4">
        <div className="flex gap-3 justify-between">
          <div className="relative">
            <Search size={15} className="absolute left-3 top-1/2 -translate-y-1/2 text-zinc-500" />
            <input
              placeholder="Buscar por nome, CPF, telefone..."
              value={search}
              onChange={e => setSearch(e.target.value)}
              className="pl-9 pr-4 py-2.5 bg-zinc-900 border-2 border-zinc-800 text-white text-sm w-72 focus:outline-none focus:border-red-700 placeholder-zinc-600 font-medium hover:border-zinc-700 transition-colors"
            />
          </div>
          <Button onClick={openCreate}><Plus size={16} />Novo Cliente</Button>
        </div>

        <div className="bg-zinc-950 border-2 border-zinc-800 overflow-hidden">
          {loading ? (
            <div className="py-16 text-center text-zinc-500 font-bold uppercase tracking-widest text-xs">Carregando...</div>
          ) : clientes.length === 0 ? (
            <div className="py-16 text-center">
              <Users size={40} className="text-zinc-700 mx-auto mb-3" />
              <div className="text-zinc-500 font-bold uppercase tracking-widest text-xs">Nenhum cliente encontrado</div>
              <Button className="mt-4" onClick={openCreate}><Plus size={16} />Cadastrar Cliente</Button>
            </div>
          ) : (
            <table className="w-full text-sm">
              <thead>
                <tr className="border-b border-zinc-800 text-[10px] text-zinc-500 uppercase tracking-widest font-bold">
                  <th className="text-left px-4 py-3">Nome</th>
                  <th className="text-left px-4 py-3">CPF</th>
                  <th className="text-left px-4 py-3">Telefone</th>
                  <th className="text-left px-4 py-3">Email</th>
                  <th className="text-left px-4 py-3">Compras</th>
                  <th className="text-right px-4 py-3">Ações</th>
                </tr>
              </thead>
              <tbody>
                {clientes.map(c => (
                  <tr key={c.id} className="border-b border-zinc-800/50 hover:bg-zinc-900 transition-colors">
                    <td className="px-4 py-3 font-bold text-white">{c.nome}</td>
                    <td className="px-4 py-3 text-zinc-400 font-mono text-xs">{c.cpf}</td>
                    <td className="px-4 py-3 text-zinc-400">{c.telefone}</td>
                    <td className="px-4 py-3 text-zinc-400">{c.email || '-'}</td>
                    <td className="px-4 py-3">
                      <span className="px-2 py-0.5 bg-red-500/10 text-red-500 text-[10px] font-bold uppercase tracking-widest border border-red-500/20">
                        {c._count?.vendas || 0} compras
                      </span>
                    </td>
                    <td className="px-4 py-3 text-right">
                      <div className="flex gap-1 justify-end">
                        <Button variant="ghost" size="icon" onClick={() => openEdit(c)}><Pencil size={14} /></Button>
                        <Button variant="ghost" size="icon" onClick={() => handleDelete(c.id)} className="text-red-400 hover:text-red-300"><Trash2 size={14} /></Button>
                      </div>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          )}
        </div>
      </div>

      <Modal open={modal} onClose={() => setModal(false)} title={editing ? 'Editar Cliente' : 'Novo Cliente'}>
        <div className="space-y-4">
          {/* Dados Pessoais */}
          <div className="border-b border-zinc-800 pb-3">
            <h3 className="text-[10px] text-zinc-500 font-bold uppercase tracking-widest mb-3">Dados Pessoais</h3>
            <div className="flex gap-4 mb-4">
              <label className="flex items-center gap-2 text-xs font-bold text-zinc-400 cursor-pointer">
                <input type="radio" name="tipoPessoa" checked={form.tipoPessoa === 'FISICA'} onChange={() => set('tipoPessoa', 'FISICA')} className="accent-red-500" />
                PESSOA FÍSICA
              </label>
              <label className="flex items-center gap-2 text-xs font-bold text-zinc-400 cursor-pointer">
                <input type="radio" name="tipoPessoa" checked={form.tipoPessoa === 'JURIDICA'} onChange={() => set('tipoPessoa', 'JURIDICA')} className="accent-red-500" />
                PESSOA JURÍDICA
              </label>
            </div>

            <div className="grid grid-cols-2 gap-3">
              <Input label={form.tipoPessoa === 'FISICA' ? "Nome Completo *" : "Razão Social *"} value={form.nome} onChange={e => set('nome', e.target.value)} placeholder={form.tipoPessoa === 'FISICA' ? "João Silva" : "Empresa LTDA"} className="col-span-2" />
              <Input label={form.tipoPessoa === 'FISICA' ? "CPF *" : "CNPJ *"} value={form.cpf} onChange={e => set('cpf', form.tipoPessoa === 'FISICA' ? maskCPF(e.target.value) : maskCNPJ(e.target.value))} placeholder={form.tipoPessoa === 'FISICA' ? "000.000.000-00" : "00.000.000/0000-00"} />
              <Input label="Telefone *" value={form.telefone} onChange={e => set('telefone', maskPhone(e.target.value))} placeholder="(00) 00000-0000" />

              {form.tipoPessoa === 'FISICA' && (
                <>
                  <Input label="RG" value={form.rg || ''} onChange={e => set('rg', e.target.value)} placeholder="0000000" />
                  <Input label="Órgão Emissor" value={form.orgaoEmissor || ''} onChange={e => set('orgaoEmissor', e.target.value)} placeholder="SSP/MA" />
                  <Input label="Data Nascimento" type="date" value={form.dataNascimento ? form.dataNascimento.split('T')[0] : ''} onChange={e => set('dataNascimento', e.target.value ? new Date(e.target.value).toISOString() : null)} />
                  <Input label="Profissão" value={form.profissao || ''} onChange={e => set('profissao', e.target.value)} placeholder="Autônomo" />
                  <Input label="Estado Civil" value={form.estadoCivil || ''} onChange={e => set('estadoCivil', e.target.value)} placeholder="Solteiro(a)" />
                  <Input label="Gênero" value={form.genero || ''} onChange={e => set('genero', e.target.value)} placeholder="M/F" />
                </>
              )}

              {form.tipoPessoa === 'JURIDICA' && (
                <Input label="Inscrição Estadual" value={form.inscricaoEstadual || ''} onChange={e => set('inscricaoEstadual', e.target.value)} placeholder="ISENTO ou 000000" className="col-span-2" />
              )}

              <Input label="Telefone *" value={form.telefone} onChange={e => set('telefone', maskPhone(e.target.value))} placeholder="(00) 00000-0000" />
              <Input label="Email" type="email" value={form.email || ''} onChange={e => set('email', e.target.value)} placeholder="joao@email.com" className="col-span-2" />
            </div>
          </div>

          {/* Endereço */}
          <div>
            <h3 className="text-[10px] text-zinc-500 font-bold uppercase tracking-widest mb-3">Endereço</h3>
            <div className="grid grid-cols-3 gap-3">
              <Input label="CEP" value={form.cep || ''} onChange={e => set('cep', maskCEP(e.target.value))} placeholder="65000-000" />
              <Input label="UF" value={form.uf || ''} onChange={e => set('uf', e.target.value)} placeholder="MA" />
              <Input label="Município" value={form.municipio || ''} onChange={e => set('municipio', e.target.value)} placeholder="São Luís" />
              <Input label="Logradouro" value={form.logradouro || ''} onChange={e => set('logradouro', e.target.value)} placeholder="Rua Principal" className="col-span-2" />
              <Input label="Número" value={form.numero || ''} onChange={e => set('numero', e.target.value)} placeholder="100" />
              <Input label="Bairro" value={form.bairro || ''} onChange={e => set('bairro', e.target.value)} placeholder="Centro" className="col-span-3" />
            </div>
          </div>

          {error && <div className="text-red-400 text-sm bg-red-500/10 px-3 py-2 border border-red-500/20">{error}</div>}
          <div className="flex justify-end gap-3 pt-2 border-t border-zinc-800">
            <Button variant="outline" onClick={() => setModal(false)}>Cancelar</Button>
            <Button onClick={handleSave} disabled={saving}>{saving ? 'Salvando...' : 'Salvar'}</Button>
          </div>
        </div>
      </Modal>
    </div>
  )
}
