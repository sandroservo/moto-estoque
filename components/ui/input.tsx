import * as React from "react"
import { cn } from "@/lib/utils"

interface InputProps extends React.InputHTMLAttributes<HTMLInputElement> {
  label?: string
  error?: string
}

export const Input = React.forwardRef<HTMLInputElement, InputProps>(
  ({ className, label, error, value, ...props }, ref) => (
    <div className="flex flex-col gap-1.5">
      {label && <label className="text-[10px] font-bold text-zinc-500 uppercase tracking-widest">{label}</label>}
      <input
        ref={ref}
        value={value ?? ''}
        className={cn(
          'w-full bg-zinc-900 border-2 border-zinc-800 px-3 py-2.5 text-white placeholder-zinc-600 text-sm font-medium',
          'focus:outline-none focus:ring-0 focus:border-red-700',
          'disabled:opacity-50 disabled:cursor-not-allowed',
          'hover:border-zinc-700 transition-colors',
          error && 'border-red-500',
          className
        )}
        {...props}
      />
      {error && <span className="text-xs text-red-400">{error}</span>}
    </div>
  )
)
Input.displayName = 'Input'
