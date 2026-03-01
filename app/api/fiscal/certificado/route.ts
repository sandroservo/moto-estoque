import { NextRequest, NextResponse } from 'next/server'
import { prisma } from '@/lib/prisma'
import * as fs from 'fs'
import * as path from 'path'
import * as forge from 'node-forge'

const CERT_DIR = path.join(process.cwd(), 'certs')

interface CertInfo {
  cnpj: string
  razaoSocial: string
  validade: string
  diasRestantes: number
  isValid: boolean
}

function formatCNPJ(cnpj: string): string {
  return cnpj.replace(/^(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})$/, '$1.$2.$3/$4-$5')
}

async function extractCertInfo(pfxBuffer: Buffer, senha: string): Promise<CertInfo> {
  try {
    const pfxAsn1 = forge.asn1.fromDer(pfxBuffer.toString('binary'))
    const pfx = forge.pkcs12.pkcs12FromAsn1(pfxAsn1, senha)

    const certBags = pfx.getBags({ bagType: forge.pki.oids.certBag })
    const certBag = certBags[forge.pki.oids.certBag]?.[0]

    if (!certBag) throw new Error('Certificado não encontrado no arquivo PFX')

    const cert = certBag.cert as forge.pki.Certificate

    // Extrair CNPJ do subject (serialNumber)
    const serialNumber = cert.subject.getField('serialNumber')?.value || ''
    const cnpjMatch = serialNumber.match(/\d{14}/)
    const cnpj = cnpjMatch ? cnpjMatch[0] : ''

    // Extrair razão social (CN)
    const cn = cert.subject.getField('CN')?.value || ''
    const razaoSocial = cn.split(':')[0].trim()

    // Validade
    const validade = cert.validity.notAfter
    const hoje = new Date()
    const diasRestantes = Math.floor((validade.getTime() - hoje.getTime()) / (1000 * 60 * 60 * 24))

    return {
      cnpj: formatCNPJ(cnpj),
      razaoSocial,
      validade: validade.toLocaleDateString('pt-BR'),
      diasRestantes,
      isValid: diasRestantes > 0,
    }
  } catch (error: any) {
    if (error.message.includes('Invalid password')) {
      throw new Error('Senha incorreta')
    }
    throw new Error('Certificado inválido ou corrompido: ' + error.message)
  }
}

export async function POST(req: NextRequest) {
    try {
        const formData = await req.formData()
        const file = formData.get('certificado') as File | null
        const senha = formData.get('senha') as string | null

        if (!file) {
            return NextResponse.json({ error: 'Arquivo do certificado é obrigatório' }, { status: 400 })
        }

        if (!senha) {
            return NextResponse.json({ error: 'Senha do certificado é obrigatória' }, { status: 400 })
        }

        const ext = path.extname(file.name).toLowerCase()
        if (!['.pfx', '.p12'].includes(ext)) {
            return NextResponse.json({ error: 'Formato inválido. Use .pfx ou .p12' }, { status: 400 })
        }

        const buffer = Buffer.from(await file.arrayBuffer())

        // Validar e extrair informações do certificado
        let certInfo: CertInfo
        try {
            certInfo = await extractCertInfo(buffer, senha)
        } catch (error: any) {
            return NextResponse.json({ error: error.message }, { status: 400 })
        }

        // Verificar se certificado está vencido
        if (!certInfo.isValid) {
            return NextResponse.json({
                error: `Certificado vencido em ${certInfo.validade}`
            }, { status: 400 })
        }

        // Verificar CNPJ (comparar com FiscalConfig)
        const config = await prisma.fiscalConfig.findFirst()
        if (config) {
            const configCNPJ = config.cnpj.replace(/\D/g, '')
            const certCNPJ = certInfo.cnpj.replace(/\D/g, '')

            if (configCNPJ !== certCNPJ) {
                return NextResponse.json({
                    error: `CNPJ do certificado (${certInfo.cnpj}) não corresponde ao cadastrado (${config.cnpj})`
                }, { status: 400 })
            }
        }

        // Salvar certificado
        if (!fs.existsSync(CERT_DIR)) {
            fs.mkdirSync(CERT_DIR, { recursive: true })
        }

        const certPath = path.join(CERT_DIR, 'certificado.pfx')
        fs.writeFileSync(certPath, buffer)

        // Salvar informações do certificado
        const infoPath = path.join(CERT_DIR, 'cert-info.json')
        fs.writeFileSync(infoPath, JSON.stringify(certInfo, null, 2))

        // Save password to .env.docker (append/update)
        const envDockerPath = path.join(process.cwd(), '.env.docker')
        if (fs.existsSync(envDockerPath)) {
            let content = fs.readFileSync(envDockerPath, 'utf-8')
            if (content.includes('CERT_PASSWORD=')) {
                content = content.replace(/CERT_PASSWORD=.*/, `CERT_PASSWORD=${senha}`)
            } else {
                content += `\nCERT_PASSWORD=${senha}`
            }
            fs.writeFileSync(envDockerPath, content)
        }

        let message = `Certificado instalado com sucesso! CNPJ: ${certInfo.cnpj}, Validade: ${certInfo.validade}`

        if (certInfo.diasRestantes < 30) {
            message += ` ⚠️ Atenção: Vence em ${certInfo.diasRestantes} dias!`
        }

        return NextResponse.json({
            ok: true,
            message,
            filename: file.name,
            size: buffer.length,
            certInfo,
        })
    } catch (error: any) {
        console.error('[certificado/upload]', error)
        return NextResponse.json({ error: error.message }, { status: 500 })
    }
}

export async function GET() {
    try {
        const certPath = path.join(CERT_DIR, 'certificado.pfx')
        const exists = fs.existsSync(certPath)

        if (!exists) {
            return NextResponse.json({ installed: false })
        }

        const stats = fs.statSync(certPath)

        // Tentar ler informações do certificado
        const infoPath = path.join(CERT_DIR, 'cert-info.json')
        let certInfo = null

        if (fs.existsSync(infoPath)) {
            try {
                certInfo = JSON.parse(fs.readFileSync(infoPath, 'utf-8'))
            } catch (e) {
                // Ignorar erro de leitura
            }
        }

        return NextResponse.json({
            installed: true,
            filename: 'certificado.pfx',
            size: stats.size,
            updatedAt: stats.mtime.toISOString(),
            ...certInfo,
        })
    } catch (error: any) {
        return NextResponse.json({ error: error.message }, { status: 500 })
    }
}
