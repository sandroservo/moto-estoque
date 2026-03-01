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
      where: { vendaId }
    })

    if (!nfe) {
      return NextResponse.json({ error: 'NF-e não encontrada' }, { status: 404 })
    }

    if (!nfe.xml) {
      return NextResponse.json({ error: 'NF-e ainda não autorizada' }, { status: 404 })
    }

    // Path: /data/nfe/{cnpj}/{yyyy}/{mm}/{vendaId}/danfe.pdf
    const danfePath = path.join(
      FISCAL_ENV.storageRoot,
      nfe.xml.replace('nfe.xml', 'danfe.pdf')
    )

    if (!fs.existsSync(danfePath)) {
      return NextResponse.json({ error: 'DANFE não disponível' }, { status: 404 })
    }

    const pdfBuffer = fs.readFileSync(danfePath)
    const filename = `DANFE-${nfe.numero || nfe.id}.pdf`

    return new NextResponse(pdfBuffer, {
      status: 200,
      headers: {
        'Content-Type': 'application/pdf',
        'Content-Disposition': `attachment; filename="${filename}"`,
      },
    })
  } catch (error: any) {
    console.error('[danfe/download]', error)
    return NextResponse.json({ error: error.message }, { status: 500 })
  }
}
