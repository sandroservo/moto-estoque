import { NextRequest, NextResponse } from 'next/server'
import { prisma } from '@/lib/prisma'

export async function GET(
    _: NextRequest,
    { params }: { params: Promise<{ vendaId: string }> }
) {
    try {
        const { vendaId } = await params

        const nfe = await prisma.nFe.findFirst({
            where: { vendaId },
            include: {
                venda: {
                    include: {
                        moto: true,
                        cliente: true,
                    },
                },
                events: { orderBy: { createdAt: 'desc' } },
            },
        })

        if (!nfe) {
            return NextResponse.json({ error: 'NFe não encontrada' }, { status: 404 })
        }

        return NextResponse.json(nfe)
    } catch (error: any) {
        return NextResponse.json({ error: error.message }, { status: 500 })
    }
}
