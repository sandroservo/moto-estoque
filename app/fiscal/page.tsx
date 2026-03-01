'use client'
import { useEffect, useState, useCallback } from 'react'
import { useRouter } from 'next/navigation'
import { formatCurrency, formatDate } from '@/lib/utils'
import { Topbar } from '@/components/Topbar'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import { FiscalFilters } from '@/components/FiscalFilters'
import { FileText, RefreshCw, Settings, AlertCircle, CheckCircle, Clock, XCircle, Download } from 'lucide-react'
import Link from 'next/link'

interface FiltersState {
    status: string[]
    dataInicio: string
    dataFim: string
    q: string
    numero: string
    chave: string
}

const statusConfig: Record<string, { icon: any; color: string; label: string }> = {
    PENDENTE: { icon: Clock, color: 'text-zinc-400', label: 'Pendente' },
    ASSINADA: { icon: FileText, color: 'text-zinc-300', label: 'Assinada' },
    ENVIADA: { icon: RefreshCw, color: 'text-yellow-500', label: 'Enviada' },
    AUTORIZADA: { icon: CheckCircle, color: 'text-emerald-500', label: 'Autorizada' },
    REJEITADA: { icon: XCircle, color: 'text-red-500', label: 'Rejeitada' },
    CANCELADA: { icon: AlertCircle, color: 'text-zinc-500', label: 'Cancelada' },
}

