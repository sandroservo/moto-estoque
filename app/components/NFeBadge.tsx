interface NFe {
    id: string
    status: string
    numero: number | null
    chave: string | null
}

interface NFeBadgeProps {
    nfe: NFe | null
}

export function NFeBadge({ nfe }: NFeBadgeProps) {
    if (!nfe) {
        return (
            <span className="px-2 py-1 text-xs bg-zinc-800 text-zinc-400 border border-zinc-700">
                Sem NF-e
            </span>
        )
    }

    const configs: Record<string, { bg: string; text: string; border: string; label: string }> = {
        PENDENTE: {
            bg: 'bg-zinc-800',
            text: 'text-zinc-300',
            border: 'border-zinc-700',
            label: 'Pendente'
        },
        ASSINADA: {
            bg: 'bg-blue-900/30',
            text: 'text-blue-300',
            border: 'border-blue-700',
            label: 'Assinada'
        },
        ENVIADA: {
            bg: 'bg-yellow-900/30',
            text: 'text-yellow-300',
            border: 'border-yellow-700',
            label: 'Enviada'
        },
        AUTORIZADA: {
            bg: 'bg-green-900/30',
            text: 'text-green-300',
            border: 'border-green-700',
            label: `Nº ${nfe.numero || '?'}`
        },
        REJEITADA: {
            bg: 'bg-red-900/30',
            text: 'text-red-300',
            border: 'border-red-700',
            label: 'Rejeitada'
        },
        CANCELADA: {
            bg: 'bg-orange-900/30',
            text: 'text-orange-300',
            border: 'border-orange-700',
            label: 'Cancelada'
        }
    }

    const config = configs[nfe.status] || configs.PENDENTE

    return (
        <a
            href={`/fiscal/${nfe.id}`}
            className={`inline-block px-2 py-1 text-xs font-bold uppercase tracking-widest border ${config.bg} ${config.text} ${config.border} hover:opacity-80 transition-opacity`}
            title={`Ver detalhes da NF-e (${nfe.status})`}
        >
            {config.label}
        </a>
    )
}
