import { prisma } from '../../lib/prisma'
type PrismaClientInstance = typeof prisma
import { fiscalClient } from '../lib/fiscal/client'
import { checkEmissionGate } from '../lib/fiscal/rules'
import { buildNFePayload } from '../lib/fiscal/payload'
import { saveXml } from '../lib/fiscal/storage'
import { getNextNumber } from '../lib/fiscal/numbering'
import { shouldUseContingencia } from '../lib/fiscal/contingencia'
import { markDone, markFailed } from './claim'

export async function processJob(prismaInstance: PrismaClientInstance, job: any) {
    const { tipo, referenceId, id: jobId, maxAttempts, attempts, payload } = job

    try {
        switch (tipo) {
            case 'EMITIR_NFE':
                await processEmitirNFe(prismaInstance, referenceId, jobId)
                break
            case 'CANCELAR_NFE':
                await processCancelarNFe(prismaInstance, referenceId, jobId, payload)
                break
            case 'TRANSMITIR_CONTINGENCIA':
                await processTransmitirContingencia(prismaInstance, referenceId, jobId)
                break
            case 'ENVIAR_CCE':
                await processEnviarCCe(prismaInstance, referenceId, jobId, payload)
                break
            case 'INUTILIZAR_NUMERACAO':
                await processInutilizarNumeracao(prismaInstance, referenceId, jobId, payload)
                break
            default:
                console.warn(`[worker] Tipo de job desconhecido: ${tipo}`)
                await markFailed(prismaInstance, jobId, `Tipo desconhecido: ${tipo}`, maxAttempts, attempts)
                return
        }
        await markDone(prismaInstance, jobId)
    } catch (err: any) {
        console.error(`[worker] Erro processando job ${jobId}:`, err.message)
        await markFailed(prismaInstance, jobId, err.message, maxAttempts, attempts)
    }
}

async function processEmitirNFe(prismaInstance: PrismaClientInstance, vendaId: string, jobId: string) {
    const nfe = await prismaInstance.nFe.findFirst({ where: { vendaId } })
    if (!nfe) throw new Error(`NFe não encontrada para venda ${vendaId}`)

    if (nfe.status === 'AUTORIZADA') {
        console.log(`[worker] NFe ${nfe.id} já autorizada, ignorando.`)
        return
    }

    const venda = await prismaInstance.venda.findUnique({
        where: { id: vendaId },
        include: { moto: true, cliente: true },
    })
    if (!venda) throw new Error(`Venda ${vendaId} não encontrada`)

    const gate = checkEmissionGate({
        status: venda.status,
        moto: { status: venda.moto.status },
        cliente: { cpf: venda.cliente.cpf },
    })
    if (!gate.allowed) throw new Error(`Gate bloqueou emissão: ${gate.reason}`)

    const config = await prismaInstance.fiscalConfig.findFirst()
    if (!config) throw new Error('FiscalConfig não cadastrado')

    // Verificar contingência
    const { useContingencia, motivo } = await shouldUseContingencia()

    // Obter número sequencial
    const numero = await getNextNumber(prismaInstance, config.serieNfe)

    // Salvar número na NFe antes de enviar
    await prismaInstance.nFe.update({
        where: { id: nfe.id },
        data: { numero, serie: config.serieNfe }
    })

    // Registrar evento de contingência, se ativa
    if (useContingencia) {
        await prismaInstance.nFeEvent.create({
            data: {
                nfeId: nfe.id,
                tipo: 'CONTINGENCIA_ATIVADA',
                payload: JSON.stringify({ motivo })
            }
        })
    }

    const payload = buildNFePayload(
        {
            id: venda.id,
            numero,
            serie: config.serieNfe,
            valor: venda.valor,
            desconto: venda.desconto,
            formaPgto: venda.formaPgto,
            moto: venda.moto,
            cliente: venda.cliente,
            contingencia: useContingencia,
            motivoContingencia: motivo
        },
        config
    )

    await prisma.nFeEvent.create({
        data: { nfeId: nfe.id, tipo: 'ENVIANDO', payload: JSON.stringify(payload) },
    })

    await prisma.nFe.update({
        where: { id: nfe.id },
        data: { status: 'ENVIADA' },
    })

    const result = await fiscalClient.emitir(payload)

    if (!result.ok) {
        await prismaInstance.nFe.update({
            where: { id: nfe.id },
            data: { status: 'REJEITADA', motivoRejeicao: result.error },
        })
        await prismaInstance.nFeEvent.create({
            data: { nfeId: nfe.id, tipo: 'REJEITADA', response: result.error },
        })
        throw new Error(`Fiscal service rejeitou: ${result.error}`)
    }

    const data = result.data as { xml?: string; chave?: string; numero?: number; protocolo?: string } | undefined
    const xmlPath = data?.xml ? saveXml(config.cnpj.replace(/\D/g, ''), venda.id, data.xml) : null

    await prisma.nFe.update({
        where: { id: nfe.id },
        data: {
            status: 'AUTORIZADA',
            chave: data?.chave || null,
            numero: data?.numero || null,
            protocolo: data?.protocolo || null,
            xml: xmlPath,
        },
    })

    await prisma.nFeEvent.create({
        data: {
            nfeId: nfe.id,
            tipo: 'AUTORIZADA',
            response: JSON.stringify(data),
        },
    })

    console.log(`[worker] NFe ${nfe.id} autorizada com sucesso. Chave: ${data?.chave}`)
}

