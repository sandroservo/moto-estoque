"use strict";
var __createBinding = (this && this.__createBinding) || (Object.create ? (function(o, m, k, k2) {
    if (k2 === undefined) k2 = k;
    var desc = Object.getOwnPropertyDescriptor(m, k);
    if (!desc || ("get" in desc ? !m.__esModule : desc.writable || desc.configurable)) {
      desc = { enumerable: true, get: function() { return m[k]; } };
    }
    Object.defineProperty(o, k2, desc);
}) : (function(o, m, k, k2) {
    if (k2 === undefined) k2 = k;
    o[k2] = m[k];
}));
var __setModuleDefault = (this && this.__setModuleDefault) || (Object.create ? (function(o, v) {
    Object.defineProperty(o, "default", { enumerable: true, value: v });
}) : function(o, v) {
    o["default"] = v;
});
var __importStar = (this && this.__importStar) || (function () {
    var ownKeys = function(o) {
        ownKeys = Object.getOwnPropertyNames || function (o) {
            var ar = [];
            for (var k in o) if (Object.prototype.hasOwnProperty.call(o, k)) ar[ar.length] = k;
            return ar;
        };
        return ownKeys(o);
    };
    return function (mod) {
        if (mod && mod.__esModule) return mod;
        var result = {};
        if (mod != null) for (var k = ownKeys(mod), i = 0; i < k.length; i++) if (k[i] !== "default") __createBinding(result, mod, k[i]);
        __setModuleDefault(result, mod);
        return result;
    };
})();
Object.defineProperty(exports, "__esModule", { value: true });
const client_1 = require("@prisma/client");
const env_1 = require("./lib/fiscal/env");
const claim_1 = require("./worker/claim");
const processor_1 = require("./worker/processor");
const crypto = __importStar(require("crypto"));
const prisma = new client_1.PrismaClient();
const WORKER_ID = `worker-${crypto.randomBytes(4).toString('hex')}`;
let running = true;
async function poll() {
    while (running) {
        try {
            const job = await (0, claim_1.claimJob)(prisma, WORKER_ID);
            if (job) {
                console.log(`[${WORKER_ID}] Processando job ${job.id} (${job.tipo})`);
                await (0, processor_1.processJob)(prisma, job);
            }
        }
        catch (err) {
            console.error(`[${WORKER_ID}] Erro no poll:`, err.message);
        }
        await sleep(env_1.FISCAL_ENV.workerPollMs);
    }
}
function sleep(ms) {
    return new Promise(resolve => setTimeout(resolve, ms));
}
function shutdown() {
    console.log(`[${WORKER_ID}] Desligando...`);
    running = false;
    prisma.$disconnect();
    process.exit(0);
}
process.on('SIGINT', shutdown);
process.on('SIGTERM', shutdown);
console.log(`[${WORKER_ID}] Worker fiscal iniciado. Poll: ${env_1.FISCAL_ENV.workerPollMs}ms`);
poll();
