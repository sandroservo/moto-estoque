'use client'
import { useState, use } from 'react'
import { formatCurrency, formatDate } from '@/lib/utils'
import { Topbar } from '@/components/Topbar'
import { Button } from '@/components/ui/button'
import { usePolling } from '@/hooks/usePolling'
import Link from 'next/link'
import {
    ArrowLeft, FileText, CheckCircle, XCircle, Clock,
    AlertTriangle, User, Building, Bike, CreditCard,
    Hash, Shield, Calendar, RefreshCw, Download, File
} from 'lucide-react'

const statusMap: Record<string, { icon: any; color: string; bg: string; label: string }> = {
    PENDENTE: { icon: Clock, color: 'text-zinc-400', bg: 'bg-zinc-800', label: 'Pendente' },
    ASSINADA: { icon: FileText, color: 'text-zinc-300', bg: 'bg-zinc-800', label: 'Assinada' },
    ENVIADA: { icon: RefreshCw, color: 'text-yellow-500', bg: 'bg-yellow-500/10', label: 'Enviada' },
    AUTORIZADA: { icon: CheckCircle, color: 'text-emerald-500', bg: 'bg-emerald-500/10', label: 'Autorizada' },
    REJEITADA: { icon: XCircle, color: 'text-red-500', bg: 'bg-red-500/10', label: 'Rejeitada' },
    CANCELADA: { icon: AlertTriangle, color: 'text-zinc-500', bg: 'bg-zinc-800', label: 'Cancelada' },
}

function Section({ title, icon: Icon, children }: { title: string; icon: any; children: React.ReactNode }) {
    return (
        <div className="bg-zinc-950 border-2 border-zinc-800">
            <div className="flex items-center gap-2 px-5 py-3 border-b border-zinc-800">
                <Icon size={14} className="text-red-500" />
                <span className="text-[10px] text-zinc-500 font-bold uppercase tracking-widest">{title}</span>
            </div>
            <div className="p-5">{children}</div>
        </div>
    )
}

function Field({ label, value }: { label: string; value: any }) {
    return (
        <div>
            <div className="text-[10px] text-zinc-600 font-bold uppercase tracking-widest mb-0.5">{label}</div>
            <div className="text-sm text-white">{value || '—'}</div>
        </div>
    )
}