async function processCancelarNFe(
    prismaInstance: PrismaClientInstance,
    vendaId: string,
    jobId: string,
    payload: string
) {
    const { justificativa } = JSON.parse(payload)

    const nfe = await prismaInstance.nFe.findFirst({ where: { vendaId } })
    if (!nfe) throw new Error(`NFe não encontrada para venda ${vendaId}`)

    if (nfe.status !== 'AUTORIZADA') {
        throw new Error(`NFe não está AUTORIZADA (status: ${nfe.status})`)
    }

    if (!nfe.chave) {
        throw new Error('Chave de acesso não encontrada')
    }

    // Registrar evento
    await prismaInstance.nFeEvent.create({
        data: {
            nfeId: nfe.id,
            tipo: 'CANCELANDO',
            payload: JSON.stringify({ justificativa })
        }
    })

    // Chamar fiscal service
    const result = await fiscalClient.cancelar({
        chave: nfe.chave,
        justificativa,
        protocolo: nfe.protocolo || ''
    })

    if (!result.ok) {
        await prismaInstance.nFeEvent.create({
            data: {
                nfeId: nfe.id,
                tipo: 'CANCELAMENTO_REJEITADO',
                response: result.error
            }
        })
        throw new Error(`Cancelamento rejeitado: ${result.error}`)
    }

    // Atualizar NFe
    await prismaInstance.nFe.update({
        where: { id: nfe.id },
        data: {
            status: 'CANCELADA',
            motivoCancelamento: justificativa
        }
    })

    await prismaInstance.nFeEvent.create({
        data: {
            nfeId: nfe.id,
            tipo: 'CANCELADA',
            response: JSON.stringify(result.data)
        }
    })

    console.log(`[worker] NFe ${nfe.id} cancelada com sucesso`)
}

