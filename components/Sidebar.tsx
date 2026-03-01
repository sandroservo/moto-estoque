'use client'
import Link from 'next/link'
import { usePathname } from 'next/navigation'
import { LayoutDashboard, Bike, Users, ShoppingCart, BarChart3, Zap, FileText } from 'lucide-react'
import { cn } from '@/lib/utils'

const nav = [
  { href: '/', label: 'Dashboard', icon: LayoutDashboard },
  { href: '/motos', label: 'Estoque', icon: Bike },
  { href: '/clientes', label: 'Clientes', icon: Users },
  { href: '/vendas', label: 'Vendas', icon: ShoppingCart },
  { href: '/fiscal', label: 'NF-e', icon: FileText },
  { href: '/relatorios', label: 'Relatórios', icon: BarChart3 },
]

export function Sidebar() {
  const pathname = usePathname()
  return (
    <aside className="w-64 shrink-0 bg-zinc-950 border-r border-zinc-800 flex flex-col h-screen sticky top-0">
      {/* Logo */}
      <div className="p-6 border-b border-zinc-800">
        <div className="flex items-center gap-3">
          <div className="relative w-10 h-10 bg-red-700 flex items-center justify-center">
            <Zap size={22} className="text-white" strokeWidth={2.5} />
          </div>
          <div>
            <div className="font-bold text-white text-lg tracking-widest uppercase">Shine/Ray</div>
            <div className="text-[10px] text-zinc-500 font-bold uppercase tracking-widest">Estoque</div>
          </div>
        </div>
      </div>

      {/* Nav */}
      <nav className="flex-1 p-4 space-y-1">
        {nav.map(({ href, label, icon: Icon }) => (
          <Link
            key={href}
            href={href}
            className={cn(
              'group flex items-center gap-3 px-4 py-3 text-sm font-semibold transition-all duration-200 relative',
              pathname === href
                ? 'bg-zinc-900 text-white border-l-2 border-red-700'
                : 'text-zinc-400 hover:text-white hover:bg-zinc-900/50 border-l-2 border-transparent'
            )}
          >
            <div className={cn(
              'p-1.5 transition-all text-zinc-500 group-hover:text-white',
              pathname === href && 'text-red-500'
            )}>
              <Icon size={18} strokeWidth={2} />
            </div>
            <span>{label}</span>
          </Link>
        ))}
      </nav>

      {/* Bottom */}
      <div className="p-4 border-t border-zinc-800 bg-zinc-950">
        <div className="flex items-center gap-3 p-3 bg-zinc-900 border border-zinc-800 hover:border-zinc-700 transition-colors cursor-pointer">
          <div className="w-8 h-8 bg-zinc-800 flex items-center justify-center text-xs font-bold text-white">AD</div>
          <div className="flex-1 min-w-0">
            <div className="text-sm font-bold text-white truncate">Admin</div>
            <div className="text-xs text-zinc-500 truncate">admin@shineray.com</div>
          </div>
        </div>
      </div>
    </aside>
  )
}
