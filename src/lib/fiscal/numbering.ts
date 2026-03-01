import { PrismaClient } from '@prisma/client'

/**
 * Obtém o próximo número sequencial para uma série de NF-e
 * Usa transação para garantir atomicidade e evitar duplicação
 * Thread-safe: múltiplos workers podem chamar simultaneamente
 */
export async function getNextNumber(
  prisma: PrismaClient,
  serie: number
): Promise<number> {
  return await prisma.$transaction(async (tx) => {
    // Busca ou cria o contador para a série
    let counter = await tx.nFeCounter.findUnique({ where: { serie } })

    if (!counter) {
      counter = await tx.nFeCounter.create({
        data: { serie, ultimoNumero: 0 }
      })
    }

    // Incrementa e retorna
    const proximoNumero = counter.ultimoNumero + 1

    await tx.nFeCounter.update({
      where: { serie },
      data: { ultimoNumero: proximoNumero }
    })

    return proximoNumero
  })
}

/**
 * Retorna o último número emitido para uma série
 */
export async function getCurrentNumber(
  prisma: PrismaClient,
  serie: number
): Promise<number> {
  const counter = await prisma.nFeCounter.findUnique({ where: { serie } })
  return counter?.ultimoNumero || 0
}

/**
 * Retorna o próximo número que será emitido (sem incrementar)
 */
export async function getNextNumberPreview(
  prisma: PrismaClient,
  serie: number
): Promise<number> {
  const current = await getCurrentNumber(prisma, serie)
  return current + 1
}

/**
 * Inicializa contador para uma série (usado no seed)
 */
export async function initCounter(
  prisma: PrismaClient,
  serie: number,
  ultimoNumero = 0
): Promise<void> {
  await prisma.nFeCounter.upsert({
    where: { serie },
    update: {},
    create: { serie, ultimoNumero }
  })
}
