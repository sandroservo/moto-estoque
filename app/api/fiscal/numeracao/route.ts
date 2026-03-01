import { NextResponse } from 'next/server'
import { prisma } from '@/lib/prisma'
import { getCurrentNumber, getNextNumberPreview } from '@/src/lib/fiscal/numbering'

export async function GET() {
  try {
    const config = await prisma.fiscalConfig.findFirst()
    if (!config) {
      return NextResponse.json({ error: 'Configuração fiscal não encontrada' }, { status: 404 })
    }

    const ultimoNumero = await getCurrentNumber(prisma, config.serieNfe)
    const proximoNumero = await getNextNumberPreview(prisma, config.serieNfe)

    return NextResponse.json({
      serie: config.serieNfe,
      ultimoNumero,
      proximoNumero,
    })
  } catch (error: any) {
    console.error('[fiscal/numeracao]', error)
    return NextResponse.json({ error: error.message }, { status: 500 })
  }
}
