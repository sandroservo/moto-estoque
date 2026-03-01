import { NextRequest, NextResponse } from 'next/server'
import { prisma } from '@/lib/prisma'

export async function GET(_: NextRequest, { params }: { params: Promise<{ id: string }> }) {
  try {
    const { id } = await params
    const venda = await prisma.venda.findUnique({
      where: { id },
      include: { moto: true, cliente: true }
    })
    if (!venda) return NextResponse.json({ error: 'Venda não encontrada' }, { status: 404 })
    return NextResponse.json(venda)
  } catch (error) {
    return NextResponse.json({ error: 'Erro ao buscar venda' }, { status: 500 })
  }
}

export async function PUT(req: NextRequest, { params }: { params: Promise<{ id: string }> }) {
  try {
    const { id } = await params
    const body = await req.json()
    const venda = await prisma.venda.update({
      where: { id },
      data: body,
      include: { moto: true, cliente: true }
    })
    return NextResponse.json(venda)
  } catch (error) {
    return NextResponse.json({ error: 'Erro ao atualizar venda' }, { status: 500 })
  }
}
