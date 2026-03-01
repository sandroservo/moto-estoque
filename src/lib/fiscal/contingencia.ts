import { PrismaClient } from '@prisma/client'

const prisma = new PrismaClient()

/**
 * Verifica se a SEFAZ está online
 */
export async function checkSefazStatus(): Promise<boolean> {
    try {
        // Timeout de 5 segundos
        const controller = new AbortController()
        const timeout = setTimeout(() => controller.abort(), 5000)

        const response = await fetch('https://www.nfe.fazenda.gov.br/portal/disponibilidade.aspx', {
            method: 'HEAD',
            signal: controller.signal
        })

        clearTimeout(timeout)
        return response.ok
    } catch {
        // Se der erro (timeout, network), assumir offline
        return false
    }
}

/**
 * Verifica se deve usar modo contingência
 */
export async function shouldUseContingencia(): Promise<{
    useContingencia: boolean
    motivo?: string
}> {
    // 1. Verificar se modo manual está ativado
    const config = await prisma.fiscalConfig.findFirst()

    if (config?.modoContingencia) {
        return {
            useContingencia: true,
            motivo: config.motivoContingencia || 'Modo contingência ativado manualmente'
        }
    }

    // 2. Verificar status da SEFAZ automaticamente
    const sefazOnline = await checkSefazStatus()

    if (!sefazOnline) {
        return {
            useContingencia: true,
            motivo: 'SEFAZ indisponível'
        }
    }

    return { useContingencia: false }
}

/**
 * Ativa modo contingência
 */
export async function ativarContingencia(motivo: string): Promise<void> {
    await prisma.fiscalConfig.updateMany({
        data: {
            modoContingencia: true,
            motivoContingencia: motivo,
            dataEntradaContingencia: new Date()
        }
    })
}

/**
 * Desativa modo contingência
 */
export async function desativarContingencia(): Promise<void> {
    await prisma.fiscalConfig.updateMany({
        data: {
            modoContingencia: false,
            motivoContingencia: null,
            dataEntradaContingencia: null
        }
    })
}
