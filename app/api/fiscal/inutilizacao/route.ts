import { NextRequest, NextResponse } from 'next/server'
import { prisma } from '@/lib/prisma'

export async function POST(req: NextRequest) {
    try {
        const { serie, numeroInicial, numeroFinal, justificativa } = await req.json()

        if (!justificativa || justificativa.length < 15) {
            return NextResponse.json(
                { error: 'Justificativa deve ter no mínimo 15 caracteres' },
                { status: 400 }
            )
        }

        if (numeroInicial > numeroFinal) {
            return NextResponse.json(
                { error: 'Número inicial deve ser menor ou igual ao final' },
                { status: 400 }
            )
        }

        const config = await prisma.fiscalConfig.findFirst()
        if (!config) {
            return NextResponse.json(
                { error: 'Configuração fiscal não encontrada' },
                { status: 404 }
            )
        }

        const ano = new Date().getFullYear()

        // Criar inutilização
        const inut = await prisma.nFeInutilizacao.create({
            data: {
                serie,
                numeroInicial,
                numeroFinal,
                ano,
                justificativa,
                status: 'PENDENTE'
            }
        })

        // Criar job
        await prisma.outboxJob.create({
            data: {
                tipo: 'INUTILIZAR_NUMERACAO',
                referenceId: inut.id,
                payload: JSON.stringify({ serie, numeroInicial, numeroFinal, ano, justificativa }),
                status: 'PENDING'
            }
        })

        return NextResponse.json({
            message: 'Inutilização enfileirada',
            inutilizacaoId: inut.id
        })

    } catch (error: any) {
        return NextResponse.json(
            { error: error.message },
            { status: 500 }
        )
    }
}

export async function GET() {
    try {
        const inutilizacoes = await prisma.nFeInutilizacao.findMany({
            orderBy: { createdAt: 'desc' }
        })

        return NextResponse.json(inutilizacoes)

    } catch (error: any) {
        return NextResponse.json(
            { error: error.message },
            { status: 500 }
        )
    }
}
