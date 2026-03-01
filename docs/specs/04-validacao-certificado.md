# SPEC #04 - Validação de Certificado Digital

**Status:** 🔴 Não Implementado
**Prioridade:** ⭐⭐ Alta
**Estimativa:** 3h

---

## Objetivo

Validar certificado digital A1 (PFX) no momento do upload, extrair informações (CNPJ, validade) e alertar sobre vencimento.

## Problema Atual

```typescript
// app/api/fiscal/certificado/route.ts
// ❌ Aceita qualquer arquivo sem validação
// ❌ Não testa a senha antes de salvar
// ❌ Não extrai dados do certificado
```

Isso causa:
- ❌ Upload de arquivos inválidos
- ❌ Senha incorreta só descoberta na emissão
- ❌ Certificados expirados passam despercebidos
- ❌ CNPJ do certificado pode não bater com o cadastrado

---

## Solução Proposta

### 1. Backend - Validação e Extração

#### Arquivo: `app/api/fiscal/certificado/route.ts`

```typescript
import { NextRequest, NextResponse } from 'next/server'
import { prisma } from '@/lib/prisma'
import * as fs from 'fs'
import * as path from 'path'
import { exec } from 'child_process'
import { promisify } from 'util'

const execAsync = promisify(exec)

interface CertInfo {
  cnpj: string
  razaoSocial: string
  validade: string
  diasRestantes: number
  isValid: boolean
}

async function extractCertInfo(pfxPath: string, senha: string): Promise<CertInfo> {
  try {
    // Extrair certificado usando openssl
    const pemPath = pfxPath.replace('.pfx', '.pem')

    const cmd = `openssl pkcs12 -in "${pfxPath}" -out "${pemPath}" -nodes -passin pass:"${senha}"`
    await execAsync(cmd)

    // Ler informações do certificado
    const { stdout } = await execAsync(`openssl x509 -in "${pemPath}" -noout -subject -enddate`)

    // Parsear subject (contém CNPJ e Razão Social)
    const subjectMatch = stdout.match(/subject=(.+)/)
    const subject = subjectMatch ? subjectMatch[1] : ''

    // Extrair CNPJ (formato: serialNumber = {CNPJ}:{8digitos})
    const cnpjMatch = subject.match(/serialNumber\s*=\s*(\d{14})/)
    const cnpj = cnpjMatch ? cnpjMatch[1] : ''

    // Extrair Razão Social (CN)
    const razaoMatch = subject.match(/CN\s*=\s*([^,]+)/)
    const razaoSocial = razaoMatch ? razaoMatch[1].trim().split(':')[0] : ''

    // Extrair data de validade
    const validadeMatch = stdout.match(/notAfter=(.+)/)
    const validadeStr = validadeMatch ? validadeMatch[1].trim() : ''
    const validade = new Date(validadeStr)

    // Calcular dias restantes
    const hoje = new Date()
    const diasRestantes = Math.floor((validade.getTime() - hoje.getTime()) / (1000 * 60 * 60 * 24))

    // Limpar arquivo PEM temporário
    fs.unlinkSync(pemPath)

    return {
      cnpj: cnpj ? formatCNPJ(cnpj) : '',
      razaoSocial,
      validade: validade.toLocaleDateString('pt-BR'),
      diasRestantes,
      isValid: diasRestantes > 0,
    }
  } catch (error: any) {
    throw new Error('Erro ao ler certificado: ' + error.message)
  }
}

function formatCNPJ(cnpj: string): string {
  return cnpj.replace(/^(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})$/, '$1.$2.$3/$4-$5')
}

export async function GET() {
  try {
    const certPath = '/certs/certificado.pfx'

    if (!fs.existsSync(certPath)) {
      return NextResponse.json({ installed: false })
    }

    const stats = fs.statSync(certPath)

    // Tentar ler info (se senha estiver salva)
    // ⚠️ Em produção, não salvar senha - re-solicitar sempre
    const infoPath = '/certs/cert-info.json'
    let info = null

    if (fs.existsSync(infoPath)) {
      info = JSON.parse(fs.readFileSync(infoPath, 'utf-8'))
    }

    return NextResponse.json({
      installed: true,
      filename: 'certificado.pfx',
      size: stats.size,
      updatedAt: stats.mtime,
      ...info,
    })
  } catch (error: any) {
    return NextResponse.json({ error: error.message }, { status: 500 })
  }
}

export async function POST(req: NextRequest) {
  try {
    const formData = await req.formData()
    const file = formData.get('certificado') as File
    const senha = formData.get('senha') as string

    if (!file) {
      return NextResponse.json({ error: 'Arquivo não enviado' }, { status: 400 })
    }

    if (!senha) {
      return NextResponse.json({ error: 'Senha do certificado é obrigatória' }, { status: 400 })
    }

    // Validar extensão
    if (!file.name.match(/\.(pfx|p12)$/i)) {
      return NextResponse.json({ error: 'Arquivo deve ser .pfx ou .p12' }, { status: 400 })
    }

    // Salvar temporariamente para validação
    const tempPath = `/tmp/cert-temp-${Date.now()}.pfx`
    const buffer = Buffer.from(await file.arrayBuffer())
    fs.writeFileSync(tempPath, buffer)

    // Validar e extrair informações
    let certInfo: CertInfo
    try {
      certInfo = await extractCertInfo(tempPath, senha)
    } catch (error: any) {
      fs.unlinkSync(tempPath)
      return NextResponse.json({
        error: 'Certificado ou senha inválidos: ' + error.message
      }, { status: 400 })
    }

    // Verificar se está vencido
    if (!certInfo.isValid) {
      fs.unlinkSync(tempPath)
      return NextResponse.json({
        error: `Certificado vencido em ${certInfo.validade}`
      }, { status: 400 })
    }

    // Verificar CNPJ (opcional - comparar com FiscalConfig)
    const config = await prisma.fiscalConfig.findFirst()
    if (config) {
      const configCNPJ = config.cnpj.replace(/\D/g, '')
      const certCNPJ = certInfo.cnpj.replace(/\D/g, '')

      if (configCNPJ !== certCNPJ) {
        fs.unlinkSync(tempPath)
        return NextResponse.json({
          error: `CNPJ do certificado (${certInfo.cnpj}) não corresponde ao cadastrado (${config.cnpj})`
        }, { status: 400 })
      }
    }

    // Mover para local definitivo
    const certsDir = '/certs'
    if (!fs.existsSync(certsDir)) {
      fs.mkdirSync(certsDir, { recursive: true })
    }

    const finalPath = path.join(certsDir, 'certificado.pfx')
    fs.renameSync(tempPath, finalPath)

    // Salvar informações do certificado
    const infoPath = path.join(certsDir, 'cert-info.json')
    fs.writeFileSync(infoPath, JSON.stringify(certInfo, null, 2))

    // ⚠️ NÃO SALVAR A SENHA EM PRODUÇÃO!
    // Para testes, salvar em variável de ambiente

    let message = `Certificado instalado com sucesso! CNPJ: ${certInfo.cnpj}, Validade: ${certInfo.validade}`

    if (certInfo.diasRestantes < 30) {
      message += ` ⚠️ Atenção: Vence em ${certInfo.diasRestantes} dias!`
    }

    return NextResponse.json({
      ok: true,
      message,
      filename: file.name,
      size: file.size,
      certInfo,
    })
  } catch (error: any) {
    console.error('[certificado/upload]', error)
    return NextResponse.json({ error: error.message }, { status: 500 })
  }
}
```

