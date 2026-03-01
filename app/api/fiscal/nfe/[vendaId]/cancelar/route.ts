import { NextRequest, NextResponse } from 'next/server'
import { prisma } from '@/lib/prisma'
import { checkCancelamentoGate } from '@/src/lib/fiscal/rules'

export async function POST(
    req: NextRequest,
    { params }: { params: Promise<{ vendaId: string }> }
) {
    try {
        const { vendaId } = await params
        const { justificativa } = await req.json()

        if (!justificativa || justificativa.length < 15) {
            return NextResponse.json(
                { error: 'Justificativa deve ter no mínimo 15 caracteres' },
                { status: 400 }
            )
        }

        const nfe = await prisma.nFe.findFirst({
            where: { vendaId }
        })

        if (!nfe) {
            return NextResponse.json(
                { error: 'NF-e não encontrada' },
                { status: 404 }
            )
        }

        // Validar regras de cancelamento
        const gate = checkCancelamentoGate({
            status: nfe.status,
            dataAutorizacao: nfe.updatedAt // usando updatedAt como proxy da data de autorização
        })

        if (!gate.allowed) {
            return NextResponse.json(
                { error: gate.reason },
                { status: 400 }
            )
        }

        // Criar job de cancelamento
        const job = await prisma.outboxJob.create({
            data: {
                tipo: 'CANCELAR_NFE',
                referenceId: vendaId,
                payload: JSON.stringify({ justificativa }),
                status: 'PENDING'
            }
        })

        return NextResponse.json({
            message: 'Cancelamento enfileirado',
            jobId: job.id
        })

    } catch (error: any) {
        return NextResponse.json(
            { error: error.message },
            { status: 500 }
        )
    }
}
