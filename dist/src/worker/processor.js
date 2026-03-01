"use strict";
Object.defineProperty(exports, "__esModule", { value: true });
exports.processJob = processJob;
const client_1 = require("../lib/fiscal/client");
const rules_1 = require("../lib/fiscal/rules");
const payload_1 = require("../lib/fiscal/payload");
const storage_1 = require("../lib/fiscal/storage");
const numbering_1 = require("../lib/fiscal/numbering");
const claim_1 = require("./claim");
async function processJob(prisma, job) {
    const { tipo, referenceId, id: jobId, maxAttempts, attempts, payload } = job;
    try {
        switch (tipo) {
            case 'EMITIR_NFE':
                await processEmitirNFe(prisma, referenceId, jobId);
                break;
            case 'CANCELAR_NFE':
                await processCancelarNFe(prisma, referenceId, jobId, payload);
                break;
            default:
                console.warn(`[worker] Tipo de job desconhecido: ${tipo}`);
                await (0, claim_1.markFailed)(prisma, jobId, `Tipo desconhecido: ${tipo}`, maxAttempts, attempts);
                return;
        }
        await (0, claim_1.markDone)(prisma, jobId);
    }
    catch (err) {
        console.error(`[worker] Erro processando job ${jobId}:`, err.message);
        await (0, claim_1.markFailed)(prisma, jobId, err.message, maxAttempts, attempts);
    }
}
async function processEmitirNFe(prisma, vendaId, jobId) {
    const nfe = await prisma.nFe.findFirst({ where: { vendaId } });
    if (!nfe)
        throw new Error(`NFe não encontrada para venda ${vendaId}`);
    if (nfe.status === 'AUTORIZADA') {
        console.log(`[worker] NFe ${nfe.id} já autorizada, ignorando.`);
        return;
    }
    const venda = await prisma.venda.findUnique({
        where: { id: vendaId },
        include: { moto: true, cliente: true },
    });
    if (!venda)
        throw new Error(`Venda ${vendaId} não encontrada`);
    const gate = (0, rules_1.checkEmissionGate)({
        status: venda.status,
        moto: { status: venda.moto.status },
        cliente: { cpf: venda.cliente.cpf },
    });
    if (!gate.allowed)
        throw new Error(`Gate bloqueou emissão: ${gate.reason}`);
    const config = await prisma.fiscalConfig.findFirst();
    if (!config)
        throw new Error('FiscalConfig não cadastrado');
    // Obter número sequencial
    const numero = await (0, numbering_1.getNextNumber)(prisma, config.serieNfe);
    // Salvar número na NFe antes de enviar
    await prisma.nFe.update({
        where: { id: nfe.id },
        data: { numero, serie: config.serieNfe }
    });
    const payload = (0, payload_1.buildNFePayload)({
        id: venda.id,
        numero,
        serie: config.serieNfe,
        valor: venda.valor,
        desconto: venda.desconto,
        formaPgto: venda.formaPgto,
        moto: venda.moto,
        cliente: venda.cliente,
    }, config);
    await prisma.nFeEvent.create({
        data: { nfeId: nfe.id, tipo: 'ENVIANDO', payload: JSON.stringify(payload) },
    });
    await prisma.nFe.update({
        where: { id: nfe.id },
        data: { status: 'ENVIADA' },
    });
    const result = await client_1.fiscalClient.emitir(payload);
    if (!result.ok) {
        await prisma.nFe.update({
            where: { id: nfe.id },
            data: { status: 'REJEITADA', motivoRejeicao: result.error },
        });
        await prisma.nFeEvent.create({
            data: { nfeId: nfe.id, tipo: 'REJEITADA', response: result.error },
        });
        throw new Error(`Fiscal service rejeitou: ${result.error}`);
    }
    const data = result.data;
    const xmlPath = data?.xml ? (0, storage_1.saveXml)(config.cnpj.replace(/\D/g, ''), venda.id, data.xml) : null;
    await prisma.nFe.update({
        where: { id: nfe.id },
        data: {
            status: 'AUTORIZADA',
            chave: data?.chave || null,
            numero: data?.numero || null,
            protocolo: data?.protocolo || null,
            xml: xmlPath,
        },
    });
    await prisma.nFeEvent.create({
        data: {
            nfeId: nfe.id,
            tipo: 'AUTORIZADA',
            response: JSON.stringify(data),
        },
    });
    console.log(`[worker] NFe ${nfe.id} autorizada com sucesso. Chave: ${data?.chave}`);
}
async function processCancelarNFe(prisma, vendaId, jobId, payload) {
    const { justificativa } = JSON.parse(payload);
    const nfe = await prisma.nFe.findFirst({ where: { vendaId } });
    if (!nfe)
        throw new Error(`NFe não encontrada para venda ${vendaId}`);
    if (nfe.status !== 'AUTORIZADA') {
        throw new Error(`NFe não está AUTORIZADA (status: ${nfe.status})`);
    }
    if (!nfe.chave) {
        throw new Error('Chave de acesso não encontrada');
    }
    // Registrar evento
    await prisma.nFeEvent.create({
        data: {
            nfeId: nfe.id,
            tipo: 'CANCELANDO',
            payload: JSON.stringify({ justificativa })
        }
    });
    // Chamar fiscal service
    const result = await client_1.fiscalClient.cancelar({
        chave: nfe.chave,
        justificativa,
        protocolo: nfe.protocolo || ''
    });
    if (!result.ok) {
        await prisma.nFeEvent.create({
            data: {
                nfeId: nfe.id,
                tipo: 'CANCELAMENTO_REJEITADO',
                response: result.error
            }
        });
        throw new Error(`Cancelamento rejeitado: ${result.error}`);
    }
    // Atualizar NFe
    await prisma.nFe.update({
        where: { id: nfe.id },
        data: {
            status: 'CANCELADA',
            motivoCancelamento: justificativa
        }
    });
    await prisma.nFeEvent.create({
        data: {
            nfeId: nfe.id,
            tipo: 'CANCELADA',
            response: JSON.stringify(result.data)
        }
    });
    console.log(`[worker] NFe ${nfe.id} cancelada com sucesso`);
}
