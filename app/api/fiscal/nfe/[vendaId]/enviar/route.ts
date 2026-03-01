import { NextRequest, NextResponse } from 'next/server'
import { prisma } from '@/lib/prisma'
import { checkEmissionGate } from '@/src/lib/fiscal/rules'

export async function POST(
    _: NextRequest,
    { params }: { params: Promise<{ vendaId: string }> }
) {
    try {
        const { vendaId } = await params

        const venda = await prisma.venda.findUnique({
            where: { id: vendaId },
            include: { moto: true, cliente: true },
        })

        if (!venda) {
            return NextResponse.json({ error: 'Venda não encontrada' }, { status: 404 })
        }

        const gate = checkEmissionGate({
            status: venda.status,
            moto: { status: venda.moto.status },
            cliente: { cpf: venda.cliente.cpf },
        })

        if (!gate.allowed) {
            return NextResponse.json({ error: gate.reason }, { status: 422 })
        }

        const config = await prisma.fiscalConfig.findFirst()
        if (!config) {
            return NextResponse.json({ error: 'FiscalConfig não cadastrado. Configure primeiro em /api/fiscal/config' }, { status: 400 })
        }

        let nfe = await prisma.nFe.findUnique({ where: { idempotencyKey: vendaId } })

        if (!nfe) {
            nfe = await prisma.nFe.create({
                data: {
                    vendaId,
                    idempotencyKey: vendaId,
                    serie: config.serieNfe,
                    status: 'PENDENTE',
                },
            })
        }

        if (nfe.status === 'AUTORIZADA') {
            return NextResponse.json({
                ok: true,
                message: 'NFe já autorizada',
                nfe: { id: nfe.id, chave: nfe.chave, status: nfe.status },
            })
        }

        const existingJob = await prisma.outboxJob.findFirst({
            where: {
                tipo: 'EMITIR_NFE',
                referenceId: vendaId,
                status: { in: ['PENDING', 'PROCESSING'] },
            },
        })

        if (!existingJob) {
            await prisma.outboxJob.create({
                data: {
                    tipo: 'EMITIR_NFE',
                    referenceId: vendaId,
                    status: 'PENDING',
                },
            })
        }

        return NextResponse.json({
            ok: true,
            message: 'Emissão de NFe enfileirada',
            nfe: { id: nfe.id, status: nfe.status },
        })
    } catch (error: any) {
        console.error('[fiscal/enviar]', error)
        return NextResponse.json({ error: error.message }, { status: 500 })
    }
}
