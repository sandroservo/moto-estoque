import { NextRequest, NextResponse } from 'next/server'
import { prisma } from '@/lib/prisma'

export async function GET(req: NextRequest) {
  try {
    const { searchParams } = new URL(req.url)
    const status = searchParams.get('status')
    const search = searchParams.get('search')

    const where: any = {}
    if (status) where.status = status
    if (search) {
      where.OR = [
        { marca: { contains: search, mode: 'insensitive' } },
        { modelo: { contains: search, mode: 'insensitive' } },
        { chassi: { contains: search, mode: 'insensitive' } },
      ]
    }

    const motos = await prisma.moto.findMany({
      where,
      orderBy: { createdAt: 'desc' },
    })
    return NextResponse.json(motos)
  } catch (error) {
    return NextResponse.json({ error: 'Erro ao buscar motos' }, { status: 500 })
  }
}

export async function POST(req: NextRequest) {
  try {
    const body = await req.json()
    const moto = await prisma.moto.create({ data: body })
    return NextResponse.json(moto, { status: 201 })
  } catch (error: any) {
    if (error.code === 'P2002') {
      return NextResponse.json({ error: 'Chassi já cadastrado' }, { status: 400 })
    }
    return NextResponse.json({ error: 'Erro ao criar moto' }, { status: 500 })
  }
}
