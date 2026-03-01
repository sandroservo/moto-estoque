"use strict";
Object.defineProperty(exports, "__esModule", { value: true });
exports.buildNFePayload = buildNFePayload;
function parseEnderecoLegado(endereco) {
    const parts = endereco.split(',').map(s => s.trim());
    return {
        logradouro: parts[0] || 'NAO INFORMADO',
        numero: parts[1] || 'S/N',
        bairro: parts[2] || 'NAO INFORMADO',
        municipio: parts[3] || 'NAO INFORMADO',
    };
}
function buildNFePayload(venda, config) {
    const cli = venda.cliente;
    let dest;
    if (cli.logradouro && cli.municipio) {
        dest = {
            nome: cli.nome,
            cpf: cli.cpf.replace(/\D/g, ''),
            logradouro: cli.logradouro,
            numero: cli.numero || 'S/N',
            bairro: cli.bairro || 'NAO INFORMADO',
            municipio: cli.municipio,
            uf: cli.uf || config.uf,
            cep: (cli.cep || '').replace(/\D/g, '') || '00000000',
        };
    }
    else if (cli.endereco) {
        const parsed = parseEnderecoLegado(cli.endereco);
        dest = {
            nome: cli.nome,
            cpf: cli.cpf.replace(/\D/g, ''),
            ...parsed,
            uf: cli.uf || config.uf,
            cep: '00000000',
        };
    }
    else {
        dest = {
            nome: cli.nome,
            cpf: cli.cpf.replace(/\D/g, ''),
            logradouro: 'NAO INFORMADO',
            numero: 'S/N',
            bairro: 'NAO INFORMADO',
            municipio: 'NAO INFORMADO',
            uf: config.uf,
            cep: '00000000',
        };
    }
    const ncm = venda.moto.ncm || config.ncmPadrao;
    const valorProd = venda.valor - venda.desconto;
    return {
        ref: venda.id,
        numero: venda.numero,
        serie: venda.serie,
        ambiente: config.ambiente === 'PRODUCAO' ? 1 : 2,
        emitente: {
            cnpj: config.cnpj.replace(/\D/g, ''),
            razaoSocial: config.razaoSocial,
            nomeFantasia: config.nomeFantasia || config.razaoSocial,
            inscEstadual: config.inscEstadual || '',
            crt: config.crt,
            uf: config.uf,
            municipio: config.municipio || '',
            cep: (config.cep || '').replace(/\D/g, '') || '00000000',
            bairro: config.bairro || '',
            logradouro: config.logradouro || '',
            numero: config.numero || 'S/N',
        },
        destinatario: dest,
        itens: [
            {
                descricao: `${venda.moto.marca} ${venda.moto.modelo} ${venda.moto.ano}`,
                ncm,
                cfop: config.cfopPadrao,
                unidade: 'UN',
                quantidade: 1,
                valorUnitario: valorProd,
                valorTotal: valorProd,
                csosn: config.csosnPadrao,
                chassi: venda.moto.chassi,
                ano: venda.moto.ano,
                anoFab: venda.moto.ano,
                cor: venda.moto.cor || 'NAO INFORMADO',
            },
        ],
        pagamento: {
            forma: mapFormaPgto(venda.formaPgto),
            valor: valorProd,
        },
    };
}
function mapFormaPgto(forma) {
    const map = {
        DINHEIRO: '01',
        PIX: '17',
        CARTAO: '03',
        FINANCIAMENTO: '04',
    };
    return map[forma] || '99';
}
