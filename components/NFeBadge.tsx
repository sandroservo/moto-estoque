import { Badge } from './ui/badge'

export function NFeBadge({ status }: { status?: string }) {
    if (!status) return null

    // Mapeamos os status da NFe para as variantes internas do Badge 
    // que o projeto já usa, ou passamos o próprio status e o Badge que se vire
    return <Badge label={status} variant={status} />
}
