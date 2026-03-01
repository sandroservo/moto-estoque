import * as React from "react"
import { cn } from "@/lib/utils"

interface SelectProps extends React.SelectHTMLAttributes<HTMLSelectElement> {
  label?: string
  error?: string
  options: { value: string; label: string }[]
}

export const Select = React.forwardRef<HTMLSelectElement, SelectProps>(
  ({ className, label, error, options, ...props }, ref) => (
    <div className="flex flex-col gap-1.5">
      {label && <label className="text-[10px] font-bold text-zinc-500 uppercase tracking-widest">{label}</label>}
      <select
        ref={ref}
        className={cn(
          'w-full bg-zinc-900 border-2 border-zinc-800 px-3 py-2.5 text-white text-sm font-medium',
          'focus:outline-none focus:ring-0 focus:border-red-700',
          'hover:border-zinc-700 transition-colors',
          error && 'border-red-500',
          className
        )}
        {...props}
      >
        <option value="">Selecione...</option>
        {options.map(o => (
          <option key={o.value} value={o.value}>{o.label}</option>
        ))}
      </select>
      {error && <span className="text-xs text-red-400">{error}</span>}
    </div>
  )
)
Select.displayName = 'Select'
