export const FISCAL_ENV = {
    serviceUrl: process.env.FISCAL_SERVICE_URL || 'http://localhost:8080',
    apiKey: process.env.FISCAL_API_KEY || '',
    storageRoot: process.env.NFE_STORAGE_ROOT || '/data/nfe',
    workerPollMs: Number(process.env.WORKER_POLL_MS) || 2000,
}
