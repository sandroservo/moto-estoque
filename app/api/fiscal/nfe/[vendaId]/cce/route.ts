import { NextRequest, NextResponse } from 'next/server'
import { prisma } from '@/lib/prisma'

export async function POST(
    req: NextRequest,
    { params }: { params: Promise<{ vendaId: string }> }
) {
    try {
        const { vendaId } = await params
        const { correcao } = await req.json()

        if (!correcao || correcao.length < 15) {
            return NextResponse.json(
                { error: 'Correção deve ter no mínimo 15 caracteres' },
                { status: 400 }
            )
        }

        const nfe = await prisma.nFe.findFirst({
            where: { vendaId },
            include: { cces: true }
        })

        if (!nfe) {
            return NextResponse.json(
                { error: 'NF-e não encontrada' },
                { status: 404 }
            )
        }

        if (nfe.status !== 'AUTORIZADA') {
            return NextResponse.json(
                { error: 'Apenas NF-e AUTORIZADA pode receber CC-e' },
                { status: 400 }
            )
        }

        if (nfe.cces.length >= 20) {
            return NextResponse.json(
                { error: 'Limite de 20 CC-es por NF-e atingido' },
                { status: 400 }
            )
        }

        const sequencia = nfe.cces.length + 1

        // Criar CC-e
        const cce = await prisma.cCe.create({
            data: {
                nfeId: nfe.id,
                sequencia,
                correcao,
                status: 'PENDENTE'
            }
        })

        // Criar job para processar
        await prisma.outboxJob.create({
            data: {
                tipo: 'ENVIAR_CCE',
                referenceId: cce.id,
                payload: JSON.stringify({ correcao, sequencia }),
                status: 'PENDING'
            }
        })

        return NextResponse.json({
            message: 'CC-e enfileirada para envio',
            cceId: cce.id,
            sequencia
        })

    } catch (error: any) {
        return NextResponse.json(
            { error: error.message },
            { status: 500 }
        )
    }
}

// Listar CC-es de uma NF-e
export async function GET(
    req: NextRequest,
    { params }: { params: Promise<{ vendaId: string }> }
) {
    try {
        const { vendaId } = await params
        const nfe = await prisma.nFe.findFirst({
            where: { vendaId },
            include: {
                cces: {
                    orderBy: { sequencia: 'asc' }
                }
            }
        })

        if (!nfe) {
            return NextResponse.json(
                { error: 'NF-e não encontrada' },
                { status: 404 }
            )
        }

        return NextResponse.json(nfe.cces)

    } catch (error: any) {
        return NextResponse.json(
            { error: error.message },
            { status: 500 }
        )
    }
}
