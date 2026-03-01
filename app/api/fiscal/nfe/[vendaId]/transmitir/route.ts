import { NextRequest, NextResponse } from 'next/server'
import { prisma } from '@/lib/prisma'

export async function POST(
    req: NextRequest,
    { params }: { params: Promise<{ vendaId: string }> }
) {
    try {
        const { vendaId } = await params

        const nfe = await prisma.nFe.findFirst({
            where: { vendaId }
        })

        if (!nfe) {
            return NextResponse.json({ error: 'NFe não encontrada' }, { status: 404 })
        }

        if (nfe.status !== 'AUTORIZADA') {
            return NextResponse.json(
                { error: 'Somente NFes autorizadas em contingência podem ser transmitidas' },
                { status: 400 }
            )
        }

        // Enfileirar job de transmissão
        await prisma.outboxJob.create({
            data: {
                tipo: 'TRANSMITIR_CONTINGENCIA',
                referenceId: nfe.vendaId,
                status: 'PENDING'
            }
        })

        return NextResponse.json({ message: 'NFe enfileirada para transmissão' })
    } catch (error: any) {
        return NextResponse.json({ error: error.message }, { status: 500 })
    }
}
