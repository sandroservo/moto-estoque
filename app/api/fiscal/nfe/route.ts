import { NextRequest, NextResponse } from 'next/server'
import { prisma } from '@/lib/prisma'

export async function GET(req: NextRequest) {
    try {
        const searchParams = req.nextUrl.searchParams

        // Filtros
        const status = searchParams.get('status')?.split(',').filter(Boolean) || []
        const dataInicio = searchParams.get('dataInicio')
        const dataFim = searchParams.get('dataFim')
        const q = searchParams.get('q') // busca texto
        const numero = searchParams.get('numero')
        const chave = searchParams.get('chave')

        // Build where clause
        const where: any = {}

        // Filtro por status (multi-select)
        if (status.length > 0) {
            where.status = { in: status as any }
        }

        // Filtro por período
        if (dataInicio || dataFim) {
            where.createdAt = {}
            if (dataInicio) {
                where.createdAt.gte = new Date(dataInicio)
            }
            if (dataFim) {
                const fim = new Date(dataFim)
                fim.setHours(23, 59, 59, 999) // Incluir dia inteiro
                where.createdAt.lte = fim
            }
        }

        // Busca por número
        if (numero) {
            where.numero = parseInt(numero)
        }

        // Busca por chave (parcial)
        if (chave) {
            where.chave = {
                contains: chave,
                mode: 'insensitive'
            }
        }

        // Busca por texto (nome do cliente)
        if (q) {
            where.venda = {
                cliente: {
                    nome: {
                        contains: q,
                        mode: 'insensitive'
                    }
                }
            }
        }

        const nfes = await prisma.nFe.findMany({
            where,
            orderBy: { createdAt: 'desc' },
            include: {
                venda: {
                    include: {
                        moto: { select: { marca: true, modelo: true, ano: true, chassi: true } },
                        cliente: { select: { nome: true, cpf: true } },
                    },
                },
                events: { orderBy: { createdAt: 'desc' }, take: 3 },
            },
        })

        return NextResponse.json(nfes)
    } catch (error: any) {
        return NextResponse.json({ error: error.message }, { status: 500 })
    }
}