export default function NFeDetailPage({ params }: { params: Promise<{ id: string }> }) {
    const { id } = use(params)
    const [showCancelModal, setShowCancelModal] = useState(false)
    const [justificativa, setJustificativa] = useState('')
    const [cancelling, setCancelling] = useState(false)
    const [previousStatus, setPreviousStatus] = useState<string | null>(null)
    const [notification, setNotification] = useState<string | null>(null)

    // Polling com auto-stop
    const { data: nfe, loading } = usePolling<any>({
        fetchFn: async () => {
            const res = await fetch(`/api/fiscal/nfe/${id}`)
            if (!res.ok) throw new Error('Erro ao carregar NFe')
            return res.json()
        },
        interval: 2000, // 2 segundos
        shouldStop: (data: any) => {
            // Parar polling quando atingir status final
            return ['AUTORIZADA', 'REJEITADA', 'CANCELADA'].includes(data.status)
        },
        onUpdate: (data: any) => {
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

    async function handleCancelar() {
        if (justificativa.length < 15) {
            alert('Justificativa deve ter no mínimo 15 caracteres')
            return
        }

        if (!confirm('Tem certeza que deseja cancelar esta NF-e? Esta ação é irreversível.')) {
            return
        }

        setCancelling(true)

        try {
            const response = await fetch(`/api/fiscal/nfe/${nfe.vendaId}/cancelar`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ justificativa })
            })

            const data = await response.json()

            if (!response.ok) {
                throw new Error(data.error || 'Erro ao cancelar NF-e')
            }

            alert('Cancelamento enfileirado com sucesso! Aguarde o processamento.')
            setShowCancelModal(false)
            window.location.reload()

        } catch (error: any) {
            alert(error.message)
        } finally {
            setCancelling(false)
        }
    }

    if (loading) return (
        <div>
            <Topbar title="Detalhes NF-e" />
            <div className="p-6 text-zinc-500 font-bold uppercase tracking-widest text-xs text-center py-16">Carregando...</div>
        </div>
    )

    if (!nfe || nfe.error) return (
        <div>
            <Topbar title="Detalhes NF-e" />
            <div className="p-6 text-center py-16">
                <XCircle size={40} className="text-red-500 mx-auto mb-3" />
                <div className="text-zinc-400 text-sm">{nfe?.error || 'NF-e não encontrada'}</div>
                <Link href="/fiscal"><Button variant="ghost" className="mt-4"><ArrowLeft size={14} />Voltar</Button></Link>
            </div>
        </div>
    )

    const st = statusMap[nfe.status] || statusMap.PENDENTE
    const StIcon = st.icon
    const venda = nfe.venda
    const moto = venda?.moto
    const cliente = venda?.cliente

    const isProcessing = nfe && ['PENDENTE', 'ASSINADA', 'ENVIADA'].includes(nfe.status)

    return (
        <div>
            <Topbar title="Detalhes NF-e" />

            {/* Notificação Toast */}
            {notification && (
                <div className="fixed top-4 right-4 bg-green-600 text-white px-6 py-3 border-2 border-green-500 z-50 animate-fade-in">
                    {notification}
                </div>
            )}

            <div className="p-6 space-y-5 max-w-5xl">

                {/* Indicador de Processamento */}
                {isProcessing && (
                    <div className="bg-yellow-900/30 border-2 border-yellow-600 p-4 flex items-center gap-3">
                        <div className="animate-spin h-5 w-5 border-2 border-yellow-500 border-t-transparent rounded-full"></div>
                        <span className="text-yellow-200 text-xs font-bold uppercase tracking-widest">
                            Processando... A página será atualizada automaticamente.
                        </span>
                    </div>
                )}

                {/* Back + Status Header */}
                <div className="flex items-center justify-between">
                    <Link href="/fiscal">
                        <Button variant="ghost"><ArrowLeft size={14} />Voltar para NF-e</Button>
                    </Link>
                    <div className={`flex items-center gap-2 px-4 py-2 border-2 border-zinc-800 ${st.bg}`}>
                        <StIcon size={16} className={st.color} />
                        <span className={`text-xs font-bold uppercase tracking-widest ${st.color}`}>{st.label}</span>
                    </div>
                </div>

                {/* Status banner */}
                <div className="bg-zinc-950 border-2 border-zinc-800 p-5">
                    <div className="grid grid-cols-4 gap-6">
                        <Field label="ID NF-e" value={<span className="font-mono text-xs">{nfe.id}</span>} />
                        <Field label="Número" value={nfe.numero || 'Pendente'} />
                        <Field label="Série" value={nfe.serie} />
                        <Field label="Data Emissão" value={formatDate(nfe.createdAt)} />
                    </div>
                    {nfe.chave && (
                        <div className="mt-4 pt-4 border-t border-zinc-800">
                            <div className="text-[10px] text-zinc-600 font-bold uppercase tracking-widest mb-1">Chave de Acesso</div>
                            <div className="text-xs text-white font-mono bg-zinc-900 px-3 py-2 border border-zinc-800 select-all">{nfe.chave}</div>
                        </div>
                    )}
                    {nfe.protocolo && (
                        <div className="mt-3">
                            <div className="text-[10px] text-zinc-600 font-bold uppercase tracking-widest mb-1">Protocolo</div>
                            <div className="text-xs text-white font-mono">{nfe.protocolo}</div>
                        </div>
                    )}
                    {nfe.motivoRejeicao && (
                        <div className="mt-3 text-xs text-red-400 bg-red-500/10 px-3 py-2 border border-red-500/20">
                            <strong>Motivo da Rejeição:</strong> {nfe.motivoRejeicao}
                        </div>
                    )}
                    {nfe.status === 'AUTORIZADA' && (
                        <div className="mt-4 pt-4 border-t border-zinc-800">
                            <div className="text-[10px] text-zinc-600 font-bold uppercase tracking-widest mb-3">
                                Downloads
                            </div>
                            <div className="flex gap-3">
                                <a
                                    href={`/api/fiscal/nfe/${nfe.vendaId}/xml`}
                                    download
                                    className="flex items-center gap-2 px-4 py-2.5 bg-zinc-900 border-2 border-zinc-800 hover:border-zinc-600 transition-colors text-xs font-bold uppercase tracking-widest text-white"
                                >
                                    <FileText size={14} />
                                    Baixar XML
                                </a>
                                <a
                                    href={`/api/fiscal/nfe/${nfe.vendaId}/danfe`}
                                    download
                                    className="flex items-center gap-2 px-4 py-2.5 bg-zinc-900 border-2 border-zinc-800 hover:border-red-700 transition-colors text-xs font-bold uppercase tracking-widest text-white"
                                >
                                    <File size={14} />
                                    Baixar DANFE (PDF)
                                </a>
                            </div>
                        </div>
                    )}
                    {nfe.status === 'AUTORIZADA' && (
                        <div className="mt-4 pt-4 border-t border-zinc-800">
                            <button
                                onClick={() => setShowCancelModal(true)}
                                className="flex items-center gap-2 px-4 py-2.5 bg-red-900/30 border-2 border-red-700 hover:bg-red-900/50 transition-colors text-xs font-bold uppercase tracking-widest text-red-400"
                            >
                                <XCircle size={14} />
                                Cancelar NF-e
                            </button>
                        </div>
                    )}
                    {nfe.motivoCancelamento && (
                        <div className="mt-3 text-xs text-orange-400 bg-orange-500/10 px-3 py-2 border border-orange-500/20">
                            <strong>Motivo do Cancelamento:</strong> {nfe.motivoCancelamento}
                        </div>
                    )}
                </div>

                <div className="grid grid-cols-2 gap-5">
                    {/* Emitente (from FiscalConfig — not stored on NFe, but we show venda data) */}
                    <Section title="Destinatário" icon={User}>
                        <div className="grid grid-cols-2 gap-4">
                            <Field label="Nome" value={cliente?.nome} />
                            <Field label="CPF" value={cliente?.cpf} />
                            <Field label="Telefone" value={cliente?.telefone} />
                            <Field label="Email" value={cliente?.email} />
                            <Field label="Endereço" value={
                                cliente?.logradouro
                                    ? `${cliente.logradouro}, ${cliente.numero || 'S/N'} - ${cliente.bairro || ''}`
                                    : cliente?.endereco || '—'
                            } />
                            <Field label="Município/UF" value={
                                cliente?.municipio ? `${cliente.municipio}/${cliente.uf}` : '—'
                            } />
                        </div>
                    </Section>

                    {/* Produto */}
                    <Section title="Produto" icon={Bike}>
                        <div className="grid grid-cols-2 gap-4">
                            <Field label="Marca" value={moto?.marca} />
                            <Field label="Modelo" value={moto?.modelo} />
                            <Field label="Ano" value={moto?.ano} />
                            <Field label="Cor" value={moto?.cor} />
                            <Field label="Chassi" value={<span className="font-mono text-xs">{moto?.chassi}</span>} />
                            <Field label="NCM" value={moto?.ncm || '8711.20.10'} />
                        </div>
                    </Section>
                </div>

                {/* Valores */}
                <Section title="Valores" icon={CreditCard}>
                    <div className="grid grid-cols-4 gap-6">
                        <div>
                            <div className="text-[10px] text-zinc-600 font-bold uppercase tracking-widest mb-1">Valor Produto</div>
                            <div className="text-lg font-black text-white">{formatCurrency(venda?.valor || 0)}</div>
                        </div>
                        <div>
                            <div className="text-[10px] text-zinc-600 font-bold uppercase tracking-widest mb-1">Desconto</div>
                            <div className="text-lg font-black text-red-500">-{formatCurrency(venda?.desconto || 0)}</div>
                        </div>
                        <div>
                            <div className="text-[10px] text-zinc-600 font-bold uppercase tracking-widest mb-1">Valor Total NF-e</div>
                            <div className="text-lg font-black text-emerald-500">{formatCurrency((venda?.valor || 0) - (venda?.desconto || 0))}</div>
                        </div>
                        <div>
                            <div className="text-[10px] text-zinc-600 font-bold uppercase tracking-widest mb-1">Forma Pagamento</div>
                            <div className="text-lg font-bold text-white">{venda?.formaPgto}</div>
                        </div>
                    </div>
                </Section>

                {/* Eventos */}
                <Section title="Histórico de Eventos" icon={Calendar}>
                    {nfe.events?.length === 0 ? (
                        <div className="text-zinc-600 text-xs font-bold uppercase tracking-widest text-center py-4">Nenhum evento registrado</div>
                    ) : (
                        <div className="space-y-0">
                            {nfe.events.map((ev: any, i: number) => (
                                <div key={ev.id} className={`flex items-start gap-4 py-3 ${i < nfe.events.length - 1 ? 'border-b border-zinc-800/50' : ''}`}>
                                    <div className="w-2 h-2 rounded-full bg-red-500 mt-1.5 shrink-0" />
                                    <div className="flex-1 min-w-0">
                                        <div className="flex items-center gap-3">
                                            <span className="text-xs font-bold text-white uppercase tracking-widest">{ev.tipo}</span>
                                            <span className="text-[10px] text-zinc-600">{formatDate(ev.createdAt)}</span>
                                        </div>
                                        {ev.payload && (
                                            <details className="mt-1">
                                                <summary className="text-[10px] text-zinc-500 cursor-pointer hover:text-zinc-300">Ver payload</summary>
                                                <pre className="mt-1 text-[10px] text-zinc-400 bg-zinc-900 border border-zinc-800 p-2 overflow-x-auto max-h-40">
                                                    {JSON.stringify(JSON.parse(ev.payload), null, 2)}
                                                </pre>
                                            </details>
                                        )}
                                        {ev.response && (
                                            <details className="mt-1">
                                                <summary className="text-[10px] text-zinc-500 cursor-pointer hover:text-zinc-300">Ver resposta</summary>
                                                <pre className="mt-1 text-[10px] text-zinc-400 bg-zinc-900 border border-zinc-800 p-2 overflow-x-auto max-h-40">
                                                    {(() => { try { return JSON.stringify(JSON.parse(ev.response), null, 2) } catch { return ev.response } })()}
                                                </pre>
                                            </details>
                                        )}
                                    </div>
                                </div>
                            ))}
                        </div>
                    )}
                </Section>

            </div>

            {/* Modal de Cancelamento */}
            {showCancelModal && (
                <div className="fixed inset-0 bg-black/80 flex items-center justify-center z-50">
                    <div className="bg-zinc-950 border-2 border-zinc-800 p-6 max-w-md w-full mx-4">
                        <h2 className="text-xl font-bold mb-4 text-white">Cancelar NF-e</h2>

                        <p className="text-sm text-zinc-400 mb-4">
                            Atenção: O cancelamento é irreversível e só pode ser feito em até 24h após a autorização.
                        </p>

                        <label className="block mb-2 text-xs font-bold uppercase tracking-widest text-zinc-500">
                            Justificativa (mín. 15 caracteres):
                        </label>
                        <textarea
                            value={justificativa}
                            onChange={(e) => setJustificativa(e.target.value)}
                            className="w-full p-3 bg-zinc-900 border-2 border-zinc-800 text-white text-sm mb-4 focus:border-red-700 outline-none"
                            rows={4}
                            placeholder="Ex: Venda cancelada a pedido do cliente"
                        />

                        <div className="text-xs text-zinc-500 mb-4">
                            Caracteres: {justificativa.length}/15 {justificativa.length >= 15 && '✓'}
                        </div>

                        <div className="flex gap-3">
                            <button
                                onClick={handleCancelar}
                                disabled={cancelling || justificativa.length < 15}
                                className="flex-1 px-4 py-2.5 bg-red-700 text-white border-2 border-red-600 hover:bg-red-800 disabled:opacity-50 disabled:cursor-not-allowed text-xs font-bold uppercase tracking-widest"
                            >
                                {cancelling ? 'Cancelando...' : 'Confirmar Cancelamento'}
                            </button>
                            <button
                                onClick={() => setShowCancelModal(false)}
                                disabled={cancelling}
                                className="flex-1 px-4 py-2.5 bg-zinc-900 border-2 border-zinc-800 text-white hover:border-zinc-600 text-xs font-bold uppercase tracking-widest"
                            >
                                Fechar
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </div>
    )
}
