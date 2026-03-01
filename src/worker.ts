import { prisma } from '../lib/prisma'
import { FISCAL_ENV } from './lib/fiscal/env'
import { claimJob } from './worker/claim'
import { processJob } from './worker/processor'
import * as crypto from 'crypto'

const WORKER_ID = `worker-${crypto.randomBytes(4).toString('hex')}`

let running = true

async function poll() {
    while (running) {
        try {
            const job = await claimJob(prisma, WORKER_ID)
            if (job) {
                console.log(`[${WORKER_ID}] Processando job ${job.id} (${job.tipo})`)
                await processJob(prisma, job)
            }
        } catch (err: any) {
            console.error(`[${WORKER_ID}] Erro no poll:`, err.message)
        }

        await sleep(FISCAL_ENV.workerPollMs)
    }
}

function sleep(ms: number) {
    return new Promise(resolve => setTimeout(resolve, ms))
}

function shutdown() {
    console.log(`[${WORKER_ID}] Desligando...`)
    running = false
    prisma.$disconnect()
    process.exit(0)
}

process.on('SIGINT', shutdown)
process.on('SIGTERM', shutdown)

console.log(`[${WORKER_ID}] Worker fiscal iniciado. Poll: ${FISCAL_ENV.workerPollMs}ms`)
poll()
