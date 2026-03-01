import * as React from "react"
import { cn } from "@/lib/utils"

const variants: Record<string, string> = {
  DISPONIVEL: 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20',
  VENDIDA: 'bg-zinc-800 text-zinc-300 border border-zinc-700',
  RESERVADA: 'bg-amber-500/10 text-amber-500 border border-amber-500/20',
  CONCLUIDA: 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20',
  CANCELADA: 'bg-red-500/10 text-red-500 border border-red-500/20',
  PENDENTE: 'bg-amber-500/10 text-amber-500 border border-amber-500/20',
  DINHEIRO: 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20',
  PIX: 'bg-cyan-500/10 text-cyan-500 border border-cyan-500/20',
  CARTAO: 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20',
  FINANCIAMENTO: 'bg-orange-500/10 text-orange-500 border border-orange-500/20',
  default: 'bg-zinc-900 text-zinc-400 border border-zinc-800',
}

export function Badge({ label, variant }: { label: string; variant?: string }) {
  const cls = variants[variant as keyof typeof variants] || variants.default
  return (
    <span className={cn('inline-flex items-center px-2 py-0.5 rounded-sm text-[10px] font-bold uppercase tracking-widest', cls)}>
      {label}
    </span>
  )
}
