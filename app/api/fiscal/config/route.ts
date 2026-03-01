import { NextRequest, NextResponse } from 'next/server'
import { prisma } from '@/lib/prisma'

export async function GET() {
    try {
        const config = await prisma.fiscalConfig.findFirst()
        return NextResponse.json({ ok: true, data: config })
    } catch (error: any) {
        return NextResponse.json({ error: error.message }, { status: 500 })
    }
}

export async function PUT(req: NextRequest) {
    try {
        const body = await req.json()

        const { cnpj, razaoSocial, uf, ambiente, serieNfe } = body
        if (!cnpj || !razaoSocial) {
            return NextResponse.json({ error: 'cnpj e razaoSocial são obrigatórios' }, { status: 400 })
        }
        if (ambiente && !['HOMOLOGACAO', 'PRODUCAO'].includes(ambiente)) {
            return NextResponse.json({ error: 'ambiente deve ser HOMOLOGACAO ou PRODUCAO' }, { status: 400 })
        }

        const existing = await prisma.fiscalConfig.findFirst()

        let config
        if (existing) {
            config = await prisma.fiscalConfig.update({
                where: { id: existing.id },
                data: body,
            })
        } else {
            config = await prisma.fiscalConfig.create({ data: body })
        }

        return NextResponse.json({ ok: true, data: config })
    } catch (error: any) {
        return NextResponse.json({ error: error.message }, { status: 500 })
    }
}