export default function FiscalPage() {
    const [nfes, setNfes] = useState<any[]>([])
    const [loading, setLoading] = useState(true)
    const router = useRouter()

    const load = useCallback(() => {
        setLoading(true)
        fetch('/api/fiscal/nfe')
            .then(r => r.json())
            .then(data => setNfes(Array.isArray(data) ? data : []))
            .finally(() => setLoading(false))
    }, [])

    useEffect(() => { load() }, [load])

    const totalAutorizadas = nfes.filter(n => n.status === 'AUTORIZADA').length
    const totalPendentes = nfes.filter(n => ['PENDENTE', 'ENVIADA'].includes(n.status)).length
    const totalRejeitadas = nfes.filter(n => n.status === 'REJEITADA').length

    return (
        <div>
            <Topbar title="Notas Fiscais Eletrônicas" />
            <div className="p-6 space-y-6">
                {/* KPIs */}
                <div className="grid grid-cols-4 gap-4">
                    <div className="bg-zinc-950 border-2 border-zinc-800 p-4">
                        <div className="text-[10px] text-zinc-500 font-bold uppercase tracking-widest">Total NF-e</div>
                        <div className="text-3xl font-black text-white mt-1">{nfes.length}</div>
                    </div>
                    <div className="bg-zinc-950 border-2 border-zinc-800 p-4">
                        <div className="text-[10px] text-emerald-500 font-bold uppercase tracking-widest">Autorizadas</div>
                        <div className="text-3xl font-black text-emerald-500 mt-1">{totalAutorizadas}</div>
                    </div>
                    <div className="bg-zinc-950 border-2 border-zinc-800 p-4">
                        <div className="text-[10px] text-yellow-500 font-bold uppercase tracking-widest">Pendentes</div>
                        <div className="text-3xl font-black text-yellow-500 mt-1">{totalPendentes}</div>
                    </div>
                    <div className="bg-zinc-950 border-2 border-zinc-800 p-4">
                        <div className="text-[10px] text-red-500 font-bold uppercase tracking-widest">Rejeitadas</div>
                        <div className="text-3xl font-black text-red-500 mt-1">{totalRejeitadas}</div>
                    </div>
                </div>

                {/* Actions */}
                <div className="flex justify-between items-center">
                    <Button variant="ghost" onClick={load}>
                        <RefreshCw size={14} />Atualizar
                    </Button>
                    <Link href="/fiscal/config">
                        <Button variant="outline"><Settings size={14} />Configuração Fiscal</Button>
                    </Link>
                </div>

                {/* Table */}
                <div className="bg-zinc-950 border-2 border-zinc-800 overflow-hidden">
                    {loading ? (
                        <div className="py-16 text-center text-zinc-500 font-bold uppercase tracking-widest text-xs">Carregando...</div>
                    ) : nfes.length === 0 ? (
                        <div className="py-16 text-center">
                            <FileText size={40} className="text-zinc-700 mx-auto mb-3" />
                            <div className="text-zinc-500 font-bold uppercase tracking-widest text-xs">Nenhuma NF-e emitida</div>
                            <div className="text-zinc-600 text-xs mt-2">Registre uma venda e clique em "Emitir NFe"</div>
                        </div>
                    ) : (
                        <table className="w-full text-sm">
                            <thead>
                                <tr className="border-b border-zinc-800 text-[10px] text-zinc-500 uppercase tracking-widest font-bold">
                                    <th className="text-left px-4 py-3">Status</th>
                                    <th className="text-left px-4 py-3">Venda</th>
                                    <th className="text-left px-4 py-3">Cliente</th>
                                    <th className="text-left px-4 py-3">Moto</th>
                                    <th className="text-left px-4 py-3">Chave</th>
                                    <th className="text-left px-4 py-3">Protocolo</th>
                                    <th className="text-left px-4 py-3">Data</th>
                                    <th className="text-center px-4 py-3">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                {nfes.map(nfe => {
                                    const st = statusConfig[nfe.status] || statusConfig.PENDENTE
                                    const Icon = st.icon
                                    return (
                                        <tr key={nfe.id} onClick={() => router.push(`/fiscal/${nfe.vendaId}`)} className="border-b border-zinc-800/50 hover:bg-zinc-900 transition-colors cursor-pointer">
                                            <td className="px-4 py-3">
                                                <div className="flex items-center gap-2">
                                                    <Icon size={14} className={st.color} />
                                                    <span className={`text-[10px] font-bold uppercase tracking-widest ${st.color}`}>
                                                        {st.label}
                                                    </span>
                                                </div>
                                                {nfe.motivoRejeicao && (
                                                    <div className="text-[10px] text-red-400 mt-1 max-w-[200px] truncate" title={nfe.motivoRejeicao}>
                                                        {nfe.motivoRejeicao}
                                                    </div>
                                                )}
                                            </td>
                                            <td className="px-4 py-3">
                                                <div className="text-white font-bold">{formatCurrency(nfe.venda?.valor || 0)}</div>
                                                <div className="text-[10px] text-zinc-500 font-mono">{nfe.vendaId.slice(0, 12)}...</div>
                                            </td>
                                            <td className="px-4 py-3">
                                                <div className="text-white">{nfe.venda?.cliente?.nome}</div>
                                                <div className="text-[10px] text-zinc-500 font-mono">{nfe.venda?.cliente?.cpf}</div>
                                            </td>
                                            <td className="px-4 py-3 text-zinc-400">
                                                {nfe.venda?.moto ? `${nfe.venda.moto.marca} ${nfe.venda.moto.modelo} ${nfe.venda.moto.ano}` : '-'}
                                            </td>
                                            <td className="px-4 py-3">
                                                {nfe.chave ? (
                                                    <span className="text-[10px] text-zinc-400 font-mono">{nfe.chave.slice(0, 20)}...</span>
                                                ) : (
                                                    <span className="text-zinc-600">-</span>
                                                )}
                                            </td>
                                            <td className="px-4 py-3 text-zinc-400 font-mono text-xs">
                                                {nfe.protocolo || '-'}
                                            </td>
                                            <td className="px-4 py-3 text-zinc-400 text-xs">
                                                {formatDate(nfe.createdAt)}
                                            </td>
                                            <td className="px-4 py-3" onClick={(e) => e.stopPropagation()}>
                                                {nfe.status === 'AUTORIZADA' && (
                                                    <div className="flex gap-2 justify-center">
                                                        <a
                                                            href={`/api/fiscal/nfe/${nfe.vendaId}/xml`}
                                                            download
                                                            className="text-zinc-400 hover:text-white transition-colors"
                                                            title="Baixar XML"
                                                        >
                                                            <FileText size={14} />
                                                        </a>
                                                        <a
                                                            href={`/api/fiscal/nfe/${nfe.vendaId}/danfe`}
                                                            download
                                                            className="text-zinc-400 hover:text-red-500 transition-colors"
                                                            title="Baixar DANFE"
                                                        >
                                                            <FileText size={14} />
                                                        </a>
                                                    </div>
                                                )}
                                            </td>
                                        </tr>
                                    )
                                })}
                            </tbody>
                        </table>
                    )}
                </div>
            </div>
        </div>
    )
}
