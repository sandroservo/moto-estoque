interface VendaForGate {
    status: string
    moto: { status: string }
    cliente: { cpf: string }
}

interface GateResult {
    allowed: boolean
    reason?: string
}

function isValidCPF(cpf: string): boolean {
    const cleaned = cpf.replace(/\D/g, '')
    if (cleaned.length !== 11) return false
    if (/^(\d)\1+$/.test(cleaned)) return false

    let sum = 0
    for (let i = 0; i < 9; i++) sum += Number(cleaned[i]) * (10 - i)
    let rest = (sum * 10) % 11
    if (rest === 10) rest = 0
    if (rest !== Number(cleaned[9])) return false

    sum = 0
    for (let i = 0; i < 10; i++) sum += Number(cleaned[i]) * (11 - i)
    rest = (sum * 10) % 11
    if (rest === 10) rest = 0
    if (rest !== Number(cleaned[10])) return false

    return true
}

export function checkEmissionGate(venda: VendaForGate): GateResult {
    if (venda.status !== 'CONCLUIDA') {
        return { allowed: false, reason: `Venda deve estar CONCLUIDA (atual: ${venda.status})` }
    }

    const motoStatus = venda.moto?.status
    if (motoStatus !== 'RESERVADA' && motoStatus !== 'VENDIDA') {
        return { allowed: false, reason: `Moto deve estar RESERVADA ou VENDIDA (atual: ${motoStatus})` }
    }

    if (!isValidCPF(venda.cliente?.cpf || '')) {
        return { allowed: false, reason: 'CPF do cliente inválido' }
    }

    return { allowed: true }
}

interface NFeForCancelamento {
    status: string
    dataAutorizacao: Date | null
}

export function checkCancelamentoGate(nfe: NFeForCancelamento): GateResult {
    // 1. Apenas NF-e AUTORIZADA pode ser cancelada
    if (nfe.status !== 'AUTORIZADA') {
        return {
            allowed: false,
            reason: 'Apenas NF-e AUTORIZADA pode ser cancelada'
        }
    }

    // 2. Validar prazo de 24h
    if (!nfe.dataAutorizacao) {
        return {
            allowed: false,
            reason: 'Data de autorização não encontrada'
        }
    }

    const now = new Date()
    const diff = now.getTime() - nfe.dataAutorizacao.getTime()
    const hoursElapsed = diff / (1000 * 60 * 60)

    if (hoursElapsed > 24) {
        return {
            allowed: false,
            reason: `Prazo expirado. Cancelamento permitido apenas em até 24h (${hoursElapsed.toFixed(1)}h decorridas)`
        }
    }

    return { allowed: true }
}
