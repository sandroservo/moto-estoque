'use client'
import { Input } from './ui/input'
import { Select } from './ui/select'

export function FiscalFilters() {
    return (
        <div className="flex gap-4 mb-4">
            <Input placeholder="Buscar por cliente, CPF, chassi..." className="max-w-xs" />
            <Select
                defaultValue="all"
                options={[
                    { value: 'all', label: 'Todos' },
                    { value: 'AUTORIZADA', label: 'Autorizadas' },
                    { value: 'REJEITADA', label: 'Rejeitas' },
                    { value: 'PENDENTE', label: 'Pendentes' }
                ]}
            />
        </div>
    )
}
