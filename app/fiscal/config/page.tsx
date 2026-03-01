'use client'
import { useEffect, useState, useRef } from 'react'
import { Topbar } from '@/components/Topbar'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { ArrowLeft, Save, CheckCircle, Upload, ShieldCheck, ShieldAlert, Loader2, AlertTriangle, Wifi, WifiOff } from 'lucide-react'
import Link from 'next/link'

const emptyConfig = {
    cnpj: '', razaoSocial: '', nomeFantasia: '', inscEstadual: '',
    uf: 'MA', municipio: '', cep: '', bairro: '', logradouro: '', numero: '',
    crt: 1, ambiente: 'HOMOLOGACAO', serieNfe: 1,
    ncmPadrao: '8711.20.10', csosnPadrao: '102', cfopPadrao: '5102',
}

export default function FiscalConfigPage() {
    const [form, setForm] = useState<any>(emptyConfig)
    const [loading, setLoading] = useState(true)
    const [saving, setSaving] = useState(false)
    const [saved, setSaved] = useState(false)
    const [error, setError] = useState('')
    const [cert, setCert] = useState<any>(null)
    const [certSenha, setCertSenha] = useState('')
    const [certUploading, setCertUploading] = useState(false)
    const [certMsg, setCertMsg] = useState('')
    const [numeracao, setNumeracao] = useState<any>(null)
    const fileRef = useRef<HTMLInputElement>(null)
    const [contingencia, setContingencia] = useState<any>(null)
    const [motivoContingencia, setMotivoContingencia] = useState('')
    const [toggleContingencia, setToggleContingencia] = useState(false)

    useEffect(() => {
        fetch('/api/fiscal/config')
            .then(r => r.json())
            .then(res => {
                if (res.data) setForm(res.data)
            })
            .finally(() => setLoading(false))

        fetch('/api/fiscal/certificado')
            .then(r => r.json())
            .then(data => setCert(data))

        fetch('/api/fiscal/numeracao')
            .then(r => r.json())
            .then(data => setNumeracao(data))
            .catch(() => setNumeracao(null))

        fetch('/api/fiscal/contingencia/status')
            .then(r => r.json())
            .then(data => setContingencia(data))
            .catch(() => setContingencia(null))
    }, [])

    const set = (k: string, v: any) => setForm((f: any) => ({ ...f, [k]: v }))

    const handleCertUpload = async (file: File) => {
        if (!certSenha) {
            setCertMsg('Informe a senha do certificado antes de enviar')
            return
        }
        setCertUploading(true)
        setCertMsg('')
        try {
            const fd = new FormData()
            fd.append('certificado', file)
            fd.append('senha', certSenha)
            const res = await fetch('/api/fiscal/certificado', { method: 'POST', body: fd })
            const json = await res.json()
            if (!res.ok) throw new Error(json.error)
            setCertMsg(json.message)
            setCert({ installed: true, filename: json.filename, size: json.size, updatedAt: new Date().toISOString() })
        } catch (e: any) {
            setCertMsg('Erro: ' + e.message)
        } finally {
            setCertUploading(false)
        }
    }

    const handleSave = async () => {
        setSaving(true)
        setError('')
        setSaved(false)
        try {
            const res = await fetch('/api/fiscal/config', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(form),
            })
            const json = await res.json()
            if (!res.ok) throw new Error(json.error)
            setForm(json.data)
            setSaved(true)
            setTimeout(() => setSaved(false), 3000)
        } catch (e: any) {
            setError(e.message)
        } finally {
            setSaving(false)
        }
    }

    const handleToggleContingencia = async () => {
        if (!contingencia) return

        setToggleContingencia(true)
        try {
            if (contingencia.modoContingencia) {
                // Desativar
                const res = await fetch('/api/fiscal/contingencia/desativar', { method: 'POST' })
                if (!res.ok) throw new Error('Erro ao desativar contingência')
                setContingencia({ ...contingencia, modoContingencia: false, motivoContingencia: null })
            } else {
                // Ativar
                if (!motivoContingencia || motivoContingencia.trim().length < 15) {
                    alert('Motivo deve ter no mínimo 15 caracteres')
                    return
                }
                const res = await fetch('/api/fiscal/contingencia/ativar', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ motivo: motivoContingencia })
                })
                if (!res.ok) throw new Error('Erro ao ativar contingência')
                setContingencia({ ...contingencia, modoContingencia: true, motivoContingencia })
                setMotivoContingencia('')
            }
        } catch (e: any) {
            alert(e.message)
        } finally {
            setToggleContingencia(false)
        }
    }

    if (loading) return (
        <div>
            <Topbar title="Configuração Fiscal" />
            <div className="p-6 text-zinc-500 font-bold uppercase tracking-widest text-xs text-center py-16">Carregando...</div>
        </div>
    )

    return (
        <div>
            <Topbar title="Configuração Fiscal" />
            <div className="p-6 space-y-6 max-w-4xl">
                {/* Back */}
                <Link href="/fiscal">
                    <Button variant="ghost"><ArrowLeft size={14} />Voltar para NF-e</Button>
                </Link>

                {/* Ambiente */}
                <div className="bg-zinc-950 border-2 border-zinc-800 p-5">
                    <div className="text-[10px] text-zinc-500 font-bold uppercase tracking-widest mb-4">Ambiente</div>
                    <div className="flex gap-3">
                        {['HOMOLOGACAO', 'PRODUCAO'].map(amb => (
                            <button
                                key={amb}
                                onClick={() => set('ambiente', amb)}
                                className={`px-4 py-2.5 text-xs font-bold uppercase tracking-widest transition-colors border-2 ${form.ambiente === amb
                                    ? amb === 'PRODUCAO'
                                        ? 'bg-red-700 border-red-700 text-white'
                                        : 'bg-zinc-800 border-zinc-600 text-white'
                                    : 'border-zinc-800 text-zinc-500 hover:border-zinc-700'
                                    }`}
                            >
                                {amb}
                            </button>
                        ))}
                    </div>
                    {form.ambiente === 'PRODUCAO' && (
                        <div className="mt-3 text-[10px] text-red-400 font-bold uppercase tracking-widest">
                            ⚠ Modo produção — NF-e serão emitidas com valor fiscal real
                        </div>
                    )}
                </div>

                {/* Certificado Digital A1 */}
                <div className="bg-zinc-950 border-2 border-zinc-800 p-5">
                    <div className="flex items-center gap-3 mb-4">
                        {cert?.installed ? (
                            <ShieldCheck size={18} className="text-emerald-500" />
                        ) : (
                            <ShieldAlert size={18} className="text-red-500" />
                        )}
                        <div className="text-[10px] text-zinc-500 font-bold uppercase tracking-widest">Certificado Digital A1</div>
                    </div>

                    {cert?.installed && cert?.cnpj && (
                        <div className="mb-4 bg-zinc-900 border border-zinc-800 p-4">
                            <div className="grid grid-cols-3 gap-4">
                                <div>
                                    <div className="text-[10px] text-zinc-600 font-bold uppercase tracking-widest mb-1">
                                        CNPJ do Certificado
                                    </div>
                                    <div className="text-sm text-white font-mono">{cert.cnpj}</div>
                                </div>
                                <div>
                                    <div className="text-[10px] text-zinc-600 font-bold uppercase tracking-widest mb-1">
                                        Razão Social
                                    </div>
                                    <div className="text-sm text-white">{cert.razaoSocial}</div>
                                </div>
                                <div>
                                    <div className="text-[10px] text-zinc-600 font-bold uppercase tracking-widest mb-1">
                                        Validade
                                    </div>
                                    <div className={`text-sm font-bold ${
                                        cert.diasRestantes < 30 ? 'text-red-500' : 'text-emerald-500'
                                    }`}>
                                        {cert.validade}
                                    </div>
                                    <div className="text-[10px] text-zinc-500 mt-0.5">
                                        {cert.diasRestantes > 0
                                            ? `${cert.diasRestantes} dias restantes`
                                            : 'VENCIDO'
                                        }
                                    </div>
                                </div>
                            </div>

                            {cert.diasRestantes < 30 && cert.diasRestantes > 0 && (
                                <div className="mt-3 bg-yellow-500/10 border border-yellow-500/20 px-3 py-2">
                                    <div className="text-[10px] text-yellow-500 font-bold uppercase tracking-widest">
                                        ⚠️ Certificado vence em {cert.diasRestantes} dias! Providencie a renovação.
                                    </div>
                                </div>
                            )}

                            {cert.diasRestantes <= 0 && (
                                <div className="mt-3 bg-red-500/10 border border-red-500/20 px-3 py-2">
                                    <div className="text-[10px] text-red-500 font-bold uppercase tracking-widest">
                                        ❌ Certificado VENCIDO! Não é possível emitir NF-e.
                                    </div>
                                </div>
                            )}
                        </div>
                    )}

                    {cert?.installed && !cert?.cnpj && (
                        <div className="mb-4 bg-zinc-900 border border-zinc-800 p-3">
                            <div className="flex items-center justify-between">
                                <div>
                                    <div className="text-sm text-white font-bold">{cert.filename}</div>
                                    <div className="text-[10px] text-zinc-500">
                                        {(cert.size / 1024).toFixed(1)} KB — atualizado em {new Date(cert.updatedAt).toLocaleDateString('pt-BR')}
                                    </div>
                                </div>
                                <div className="text-[10px] text-emerald-500 font-bold uppercase tracking-widest">Instalado</div>
                            </div>
                        </div>
                    )}

                    <div className="grid grid-cols-2 gap-4">
                        <Input
                            label="Senha do Certificado *"
                            type="password"
                            value={certSenha}
                            onChange={e => setCertSenha(e.target.value)}
                            placeholder="Senha do arquivo .pfx"
                        />
                        <div className="flex flex-col gap-1.5">
                            <span className="text-[10px] font-bold text-zinc-500 uppercase tracking-widest">Arquivo .PFX / .P12</span>
                            <input
                                ref={fileRef}
                                type="file"
                                accept=".pfx,.p12"
                                className="hidden"
                                onChange={e => {
                                    const f = e.target.files?.[0]
                                    if (f) handleCertUpload(f)
                                    e.target.value = ''
                                }}
                            />
                            <button
                                type="button"
                                disabled={certUploading}
                                onClick={() => fileRef.current?.click()}
                                className={`flex items-center justify-center gap-2 border-2 border-dashed px-3 py-2.5 text-xs font-bold uppercase tracking-widest cursor-pointer transition-colors ${certUploading
                                        ? 'border-zinc-700 text-zinc-600 cursor-wait'
                                        : 'border-zinc-700 text-zinc-400 hover:border-red-700 hover:text-red-500'
                                    }`}
                            >
                                {certUploading ? (
                                    <><Loader2 size={14} className="animate-spin" /> Enviando...</>
                                ) : (
                                    <><Upload size={14} /> {cert?.installed ? 'Substituir Certificado' : 'Importar Certificado'}</>
                                )}
                            </button>
                        </div>
                    </div>

                    {certMsg && (
                        <div className={`mt-3 text-xs font-bold uppercase tracking-widest ${certMsg.startsWith('Erro') ? 'text-red-400' : 'text-emerald-500'
                            }`}>
                            {certMsg}
                        </div>
                    )}

                    {!cert?.installed && (
                        <div className="mt-3 text-[10px] text-zinc-600">
                            O certificado digital A1 (.pfx) é obrigatório para emissão em modo PRODUÇÃO.
                            Em HOMOLOGAÇÃO, o sistema funciona sem certificado (mock).
                        </div>
                    )}
                </div>

                {/* Empresa */}
                <div className="bg-zinc-950 border-2 border-zinc-800 p-5">
                    <div className="text-[10px] text-zinc-500 font-bold uppercase tracking-widest mb-4">Dados do Emitente</div>
                    <div className="grid grid-cols-2 gap-4">
                        <Input label="CNPJ *" value={form.cnpj} onChange={e => set('cnpj', e.target.value)} placeholder="00.000.000/0001-00" />
                        <Input label="Inscrição Estadual" value={form.inscEstadual} onChange={e => set('inscEstadual', e.target.value)} placeholder="ISENTO" />
                        <Input label="Razão Social *" value={form.razaoSocial} onChange={e => set('razaoSocial', e.target.value)} placeholder="Empresa LTDA" className="col-span-2" />
                        <Input label="Nome Fantasia" value={form.nomeFantasia} onChange={e => set('nomeFantasia', e.target.value)} placeholder="Minha Loja" className="col-span-2" />
                    </div>
                </div>

                {/* Endereço */}
                <div className="bg-zinc-950 border-2 border-zinc-800 p-5">
                    <div className="text-[10px] text-zinc-500 font-bold uppercase tracking-widest mb-4">Endereço</div>
                    <div className="grid grid-cols-3 gap-4">
                        <Input label="CEP" value={form.cep} onChange={e => set('cep', e.target.value)} placeholder="65000-000" />
                        <Input label="UF" value={form.uf} onChange={e => set('uf', e.target.value)} placeholder="MA" />
                        <Input label="Município" value={form.municipio} onChange={e => set('municipio', e.target.value)} placeholder="São Luís" />
                        <Input label="Logradouro" value={form.logradouro} onChange={e => set('logradouro', e.target.value)} placeholder="Rua Principal" className="col-span-2" />
                        <Input label="Número" value={form.numero} onChange={e => set('numero', e.target.value)} placeholder="100" />
                        <Input label="Bairro" value={form.bairro} onChange={e => set('bairro', e.target.value)} placeholder="Centro" />
                    </div>
                </div>

                {/* Tributação */}
                <div className="bg-zinc-950 border-2 border-zinc-800 p-5">
                    <div className="text-[10px] text-zinc-500 font-bold uppercase tracking-widest mb-4">Tributação</div>
                    <div className="grid grid-cols-4 gap-4">
                        <Input label="Série NF-e" type="number" value={form.serieNfe} onChange={e => set('serieNfe', Number(e.target.value))} />
                        <Input label="CRT" type="number" value={form.crt} onChange={e => set('crt', Number(e.target.value))} />
                        <Input label="NCM Padrão" value={form.ncmPadrao} onChange={e => set('ncmPadrao', e.target.value)} placeholder="8711.20.10" />
                        <Input label="CSOSN Padrão" value={form.csosnPadrao} onChange={e => set('csosnPadrao', e.target.value)} placeholder="102" />
                        <Input label="CFOP Padrão" value={form.cfopPadrao} onChange={e => set('cfopPadrao', e.target.value)} placeholder="5102" />
                    </div>
                </div>

                {/* Modo de Contingência */}
                <div className="bg-zinc-950 border-2 border-zinc-800 p-5">
                    <div className="flex items-center gap-3 mb-4">
                        {contingencia?.modoContingencia ? (
                            <AlertTriangle size={18} className="text-yellow-500" />
                        ) : contingencia?.sefazOnline ? (
                            <Wifi size={18} className="text-emerald-500" />
                        ) : (
                            <WifiOff size={18} className="text-red-500" />
                        )}
                        <div className="text-[10px] text-zinc-500 font-bold uppercase tracking-widest">
                            Modo de Contingência (FS-DA)
                        </div>
                    </div>

                    {contingencia?.modoContingencia && (
                        <div className="mb-4 bg-yellow-500/10 border border-yellow-500/20 p-4">
                            <div className="text-[10px] text-yellow-500 font-bold uppercase tracking-widest mb-2">
                                ⚠️ Modo de Contingência ATIVO
                            </div>
                            <div className="text-sm text-white">
                                Motivo: {contingencia.motivoContingencia}
                            </div>
                            <div className="text-[10px] text-zinc-500 mt-1">
                                Ativado em: {new Date(contingencia.dataEntradaContingencia).toLocaleString('pt-BR')}
                            </div>
                        </div>
                    )}

                    <div className="grid grid-cols-2 gap-4 mb-4">
                        <div className="bg-zinc-900 border border-zinc-800 p-4">
                            <div className="text-[10px] text-zinc-600 font-bold uppercase tracking-widest mb-1">
                                Status SEFAZ
                            </div>
                            <div className={`text-sm font-bold ${contingencia?.sefazOnline ? 'text-emerald-500' : 'text-red-500'}`}>
                                {contingencia?.sefazOnline ? 'Online' : 'Offline'}
                            </div>
                        </div>
                        <div className="bg-zinc-900 border border-zinc-800 p-4">
                            <div className="text-[10px] text-zinc-600 font-bold uppercase tracking-widest mb-1">
                                Modo Atual
                            </div>
                            <div className={`text-sm font-bold ${contingencia?.modoContingencia ? 'text-yellow-500' : 'text-emerald-500'}`}>
                                {contingencia?.modoContingencia ? 'Contingência' : 'Normal'}
                            </div>
                        </div>
                    </div>

                    {!contingencia?.modoContingencia && (
                        <div className="space-y-3">
                            <Input
                                label="Motivo da Contingência (mínimo 15 caracteres)"
                                value={motivoContingencia}
                                onChange={e => setMotivoContingencia(e.target.value)}
                                placeholder="Ex: SEFAZ indisponível - problema de conectividade"
                            />
                            <Button
                                onClick={handleToggleContingencia}
                                disabled={toggleContingencia || !motivoContingencia || motivoContingencia.trim().length < 15}
                                variant="outline"
                                className="border-yellow-700 text-yellow-500 hover:bg-yellow-700 hover:text-white"
                            >
                                {toggleContingencia ? 'Ativando...' : 'Ativar Modo de Contingência'}
                            </Button>
                        </div>
                    )}

                    {contingencia?.modoContingencia && (
                        <Button
                            onClick={handleToggleContingencia}
                            disabled={toggleContingencia}
                            variant="outline"
                            className="border-emerald-700 text-emerald-500 hover:bg-emerald-700 hover:text-white"
                        >
                            {toggleContingencia ? 'Desativando...' : 'Desativar Modo de Contingência'}
                        </Button>
                    )}

                    <div className="mt-4 text-[10px] text-zinc-600">
                        O modo de contingência permite emitir NF-e quando a SEFAZ está indisponível.
                        As notas são emitidas localmente (FS-DA) e podem ser transmitidas posteriormente.
                    </div>
                </div>

                {/* Numeração de NF-e */}
                <div className="bg-zinc-950 border-2 border-zinc-800 p-5">
                    <div className="text-[10px] text-zinc-500 font-bold uppercase tracking-widest mb-4">Numeração de NF-e</div>
                    <div className="grid grid-cols-3 gap-6">
                        <div>
                            <div className="text-[10px] text-zinc-600 font-bold uppercase tracking-widest mb-1">Série Atual</div>
                            <div className="text-2xl font-black text-white">{form.serieNfe}</div>
                        </div>
                        <div>
                            <div className="text-[10px] text-zinc-600 font-bold uppercase tracking-widest mb-1">Último Número Emitido</div>
                            <div className="text-2xl font-black text-emerald-500">{numeracao?.ultimoNumero ?? 0}</div>
                        </div>
                        <div>
                            <div className="text-[10px] text-zinc-600 font-bold uppercase tracking-widest mb-1">Próximo Número</div>
                            <div className="text-2xl font-black text-yellow-500">{numeracao?.proximoNumero ?? 1}</div>
                        </div>
                    </div>
                    <div className="mt-4 text-[10px] text-zinc-600">
                        A numeração é sequencial e automática. Não é possível alterar manualmente.
                    </div>
                </div>

                {/* Error / Save */}
                {error && <div className="text-red-400 text-sm bg-red-500/10 px-3 py-2 border border-red-500/20">{error}</div>}

                <div className="flex items-center gap-4">
                    <Button onClick={handleSave} disabled={saving}>
                        <Save size={14} />{saving ? 'Salvando...' : 'Salvar Configuração'}
                    </Button>
                    {saved && (
                        <div className="flex items-center gap-2 text-emerald-500 text-xs font-bold uppercase tracking-widest">
                            <CheckCircle size={14} /> Salvo com sucesso
                        </div>
                    )}
                </div>
            </div>
        </div>
    )
}
