import { NextRequest, NextResponse } from 'next/server'
import { ativarContingencia } from '@/src/lib/fiscal/contingencia'

export async function POST(req: NextRequest) {
    try {
        const { motivo } = await req.json()

        if (!motivo || motivo.trim().length < 15) {
            return NextResponse.json(
                { error: 'Motivo deve ter no mínimo 15 caracteres' },
                { status: 400 }
            )
        }

        await ativarContingencia(motivo)

        return NextResponse.json({
            message: 'Modo de contingência ativado com sucesso',
            motivo
        })
    } catch (error: any) {
        return NextResponse.json({ error: error.message }, { status: 500 })
    }
}
