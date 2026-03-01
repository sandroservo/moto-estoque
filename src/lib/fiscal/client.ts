import { FISCAL_ENV } from './env'

interface FiscalResponse<T = any> {
    ok: boolean
    data?: T
    error?: string
}

async function request<T>(method: string, path: string, body?: any): Promise<FiscalResponse<T>> {
    const url = `${FISCAL_ENV.serviceUrl}${path}`
    const headers: Record<string, string> = {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${FISCAL_ENV.apiKey}`,
    }

    try {
        const res = await fetch(url, {
            method,
            headers,
            body: body ? JSON.stringify(body) : undefined,
        })

        const json: any = await res.json()
        if (!res.ok) {
            return { ok: false, error: json.error || `HTTP ${res.status}` }
        }
        return { ok: true, data: json as T }
    } catch (err: any) {
        return { ok: false, error: err.message || 'Fiscal service unreachable' }
    }
}

export const fiscalClient = {
    emitir: (payload: any) => request('POST', '/v1/nfe/emitir', payload),
    cancelar: (payload: { chave: string; justificativa: string; protocolo: string }) =>
        request('POST', '/v1/nfe/cancelar', payload),
    enviarCCe: (payload: { chave: string; correcao: string; sequencia: number }) =>
        request('POST', '/v1/nfe/cce', payload),
    inutilizar: (payload: { cnpj: string; serie: number; numeroInicial: number; numeroFinal: number; ano: number; justificativa: string }) =>
        request('POST', '/v1/nfe/inutilizar', payload),
    consultar: (chave: string) => request('POST', '/v1/nfe/consultar', { chave }),
    status: (ref: string) => request('GET', `/v1/nfe/${ref}/status`),
    xml: (ref: string) => request('GET', `/v1/nfe/${ref}/xml`),
    danfe: (ref: string) => request('GET', `/v1/nfe/${ref}/danfe`),
}
