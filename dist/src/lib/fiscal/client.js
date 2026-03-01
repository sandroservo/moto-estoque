"use strict";
Object.defineProperty(exports, "__esModule", { value: true });
exports.fiscalClient = void 0;
const env_1 = require("./env");
async function request(method, path, body) {
    const url = `${env_1.FISCAL_ENV.serviceUrl}${path}`;
    const headers = {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${env_1.FISCAL_ENV.apiKey}`,
    };
    try {
        const res = await fetch(url, {
            method,
            headers,
            body: body ? JSON.stringify(body) : undefined,
        });
        const json = await res.json();
        if (!res.ok) {
            return { ok: false, error: json.error || `HTTP ${res.status}` };
        }
        return { ok: true, data: json };
    }
    catch (err) {
        return { ok: false, error: err.message || 'Fiscal service unreachable' };
    }
}
exports.fiscalClient = {
    emitir: (payload) => request('POST', '/v1/nfe/emitir', payload),
    cancelar: (payload) => request('POST', '/v1/nfe/cancelar', payload),
    status: (ref) => request('GET', `/v1/nfe/${ref}/status`),
    xml: (ref) => request('GET', `/v1/nfe/${ref}/xml`),
    danfe: (ref) => request('GET', `/v1/nfe/${ref}/danfe`),
};
