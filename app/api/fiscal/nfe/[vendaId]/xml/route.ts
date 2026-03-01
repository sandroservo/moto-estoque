import { NextRequest, NextResponse } from 'next/server'
import { prisma } from '@/lib/prisma'
import { FISCAL_ENV } from '@/src/lib/fiscal/env'
import * as fs from 'fs'
import * as path from 'path'

export async function GET(
  _: NextRequest,
  { params }: { params: Promise<{ vendaId: string }> }
) {
  try {
    const { vendaId } = await params

    const nfe = await prisma.nFe.findUnique({
      where: { vendaId },
      include: { venda: true }
    })

    if (!nfe) {
      return NextResponse.json({ error: 'NF-e não encontrada' }, { status: 404 })
    }

    if (!nfe.xml) {
      return NextResponse.json({ error: 'XML não disponível' }, { status: 404 })
    }

    // Path: /data/nfe/{cnpj}/{yyyy}/{mm}/{vendaId}/nfe.xml
    const xmlPath = path.join(FISCAL_ENV.storageRoot, nfe.xml)

    if (!fs.existsSync(xmlPath)) {
      return NextResponse.json({ error: 'Arquivo XML não encontrado no servidor' }, { status: 404 })
    }

    const xmlContent = fs.readFileSync(xmlPath, 'utf-8')
    const filename = `NFe-${nfe.numero || nfe.id}.xml`

    return new NextResponse(xmlContent, {
      status: 200,
      headers: {
        'Content-Type': 'application/xml',
        'Content-Disposition': `attachment; filename="${filename}"`,
      },
    })
  } catch (error: any) {
    console.error('[xml/download]', error)
    return NextResponse.json({ error: error.message }, { status: 500 })
  }
}
