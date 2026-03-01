import { NextRequest, NextResponse } from 'next/server'
import { desativarContingencia } from '@/src/lib/fiscal/contingencia'

export async function POST(req: NextRequest) {
    try {
        await desativarContingencia()

        return NextResponse.json({
            message: 'Modo de contingência desativado com sucesso'
        })
    } catch (error: any) {
        return NextResponse.json({ error: error.message }, { status: 500 })
    }
}
