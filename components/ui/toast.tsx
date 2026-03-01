'use client'
import { useEffect } from 'react'
import { CheckCircle, XCircle, AlertTriangle, X } from 'lucide-react'
import { cn } from '@/lib/utils'

export type ToastType = 'success' | 'error' | 'warning'

interface ToastProps {
    message: string
    type: ToastType
    onClose: () => void
    duration?: number
}

const icons = {
    success: CheckCircle,
    error: XCircle,
    warning: AlertTriangle,
}

const styles = {
    success: 'border-emerald-500/30 bg-emerald-500/10 text-emerald-400',
    error: 'border-red-500/30 bg-red-500/10 text-red-400',
    warning: 'border-yellow-500/30 bg-yellow-500/10 text-yellow-400',
}

export function Toast({ message, type, onClose, duration = 4000 }: ToastProps) {
    const Icon = icons[type]

    useEffect(() => {
        const timer = setTimeout(onClose, duration)
        return () => clearTimeout(timer)
    }, [onClose, duration])

    return (
        <div className={cn(
            'fixed top-6 right-6 z-[100] flex items-start gap-3 border px-4 py-3 min-w-[320px] max-w-[480px] shadow-2xl shadow-black/50 animate-in slide-in-from-top-2 fade-in',
            styles[type]
        )}>
            <Icon size={18} className="shrink-0 mt-0.5" />
            <p className="text-sm font-medium flex-1">{message}</p>
            <button onClick={onClose} className="shrink-0 opacity-50 hover:opacity-100 transition-opacity">
                <X size={14} />
            </button>
        </div>
    )
}
