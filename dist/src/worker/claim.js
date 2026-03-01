"use strict";
Object.defineProperty(exports, "__esModule", { value: true });
exports.claimJob = claimJob;
exports.markDone = markDone;
exports.markFailed = markFailed;
const LOCK_TTL_MS = 60000;
async function claimJob(prisma, workerId) {
    const now = new Date();
    const staleBefore = new Date(now.getTime() - LOCK_TTL_MS);
    const jobs = await prisma.outboxJob.findMany({
        where: {
            OR: [
                { status: 'PENDING' },
                { status: 'PROCESSING', lockedAt: { lt: staleBefore } },
            ],
            attempts: { lt: prisma.outboxJob.fields.maxAttempts },
        },
        orderBy: { createdAt: 'asc' },
        take: 1,
    });
    if (jobs.length === 0)
        return null;
    const job = jobs[0];
    const updated = await prisma.outboxJob.updateMany({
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
    });
    if (updated.count === 0)
        return null;
    return prisma.outboxJob.findUnique({ where: { id: job.id } });
}
async function markDone(prisma, jobId) {
    await prisma.outboxJob.update({
        where: { id: jobId },
        data: { status: 'DONE', lockedAt: null, lockedBy: null },
    });
}
async function markFailed(prisma, jobId, error, maxAttempts, attempts) {
    const finalStatus = attempts >= maxAttempts ? 'FAILED' : 'PENDING';
    await prisma.outboxJob.update({
        where: { id: jobId },
        data: {
            status: finalStatus,
            lastError: error,
            lockedAt: null,
            lockedBy: null,
        },
    });
}
