"use strict";
Object.defineProperty(exports, "__esModule", { value: true });
exports.getNextNumber = getNextNumber;
exports.getCurrentNumber = getCurrentNumber;
exports.getNextNumberPreview = getNextNumberPreview;
exports.initCounter = initCounter;
/**
 * Obtém o próximo número sequencial para uma série de NF-e
 * Usa transação para garantir atomicidade e evitar duplicação
 * Thread-safe: múltiplos workers podem chamar simultaneamente
 */
async function getNextNumber(prisma, serie) {
    return await prisma.$transaction(async (tx) => {
        // Busca ou cria o contador para a série
        let counter = await tx.nFeCounter.findUnique({ where: { serie } });
        if (!counter) {
            counter = await tx.nFeCounter.create({
                data: { serie, ultimoNumero: 0 }
            });
        }
        // Incrementa e retorna
        const proximoNumero = counter.ultimoNumero + 1;
        await tx.nFeCounter.update({
            where: { serie },
            data: { ultimoNumero: proximoNumero }
        });
        return proximoNumero;
    });
}
/**
 * Retorna o último número emitido para uma série
 */
async function getCurrentNumber(prisma, serie) {
    const counter = await prisma.nFeCounter.findUnique({ where: { serie } });
    return counter?.ultimoNumero || 0;
}
/**
 * Retorna o próximo número que será emitido (sem incrementar)
 */
async function getNextNumberPreview(prisma, serie) {
    const current = await getCurrentNumber(prisma, serie);
    return current + 1;
}
/**
 * Inicializa contador para uma série (usado no seed)
 */
async function initCounter(prisma, serie, ultimoNumero = 0) {
    await prisma.nFeCounter.upsert({
        where: { serie },
        update: {},
        create: { serie, ultimoNumero }
    });
}