---

### 2. Frontend - Exibir Informações do Certificado

#### Arquivo: `app/fiscal/config/page.tsx`

Atualizar seção de certificado:

```tsx
interface CertInfo {
  cnpj?: string
  razaoSocial?: string
  validade?: string
  diasRestantes?: number
  isValid?: boolean
}

const [cert, setCert] = useState<any>(null)

useEffect(() => {
  fetch('/api/fiscal/certificado')
    .then(r => r.json())
    .then(data => setCert(data))
}, [])

// JSX:
{cert?.installed && cert?.cnpj && (
  <div className="mb-4 bg-zinc-900 border border-zinc-800 p-4">
    <div className="grid grid-cols-3 gap-4">
      <div>
        <div className="text-[10px] text-zinc-600 font-bold uppercase tracking-widest mb-1">
          CNPJ do Certificado
        </div>
        <div className="text-sm text-white font-mono">{cert.cnpj}</div>
      </div>
      <div>
        <div className="text-[10px] text-zinc-600 font-bold uppercase tracking-widest mb-1">
          Razão Social
        </div>
        <div className="text-sm text-white">{cert.razaoSocial}</div>
      </div>
      <div>
        <div className="text-[10px] text-zinc-600 font-bold uppercase tracking-widest mb-1">
          Validade
        </div>
        <div className={`text-sm font-bold ${
          cert.diasRestantes < 30 ? 'text-red-500' : 'text-emerald-500'
        }`}>
          {cert.validade}
        </div>
        <div className="text-[10px] text-zinc-500 mt-0.5">
          {cert.diasRestantes > 0
            ? `${cert.diasRestantes} dias restantes`
            : 'VENCIDO'
          }
        </div>
      </div>
    </div>

    {cert.diasRestantes < 30 && cert.diasRestantes > 0 && (
      <div className="mt-3 bg-yellow-500/10 border border-yellow-500/20 px-3 py-2">
        <div className="text-[10px] text-yellow-500 font-bold uppercase tracking-widest">
          ⚠️ Certificado vence em {cert.diasRestantes} dias! Providencie a renovação.
        </div>
      </div>
    )}

    {cert.diasRestantes <= 0 && (
      <div className="mt-3 bg-red-500/10 border border-red-500/20 px-3 py-2">
        <div className="text-[10px] text-red-500 font-bold uppercase tracking-widest">
          ❌ Certificado VENCIDO! Não é possível emitir NF-e.
        </div>
      </div>
    )}
  </div>
)}
```

