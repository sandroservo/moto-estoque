import { NextResponse } from 'next/server'
import { prisma } from '@/lib/prisma'

export async function GET() {
  try {
    const now = new Date()
    const inicioMes = new Date(now.getFullYear(), now.getMonth(), 1)
    const mesAnterior = new Date(now.getFullYear(), now.getMonth() - 1, 1)
    const fimMesAnterior = new Date(now.getFullYear(), now.getMonth(), 0)

    const [
      totalMotos,
      disponivel,
      vendida,
      reservada,
      vendasMes,
      vendasMesAnterior,
      totalClientes,
      ultimasVendas,
    ] = await Promise.all([
      prisma.moto.count(),
      prisma.moto.count({ where: { status: 'DISPONIVEL' } }),
      prisma.moto.count({ where: { status: 'VENDIDA' } }),
      prisma.moto.count({ where: { status: 'RESERVADA' } }),
      prisma.venda.aggregate({
        where: { createdAt: { gte: inicioMes }, status: 'CONCLUIDA' },
        _sum: { valor: true },
        _count: true,
      }),
      prisma.venda.aggregate({
        where: { createdAt: { gte: mesAnterior, lte: fimMesAnterior }, status: 'CONCLUIDA' },
        _sum: { valor: true },
        _count: true,
      }),
      prisma.cliente.count(),
      prisma.venda.findMany({
        take: 5,
        orderBy: { createdAt: 'desc' },
        include: { moto: true, cliente: true },
      }),
    ])

    const receitaMes = vendasMes._sum.valor || 0
    const receitaMesAnterior = vendasMesAnterior._sum.valor || 0
    const crescimento = receitaMesAnterior > 0 
      ? ((receitaMes - receitaMesAnterior) / receitaMesAnterior) * 100 
      : 0

    return NextResponse.json({
      estoque: { total: totalMotos, disponivel, vendida, reservada },
      vendas: {
        qtdMes: vendasMes._count,
        receitaMes,
        crescimento: crescimento.toFixed(1),
        qtdMesAnterior: vendasMesAnterior._count,
      },
      totalClientes,
      ultimasVendas,
    })
  } catch (error) {
    return NextResponse.json({ error: 'Erro ao buscar dashboard' }, { status: 500 })
  }
}
