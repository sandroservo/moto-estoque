import { NextRequest, NextResponse } from 'next/server'
import { prisma } from '@/lib/prisma'

export async function GET(req: NextRequest) {
  try {
    const { searchParams } = new URL(req.url)
    const status = searchParams.get('status')
    const mes = searchParams.get('mes')

    const where: any = {}
    if (status) where.status = status
    if (mes) {
      const [year, month] = mes.split('-').map(Number)
      where.createdAt = {
        gte: new Date(year, month - 1, 1),
        lt: new Date(year, month, 1),
      }
    }

    const vendas = await prisma.venda.findMany({
      where,
      include: {
        moto: true,
        cliente: true,
        nfe: {
          select: {
            id: true,
            status: true,
            numero: true,
            chave: true,
            serie: true,
            createdAt: true
          }
        }
      },
      orderBy: { createdAt: 'desc' },
    })
    return NextResponse.json(vendas)
  } catch (error) {
    return NextResponse.json({ error: 'Erro ao buscar vendas' }, { status: 500 })
  }
}

export async function POST(req: NextRequest) {
  try {
    const body = await req.json()

    const venda = await prisma.$transaction(async (tx: any) => {
      const v = await tx.venda.create({
        data: body,
        include: { moto: true, cliente: true },
      })
      await tx.moto.update({
        where: { id: body.motoId },
        data: { status: 'VENDIDA' },
      })
      return v
    })

    return NextResponse.json(venda, { status: 201 })
  } catch (error) {
    return NextResponse.json({ error: 'Erro ao registrar venda' }, { status: 500 })
  }
}