---

### 3. Validação no Worker (Opcional)

Antes de emitir, verificar se certificado está válido:

```typescript
// src/worker/processor.ts

async function validateCertificate(): Promise<boolean> {
  try {
    const infoPath = '/certs/cert-info.json'
    if (!fs.existsSync(infoPath)) return true // Mock mode

    const info = JSON.parse(fs.readFileSync(infoPath, 'utf-8'))
    return info.isValid && info.diasRestantes > 0
  } catch {
    return true // Se não conseguir ler, deixar prosseguir (mock)
  }
}

async function processEmitirNFe(prisma, vendaId, jobId) {
  // ... código existente ...

  // Verificar certificado
  const certValid = await validateCertificate()
  if (!certValid) {
    throw new Error('Certificado digital vencido ou inválido')
  }

  // ... resto do código ...
}
```

---

## Alternativa Simplificada (sem openssl)

Se `openssl` não estiver disponível, usar biblioteca Node.js:

### Instalação

```bash
npm install node-forge
```

### Código

```typescript
import * as forge from 'node-forge'

async function extractCertInfo(pfxBuffer: Buffer, senha: string): Promise<CertInfo> {
  try {
    const pfxAsn1 = forge.asn1.fromDer(pfxBuffer.toString('binary'))
    const pfx = forge.pkcs12.pkcs12FromAsn1(pfxAsn1, senha)

    const certBags = pfx.getBags({ bagType: forge.pki.oids.certBag })
    const certBag = certBags[forge.pki.oids.certBag]?.[0]

    if (!certBag) throw new Error('Certificado não encontrado no PFX')

    const cert = certBag.cert as forge.pki.Certificate

    // Extrair CNPJ do subject
    const serialNumber = cert.subject.getField('serialNumber')?.value || ''
    const cnpj = serialNumber.match(/\d{14}/)?.[0] || ''

    // Extrair razão social
    const cn = cert.subject.getField('CN')?.value || ''
    const razaoSocial = cn.split(':')[0]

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
    throw new Error('Senha incorreta ou certificado inválido: ' + error.message)
  }
}
```

---

## Casos de Teste

### Teste 1: Upload com Senha Correta
```
DADO um arquivo .pfx válido e senha correta
QUANDO fazer upload
ENTÃO deve extrair CNPJ, Razão Social e Validade
E salvar o certificado
```

### Teste 2: Senha Incorreta
```
DADO um arquivo .pfx válido mas senha errada
QUANDO fazer upload
ENTÃO deve retornar erro "Senha incorreta"
E não salvar o arquivo
```

### Teste 3: Certificado Vencido
```
DADO um certificado expirado
QUANDO fazer upload
ENTÃO deve retornar erro "Certificado vencido em {data}"
```

### Teste 4: CNPJ Divergente
```
DADO um certificado com CNPJ 11.111.111/0001-11
E FiscalConfig com CNPJ 22.222.222/0001-22
QUANDO fazer upload
ENTÃO deve retornar erro "CNPJ não corresponde"
```

### Teste 5: Alerta de Vencimento
```
DADO um certificado que vence em 15 dias
QUANDO carregar página de config
ENTÃO deve exibir alerta amarelo
```

---

## Checklist de Implementação

- [ ] Instalar dependência (openssl ou node-forge)
- [ ] Atualizar `app/api/fiscal/certificado/route.ts`
- [ ] Implementar `extractCertInfo()`
- [ ] Atualizar `app/fiscal/config/page.tsx`
- [ ] Adicionar validação no worker (opcional)
- [ ] Testar upload com senha correta
- [ ] Testar upload com senha incorreta
- [ ] Testar certificado vencido
- [ ] Testar CNPJ divergente
- [ ] Documentar formato de cert-info.json

---

## Dependências

- ❌ Nenhuma (pode ser implementado independente)

## Desbloqueia

- ✅ Segurança na emissão
- ✅ Evitar erros em produção

---

**Próximo Passo:** Escolher abordagem (openssl ou node-forge) e implementar extração.
