import { NextRequest, NextResponse } from 'next/server'
import { prisma } from '@/lib/prisma'
import { checkSefazStatus } from '@/src/lib/fiscal/contingencia'

export async function GET(req: NextRequest) {
    try {
        const config = await prisma.fiscalConfig.findFirst()

        if (!config) {
            return NextResponse.json({ error: 'FiscalConfig não encontrado' }, { status: 404 })
        }

        const sefazOnline = await checkSefazStatus()

        return NextResponse.json({
            modoContingencia: config.modoContingencia,
            motivoContingencia: config.motivoContingencia,
            dataEntradaContingencia: config.dataEntradaContingencia,
            sefazOnline
        })
    } catch (error: any) {
        return NextResponse.json({ error: error.message }, { status: 500 })
    }
}
