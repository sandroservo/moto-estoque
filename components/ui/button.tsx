import * as React from "react"
import { cn } from "@/lib/utils"

interface ButtonProps extends React.ButtonHTMLAttributes<HTMLButtonElement> {
  variant?: 'default' | 'destructive' | 'outline' | 'ghost' | 'secondary'
  size?: 'sm' | 'md' | 'lg' | 'icon'
}

const variants: Record<string, string> = {
  default: 'bg-red-700 text-white hover:bg-red-600',
  destructive: 'bg-zinc-800 text-red-400 hover:bg-zinc-700 border border-red-900',
  outline: 'border-2 border-zinc-700 text-zinc-300 hover:bg-zinc-900 hover:border-zinc-600 hover:text-white',
  ghost: 'text-zinc-400 hover:bg-zinc-900 hover:text-white',
  secondary: 'bg-zinc-900 text-white hover:bg-zinc-800 border border-zinc-800',
}

const sizes = {
  sm: 'px-3 py-1.5 text-xs',
  md: 'px-5 py-2.5 text-sm',
  lg: 'px-7 py-3.5 text-base',
  icon: 'p-2 w-10 h-10',
}

export const Button = React.forwardRef<HTMLButtonElement, ButtonProps>(
  ({ className, variant = 'default', size = 'md', ...props }, ref) => (
    <button
      ref={ref}
      className={cn(
        'inline-flex items-center justify-center gap-2 font-bold uppercase tracking-wider transition-colors duration-150 focus:outline-none focus:ring-1 focus:ring-red-700 disabled:opacity-50 disabled:cursor-not-allowed text-xs',
        variants[variant],
        sizes[size],
        className
      )}
      {...props}
    />
  )
)
Button.displayName = 'Button'
