import { NextRequest, NextResponse } from 'next/server'
import { prisma } from '@/lib/prisma'

export async function GET(_: NextRequest, { params }: { params: Promise<{ id: string }> }) {
  try {
    const { id } = await params
    const moto = await prisma.moto.findUnique({ where: { id }, include: { vendas: true } })
    if (!moto) return NextResponse.json({ error: 'Moto não encontrada' }, { status: 404 })
    return NextResponse.json(moto)
  } catch (error) {
    return NextResponse.json({ error: 'Erro ao buscar moto' }, { status: 500 })
  }
}

export async function PUT(req: NextRequest, { params }: { params: Promise<{ id: string }> }) {
  try {
    const { id } = await params
    const body = await req.json()
    const moto = await prisma.moto.update({ where: { id }, data: body })
    return NextResponse.json(moto)
  } catch (error) {
    return NextResponse.json({ error: 'Erro ao atualizar moto' }, { status: 500 })
  }
}

export async function DELETE(_: NextRequest, { params }: { params: Promise<{ id: string }> }) {
  try {
    const { id } = await params
    await prisma.moto.delete({ where: { id } })
    return NextResponse.json({ success: true })
  } catch (error) {
    return NextResponse.json({ error: 'Erro ao deletar moto' }, { status: 500 })
  }
}
