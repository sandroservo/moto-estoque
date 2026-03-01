interface VendaPayload {
    id: string
    numero: number
    serie: number
    valor: number
    desconto: number
    formaPgto: string
    moto: {
        marca: string
        modelo: string
        ano: number
        chassi: string
        preco: number
        ncm?: string | null
        cor?: string
    }
    cliente: {
        nome: string
        cpf: string
        endereco?: string | null
        cep?: string | null
        uf?: string | null
        municipio?: string | null
        bairro?: string | null
        logradouro?: string | null
        numero?: string | null
    }
}

interface FiscalConfigPayload {
    cnpj: string
    razaoSocial: string
    nomeFantasia?: string | null
    inscEstadual?: string | null
    uf: string
    municipio?: string | null
    cep?: string | null
    bairro?: string | null
    logradouro?: string | null
    numero?: string | null
    crt: number
    ambiente: string
    serieNfe: number
    ncmPadrao: string
    csosnPadrao: string
    cfopPadrao: string
}

function parseEnderecoLegado(endereco: string) {
    const parts = endereco.split(',').map(s => s.trim())
    return {
        logradouro: parts[0] || 'NAO INFORMADO',
        numero: parts[1] || 'S/N',
        bairro: parts[2] || 'NAO INFORMADO',
        municipio: parts[3] || 'NAO INFORMADO',
    }
}

export function buildNFePayload(venda: VendaPayload & { contingencia?: boolean; motivoContingencia?: string }, config: FiscalConfigPayload) {
    const cli = venda.cliente
    let dest: any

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
        }
    } else if (cli.endereco) {
        const parsed = parseEnderecoLegado(cli.endereco)
        dest = {
            nome: cli.nome,
            cpf: cli.cpf.replace(/\D/g, ''),
            ...parsed,
            uf: cli.uf || config.uf,
            cep: '00000000',
        }
    } else {
        dest = {
            nome: cli.nome,
            cpf: cli.cpf.replace(/\D/g, ''),
            logradouro: 'NAO INFORMADO',
            numero: 'S/N',
            bairro: 'NAO INFORMADO',
            municipio: 'NAO INFORMADO',
            uf: config.uf,
            cep: '00000000',
        }
    }

    const ncm = venda.moto.ncm || config.ncmPadrao
    const valorProd = venda.valor - venda.desconto

    return {
        ref: venda.id,
        numero: venda.numero,
        serie: venda.serie,
        ambiente: config.ambiente === 'PRODUCAO' ? 1 : 2,
        tpEmis: venda.contingencia ? 9 : 1, // 9 = FS-DA, 1 = Normal
        dhCont: venda.contingencia ? new Date().toISOString() : undefined,
        xJust: venda.contingencia ? (venda.motivoContingencia || 'SEFAZ indisponível') : undefined,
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
    }
}

function mapFormaPgto(forma: string): string {
    const map: Record<string, string> = {
        DINHEIRO: '01',
        PIX: '17',
        CARTAO: '03',
        FINANCIAMENTO: '04',
    }
    return map[forma] || '99'
}
