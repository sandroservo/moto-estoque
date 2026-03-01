import { NextRequest, NextResponse } from 'next/server'
import { prisma } from '@/lib/prisma'
import { fiscalClient } from '@/src/lib/fiscal/client'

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
            return NextResponse.json(
                { error: 'NF-e não encontrada' },
                { status: 404 }
            )
        }

        if (!nfe.chave) {
            return NextResponse.json(
                { error: 'NF-e não possui chave de acesso' },
                { status: 400 }
            )
        }

        // Consultar SEFAZ
        const result = await fiscalClient.consultar(nfe.chave)

        if (!result.ok) {
            return NextResponse.json(
                { error: result.error },
                { status: 500 }
            )
        }

        // Registrar evento de consulta
        await prisma.nFeEvent.create({
            data: {
                nfeId: nfe.id,
                tipo: 'CONSULTA_SEFAZ',
                response: JSON.stringify(result.data)
            }
        })

        return NextResponse.json(result.data)

    } catch (error: any) {
        return NextResponse.json(
            { error: error.message },
            { status: 500 }
        )
    }
}
