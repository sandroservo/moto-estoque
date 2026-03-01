'use client'
import { Bell, Search, Calendar } from 'lucide-react'

export function Topbar({ title }: { title: string }) {
  const now = new Date()
  const dateStr = now.toLocaleDateString('pt-BR', { weekday: 'long', day: 'numeric', month: 'long' })

  return (
    <header className="h-16 border-b border-zinc-800 bg-zinc-950 sticky top-0 z-20 flex items-center px-8 gap-6">
      <div className="flex-1">
        <h1 className="text-white font-bold text-xl tracking-tight uppercase">{title}</h1>
        <div className="flex items-center gap-2 mt-0.5">
          <Calendar size={12} className="text-zinc-500" />
          <p className="text-[10px] text-zinc-500 font-bold uppercase tracking-widest">{dateStr}</p>
        </div>
      </div>

      <div className="flex items-center gap-3">
        <button className="p-2 text-zinc-400 hover:text-white hover:bg-zinc-900 transition-colors border-2 border-transparent">
          <Search size={18} />
        </button>
        <button className="relative p-2 text-zinc-400 hover:text-white hover:bg-zinc-900 transition-colors border-2 border-transparent">
          <Bell size={18} />
          <span className="absolute top-1.5 right-1.5 w-2 h-2 bg-red-600 border border-zinc-950"></span>
        </button>
      </div>
    </header>
  )
}
