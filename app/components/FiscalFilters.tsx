'use client'

import { useState, useEffect } from 'react'

interface FiltersState {
    status: string[]
    dataInicio: string
    dataFim: string
    q: string
    numero: string
    chave: string
}

interface FiscalFiltersProps {
    onFilter: (filters: FiltersState) => void
    onClear: () => void
}

const STATUS_OPTIONS = [
    { value: 'PENDENTE', label: 'Pendente', color: 'bg-zinc-700 border-zinc-600' },
    { value: 'ASSINADA', label: 'Assinada', color: 'bg-blue-700 border-blue-600' },
    { value: 'ENVIADA', label: 'Enviada', color: 'bg-yellow-700 border-yellow-600' },
    { value: 'AUTORIZADA', label: 'Autorizada', color: 'bg-green-700 border-green-600' },
    { value: 'REJEITADA', label: 'Rejeitada', color: 'bg-red-700 border-red-600' },
    { value: 'CANCELADA', label: 'Cancelada', color: 'bg-orange-700 border-orange-600' }
]

export function FiscalFilters({ onFilter, onClear }: FiscalFiltersProps) {
    const [filters, setFilters] = useState<FiltersState>({
        status: [],
        dataInicio: '',
        dataFim: '',
        q: '',
        numero: '',
        chave: ''
    })

    const [showFilters, setShowFilters] = useState(false)

    function handleStatusToggle(status: string) {
        setFilters(prev => ({
            ...prev,
            status: prev.status.includes(status)
                ? prev.status.filter(s => s !== status)
                : [...prev.status, status]
        }))
    }

    function handleApply() {
        onFilter(filters)
    }

    function handleClear() {
        setFilters({
            status: [],
            dataInicio: '',
            dataFim: '',
            q: '',
            numero: '',
            chave: ''
        })
        onClear()
    }

    // Auto-apply em mudanças de texto (debounce)
    useEffect(() => {
        const timeout = setTimeout(() => {
            if (filters.q || filters.numero || filters.chave) {
                onFilter(filters)
            }
        }, 500) // 500ms debounce

        return () => clearTimeout(timeout)
    }, [filters.q, filters.numero, filters.chave])

    const hasActiveFilters =
        filters.status.length > 0 ||
        filters.dataInicio ||
        filters.dataFim ||
        filters.q ||
        filters.numero ||
        filters.chave

    return (
        <div className="mb-6 bg-zinc-950 border-2 border-zinc-800 p-4">
            {/* Header */}
            <div className="flex items-center justify-between mb-4">
                <button
                    onClick={() => setShowFilters(!showFilters)}
                    className="flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-white"
                >
                    <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Filtros
                    {hasActiveFilters && (
                        <span className="px-2 py-0.5 bg-red-600 text-white text-[10px] font-bold">
                            {filters.status.length + (filters.dataInicio ? 1 : 0) + (filters.q ? 1 : 0) + (filters.numero ? 1 : 0) + (filters.chave ? 1 : 0)}
                        </span>
                    )}
                </button>

                {hasActiveFilters && (
                    <button
                        onClick={handleClear}
                        className="text-xs text-red-400 hover:text-red-300 uppercase tracking-widest font-bold"
                    >
                        Limpar filtros
                    </button>
                )}
            </div>

            {/* Filtros */}
            {showFilters && (
                <div className="space-y-4">
                    {/* Busca por texto */}
                    <div>
                        <label className="block text-xs font-bold uppercase tracking-widest text-zinc-500 mb-2">Buscar cliente</label>
                        <input
                            type="text"
                            value={filters.q}
                            onChange={(e) => setFilters({ ...filters, q: e.target.value })}
                            placeholder="Nome do cliente..."
                            className="w-full p-2.5 bg-zinc-900 border-2 border-zinc-800 text-white text-sm focus:border-red-700 outline-none"
                        />
                    </div>

                    {/* Busca por número */}
                    <div className="grid grid-cols-2 gap-4">
                        <div>
                            <label className="block text-xs font-bold uppercase tracking-widest text-zinc-500 mb-2">Número da NF-e</label>
                            <input
                                type="number"
                                value={filters.numero}
                                onChange={(e) => setFilters({ ...filters, numero: e.target.value })}
                                placeholder="123"
                                className="w-full p-2.5 bg-zinc-900 border-2 border-zinc-800 text-white text-sm focus:border-red-700 outline-none"
                            />
                        </div>

                        <div>
                            <label className="block text-xs font-bold uppercase tracking-widest text-zinc-500 mb-2">Chave de acesso</label>
                            <input
                                type="text"
                                value={filters.chave}
                                onChange={(e) => setFilters({ ...filters, chave: e.target.value })}
                                placeholder="35260..."
                                className="w-full p-2.5 bg-zinc-900 border-2 border-zinc-800 text-white text-sm focus:border-red-700 outline-none"
                            />
                        </div>
                    </div>

                    {/* Filtro por período */}
                    <div className="grid grid-cols-2 gap-4">
                        <div>
                            <label className="block text-xs font-bold uppercase tracking-widest text-zinc-500 mb-2">Data inicial</label>
                            <input
                                type="date"
                                value={filters.dataInicio}
                                onChange={(e) => setFilters({ ...filters, dataInicio: e.target.value })}
                                className="w-full p-2.5 bg-zinc-900 border-2 border-zinc-800 text-white text-sm focus:border-red-700 outline-none"
                            />
                        </div>

                        <div>
                            <label className="block text-xs font-bold uppercase tracking-widest text-zinc-500 mb-2">Data final</label>
                            <input
                                type="date"
                                value={filters.dataFim}
                                onChange={(e) => setFilters({ ...filters, dataFim: e.target.value })}
                                className="w-full p-2.5 bg-zinc-900 border-2 border-zinc-800 text-white text-sm focus:border-red-700 outline-none"
                            />
                        </div>
                    </div>

                    {/* Filtro por status */}
                    <div>
                        <label className="block text-xs font-bold uppercase tracking-widest text-zinc-500 mb-2">Status (múltipla seleção)</label>
                        <div className="flex flex-wrap gap-2">
                            {STATUS_OPTIONS.map(option => (
                                <button
                                    key={option.value}
                                    onClick={() => handleStatusToggle(option.value)}
                                    className={`px-3 py-1.5 text-xs font-bold uppercase tracking-widest transition-all border-2 ${
                                        filters.status.includes(option.value)
                                            ? `${option.color} text-white`
                                            : 'bg-zinc-900 border-zinc-800 text-zinc-400 hover:border-zinc-700'
                                    }`}
                                >
                                    {option.label}
                                </button>
                            ))}
                        </div>
                    </div>

                    {/* Botão Aplicar */}
                    <button
                        onClick={handleApply}
                        className="w-full px-4 py-2.5 bg-red-700 text-white border-2 border-red-600 hover:bg-red-800 text-xs font-bold uppercase tracking-widest"
                    >
                        Aplicar Filtros
                    </button>
                </div>
            )}
        </div>
    )
}
