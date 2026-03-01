import { prisma } from '../../lib/prisma'
type PrismaClientInstance = typeof prisma

const LOCK_TTL_MS = 60_000

export async function claimJob(prismaInstance: PrismaClientInstance, workerId: string) {
    const now = new Date()
    const staleBefore = new Date(now.getTime() - LOCK_TTL_MS)

    const jobs = await prismaInstance.outboxJob.findMany({
        where: {
            OR: [
                { status: 'PENDING' },
                { status: 'PROCESSING', lockedAt: { lt: staleBefore } },
            ],
            attempts: { lt: prismaInstance.outboxJob.fields.maxAttempts as any },
        },
        orderBy: { createdAt: 'asc' },
        take: 1,
    })

    if (jobs.length === 0) return null

    const job = jobs[0]

    const updated = await prismaInstance.outboxJob.updateMany({
        where: {
            id: job.id,
            status: job.status,
            lockedAt: job.lockedAt,
        },
        data: {
            status: 'PROCESSING',
            lockedAt: now,
            lockedBy: workerId,
            attempts: { increment: 1 },
        },
    })

    if (updated.count === 0) return null

    return prismaInstance.outboxJob.findUnique({ where: { id: job.id } })
}

export async function markDone(prismaInstance: PrismaClientInstance, jobId: string) {
    await prismaInstance.outboxJob.update({
        where: { id: jobId },
        data: { status: 'DONE', lockedAt: null, lockedBy: null },
    })
}

export async function markFailed(prismaInstance: PrismaClientInstance, jobId: string, error: string, maxAttempts: number, attempts: number) {
    const finalStatus = attempts >= maxAttempts ? 'FAILED' : 'PENDING'
    await prismaInstance.outboxJob.update({
        where: { id: jobId },
        data: {
            status: finalStatus,
            lastError: error,
            lockedAt: null,
            lockedBy: null,
        },
    })
}
