import { NextRequest, NextResponse } from 'next/server'
import { prisma } from '@/lib/prisma'

export async function GET(_: NextRequest, { params }: { params: Promise<{ id: string }> }) {
  try {
    const { id } = await params
    const cliente = await prisma.cliente.findUnique({
      where: { id },
      include: { vendas: { include: { moto: true } } }
    })
    if (!cliente) return NextResponse.json({ error: 'Cliente não encontrado' }, { status: 404 })
    return NextResponse.json(cliente)
  } catch (error) {
    return NextResponse.json({ error: 'Erro ao buscar cliente' }, { status: 500 })
  }
}

export async function PUT(req: NextRequest, { params }: { params: Promise<{ id: string }> }) {
  try {
    const { id } = await params
    const body = await req.json()

    const allowed = [
      'nome', 'cpf', 'telefone', 'email', 'endereco', 'cep', 'uf', 'municipio',
      'bairro', 'logradouro', 'numero', 'tipoPessoa', 'rg', 'orgaoEmissor',
      'dataNascimento', 'genero', 'profissao', 'estadoCivil', 'inscricaoEstadual'
    ]
    const data: Record<string, any> = {}
    for (const key of allowed) {
      if (key in body) data[key] = body[key]
    }

    const cliente = await prisma.cliente.update({ where: { id }, data })
    return NextResponse.json(cliente)
  } catch (error: any) {
    console.error('[PUT /api/clientes]', error.message)
    if (error.code === 'P2002') {
      return NextResponse.json({ error: 'CPF já cadastrado' }, { status: 400 })
    }
    return NextResponse.json({ error: 'Erro ao atualizar cliente' }, { status: 500 })
  }
}

export async function DELETE(_: NextRequest, { params }: { params: Promise<{ id: string }> }) {
  try {
    const { id } = await params
    await prisma.cliente.delete({ where: { id } })
    return NextResponse.json({ success: true })
  } catch (error) {
    return NextResponse.json({ error: 'Erro ao deletar cliente' }, { status: 500 })
  }
}