async function processTransmitirContingencia(
    prismaInstance: PrismaClientInstance,
    vendaId: string,
    jobId: string
) {
    const nfe = await prismaInstance.nFe.findFirst({ where: { vendaId } })
    if (!nfe) throw new Error(`NFe não encontrada para venda ${vendaId}`)

    if (nfe.status !== 'AUTORIZADA') {
        throw new Error(`NFe não está AUTORIZADA em contingência (status: ${nfe.status})`)
    }

    if (!nfe.chave) {
        throw new Error('Chave de acesso não encontrada')
    }

    // Registrar evento de transmissão
    await prismaInstance.nFeEvent.create({
        data: {
            nfeId: nfe.id,
            tipo: 'TRANSMITINDO_CONTINGENCIA',
            payload: JSON.stringify({ chave: nfe.chave })
        }
    })

    // Chamar fiscal service para transmitir
    const result = await fiscalClient.emitir({
        chave: nfe.chave,
        retransmitir: true
    })

    if (!result.ok) {
        await prismaInstance.nFeEvent.create({
            data: {
                nfeId: nfe.id,
                tipo: 'TRANSMISSAO_REJEITADA',
                response: result.error
            }
        })
        throw new Error(`Transmissão rejeitada: ${result.error}`)
    }

    const data = result.data as { protocolo?: string } | undefined

    // Atualizar NFe com protocolo de transmissão
    await prismaInstance.nFe.update({
        where: { id: nfe.id },
        data: {
            protocolo: data?.protocolo || nfe.protocolo
        }
    })

    await prismaInstance.nFeEvent.create({
        data: {
            nfeId: nfe.id,
            tipo: 'CONTINGENCIA_TRANSMITIDA',
            response: JSON.stringify(result.data)
        }
    })

    console.log(`[worker] NFe ${nfe.id} transmitida com sucesso após contingência`)
}

async function processEnviarCCe(
    prismaInstance: PrismaClientInstance,
    cceId: string,
    jobId: string,
    payload: string
) {
    const { correcao, sequencia } = JSON.parse(payload)

    const cce = await prismaInstance.cCe.findUnique({
        where: { id: cceId },
        include: { nfe: true }
    })

    if (!cce) throw new Error(`CC-e não encontrada: ${cceId}`)

    if (!cce.nfe.chave) {
        throw new Error('NF-e não possui chave de acesso')
    }

    // Atualizar status
    await prismaInstance.cCe.update({
        where: { id: cceId },
        data: { status: 'ENVIADA' }
    })

    // Chamar fiscal service
    const result = await fiscalClient.enviarCCe({
        chave: cce.nfe.chave,
        correcao,
        sequencia
    })

    if (!result.ok) {
        await prismaInstance.cCe.update({
            where: { id: cceId },
            data: {
                status: 'REJEITADA',
                motivoRejeicao: result.error
            }
        })
        throw new Error(`CC-e rejeitada: ${result.error}`)
    }

    const data = result.data as { protocolo?: string; xml?: string } | undefined

    // Atualizar com protocolo
    await prismaInstance.cCe.update({
        where: { id: cceId },
        data: {
            status: 'PROCESSADA',
            protocolo: data?.protocolo,
            xml: data?.xml
        }
    })

    console.log(`[worker] CC-e ${cceId} processada com sucesso`)
}

async function processInutilizarNumeracao(
    prismaInstance: PrismaClientInstance,
    inutId: string,
    jobId: string,
    payload: string
) {
    const { serie, numeroInicial, numeroFinal, ano, justificativa } = JSON.parse(payload)

    const config = await prismaInstance.fiscalConfig.findFirst()
    if (!config) throw new Error('FiscalConfig não encontrado')

    const result = await fiscalClient.inutilizar({
        cnpj: config.cnpj,
        serie,
        numeroInicial,
        numeroFinal,
        ano,
        justificativa
    })

    if (!result.ok) {
        await prismaInstance.nFeInutilizacao.update({
            where: { id: inutId },
            data: {
                status: 'REJEITADA',
                motivoRejeicao: result.error
            }
        })
        throw new Error(`Inutilização rejeitada: ${result.error}`)
    }

    const data = result.data as { protocolo?: string; xml?: string } | undefined

    await prismaInstance.nFeInutilizacao.update({
        where: { id: inutId },
        data: {
            status: 'PROCESSADA',
            protocolo: data?.protocolo,
            xml: data?.xml
        }
    })

    console.log(`[worker] Inutilização ${inutId} processada com sucesso`)
}
