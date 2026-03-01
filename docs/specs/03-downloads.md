# SPEC #03 - Download XML e DANFE

**Status:** 🔴 Não Implementado
**Prioridade:** ⭐⭐ Alta
**Estimativa:** 2h

---

## Objetivo

Permitir que o usuário faça download do XML da NF-e e do DANFE (PDF) diretamente pela interface web.

## Problema Atual

- ✅ Fiscal Service já gera e salva XMLs e DANFEs
- ✅ API routes parcialmente implementadas
- ❌ Frontend não tem botões de download
- ❌ Headers HTTP não configurados para download

---

## Solução Proposta

### 1. Backend - Rotas de Download

#### Arquivo: `app/api/fiscal/nfe/[vendaId]/xml/route.ts`

```typescript
import { NextRequest, NextResponse } from 'next/server'
import { prisma } from '@/lib/prisma'
import { FISCAL_ENV } from '@/src/lib/fiscal/env'
import * as fs from 'fs'
import * as path from 'path'

export async function GET(
  _: NextRequest,
  { params }: { params: Promise<{ vendaId: string }> }
) {
  try {
    const { vendaId } = await params

    const nfe = await prisma.nFe.findUnique({
      where: { vendaId },
      include: { venda: true }
    })

    if (!nfe) {
      return NextResponse.json({ error: 'NF-e não encontrada' }, { status: 404 })
    }

    if (!nfe.xml) {
      return NextResponse.json({ error: 'XML não disponível' }, { status: 404 })
    }

    // Path: /data/nfe/{cnpj}/{yyyy}/{mm}/{vendaId}/nfe.xml
    const xmlPath = path.join(FISCAL_ENV.storageRoot, nfe.xml)

    if (!fs.existsSync(xmlPath)) {
      return NextResponse.json({ error: 'Arquivo XML não encontrado no servidor' }, { status: 404 })
    }

    const xmlContent = fs.readFileSync(xmlPath, 'utf-8')
    const filename = `NFe-${nfe.numero || nfe.id}.xml`

    return new NextResponse(xmlContent, {
      status: 200,
      headers: {
        'Content-Type': 'application/xml',
        'Content-Disposition': `attachment; filename="${filename}"`,
      },
    })
  } catch (error: any) {
    console.error('[xml/download]', error)
    return NextResponse.json({ error: error.message }, { status: 500 })
  }
}
```

#### Arquivo: `app/api/fiscal/nfe/[vendaId]/danfe/route.ts`

```typescript
import { NextRequest, NextResponse } from 'next/server'
import { prisma } from '@/lib/prisma'
import { FISCAL_ENV } from '@/src/lib/fiscal/env'
import * as fs from 'fs'
import * as path from 'path'

export async function GET(
  _: NextRequest,
  { params }: { params: Promise<{ vendaId: string }> }
) {
  try {
    const { vendaId } = await params

    const nfe = await prisma.nFe.findUnique({
      where: { vendaId }
    })

    if (!nfe) {
      return NextResponse.json({ error: 'NF-e não encontrada' }, { status: 404 })
    }

    if (!nfe.xml) {
      return NextResponse.json({ error: 'NF-e ainda não autorizada' }, { status: 404 })
    }

    // Path: /data/nfe/{cnpj}/{yyyy}/{mm}/{vendaId}/danfe.pdf
    const danfePath = path.join(
      FISCAL_ENV.storageRoot,
      nfe.xml.replace('nfe.xml', 'danfe.pdf')
    )

    if (!fs.existsSync(danfePath)) {
      return NextResponse.json({ error: 'DANFE não disponível' }, { status: 404 })
    }

    const pdfBuffer = fs.readFileSync(danfePath)
    const filename = `DANFE-${nfe.numero || nfe.id}.pdf`

    return new NextResponse(pdfBuffer, {
      status: 200,
      headers: {
        'Content-Type': 'application/pdf',
        'Content-Disposition': `attachment; filename="${filename}"`,
      },
    })
  } catch (error: any) {
    console.error('[danfe/download]', error)
    return NextResponse.json({ error: error.message }, { status: 500 })
  }
}
```

---

### 2. Frontend - Botões de Download

#### Arquivo: `app/fiscal/[id]/page.tsx`

Adicionar na seção de status (após o protocolo):

```tsx
// Importar no topo
import { Download, FileText, File } from 'lucide-react'

// Dentro do JSX, após div de protocolo:
{nfe.status === 'AUTORIZADA' && (
  <div className="mt-4 pt-4 border-t border-zinc-800">
    <div className="text-[10px] text-zinc-600 font-bold uppercase tracking-widest mb-3">
      Downloads
    </div>
    <div className="flex gap-3">
      <a
        href={`/api/fiscal/nfe/${nfe.vendaId}/xml`}
        download
        className="flex items-center gap-2 px-4 py-2.5 bg-zinc-900 border-2 border-zinc-800 hover:border-zinc-600 transition-colors text-xs font-bold uppercase tracking-widest text-white"
      >
        <FileText size={14} />
        Baixar XML
      </a>
      <a
        href={`/api/fiscal/nfe/${nfe.vendaId}/danfe`}
        download
        className="flex items-center gap-2 px-4 py-2.5 bg-zinc-900 border-2 border-zinc-800 hover:border-red-700 transition-colors text-xs font-bold uppercase tracking-widest text-white"
      >
        <File size={14} />
        Baixar DANFE (PDF)
      </a>
    </div>
  </div>
)}
```

#### Arquivo: `app/fiscal/page.tsx` (Listagem)

Adicionar coluna de ações:

```tsx
// No <thead>:
<th className="text-left px-4 py-3">Ações</th>

// No <tbody>:
<td className="px-4 py-3">
  {nfe.status === 'AUTORIZADA' && (
    <div className="flex gap-2">
      <a
        href={`/api/fiscal/nfe/${nfe.vendaId}/xml`}
        download
        className="text-zinc-400 hover:text-white transition-colors"
        title="Baixar XML"
      >
        <FileText size={14} />
      </a>
      <a
        href={`/api/fiscal/nfe/${nfe.vendaId}/danfe`}
        download
        className="text-zinc-400 hover:text-red-500 transition-colors"
        title="Baixar DANFE"
      >
        <File size={14} />
      </a>
    </div>
  )}
</td>
```

---

### 3. Atualizar Storage (garantir paths corretos)

#### Arquivo: `src/lib/fiscal/storage.ts`

Verificar se retorna path relativo:

```typescript
import * as fs from 'fs'
import * as path from 'path'
import { FISCAL_ENV } from './env'

export function saveXml(cnpj: string, ref: string, xmlContent: string): string {
  const now = new Date()
  const yyyy = now.getFullYear()
  const mm = String(now.getMonth() + 1).padStart(2, '0')

  // Caminho completo
  const fullPath = path.join(FISCAL_ENV.storageRoot, cnpj, String(yyyy), mm, ref)

  // Criar diretórios
  if (!fs.existsSync(fullPath)) {
    fs.mkdirSync(fullPath, { recursive: true })
  }

  // Salvar XML
  const xmlFile = path.join(fullPath, 'nfe.xml')
  fs.writeFileSync(xmlFile, xmlContent, 'utf-8')

  // Retornar path RELATIVO (para salvar no banco)
  return path.join(cnpj, String(yyyy), mm, ref, 'nfe.xml')
}

export function getXmlPath(relativePath: string): string {
  return path.join(FISCAL_ENV.storageRoot, relativePath)
}
```

---

### 4. Tratar Erros Gracefully

#### Componente de Toast/Erro (opcional)

```tsx
const handleDownload = async (url: string, filename: string) => {
  try {
    const res = await fetch(url)
    if (!res.ok) {
      const json = await res.json()
      alert(`Erro: ${json.error}`)
      return
    }

    const blob = await res.blob()
    const link = document.createElement('a')
    link.href = URL.createObjectURL(blob)
    link.download = filename
    link.click()
  } catch (e) {
    alert('Erro ao baixar arquivo')
  }
}

// Usar em vez de <a href>:
<Button onClick={() => handleDownload(`/api/fiscal/nfe/${id}/xml`, `NFe-${numero}.xml`)}>
  Baixar XML
</Button>
```

---

## Validações

### Backend
- ✅ Verificar se NF-e existe no banco
- ✅ Verificar se arquivo existe no filesystem
- ✅ Retornar 404 se não encontrado
- ✅ Headers corretos (Content-Type, Content-Disposition)
- ✅ Filename dinâmico (número da NF-e)

### Frontend
- ✅ Mostrar botões apenas se AUTORIZADA
- ✅ Desabilitar se arquivo não disponível
- ✅ Feedback visual (loading/erro)

---

## Segurança

### Considerações
- ✅ Validar vendaId para evitar path traversal
- ✅ Verificar permissões de acesso (futuro: autenticação)
- ⚠️ **TODO:** Adicionar autenticação (NextAuth.js) antes de produção
- ⚠️ **TODO:** Validar se usuário tem acesso à venda

### Validação de Path

```typescript
// Evitar path traversal
const sanitizeVendaId = (id: string) => {
  if (!/^[a-zA-Z0-9_-]+$/.test(id)) {
    throw new Error('ID inválido')
  }
  return id
}
```

---

## Casos de Teste

### Teste 1: Download XML Autorizada
```
DADO uma NF-e autorizada
QUANDO clicar em "Baixar XML"
ENTÃO deve fazer download do arquivo NFe-{numero}.xml
```

### Teste 2: DANFE Disponível
```
DADO uma NF-e com DANFE gerado
QUANDO clicar em "Baixar DANFE"
ENTÃO deve fazer download do PDF
```

### Teste 3: NF-e Pendente
```
DADO uma NF-e com status PENDENTE
QUANDO abrir página de detalhes
ENTÃO não deve exibir botões de download
```

### Teste 4: Arquivo Não Encontrado
```
DADO uma NF-e autorizada mas XML deletado do servidor
QUANDO tentar baixar
ENTÃO deve exibir erro "Arquivo não encontrado"
```

---

## Melhorias Futuras

### Visualização Inline
- Abrir XML em modal (syntax highlight)
- Preview do DANFE em iframe

### Download em Lote
- Checkbox para selecionar múltiplas NF-e
- "Baixar selecionadas" → ZIP

### QR Code
- Gerar QR Code da chave de acesso
- Exibir na página de detalhes

---

## Checklist de Implementação

- [ ] Criar `app/api/fiscal/nfe/[vendaId]/xml/route.ts`
- [ ] Criar `app/api/fiscal/nfe/[vendaId]/danfe/route.ts`
- [ ] Atualizar `app/fiscal/[id]/page.tsx` (botões detalhes)
- [ ] Atualizar `app/fiscal/page.tsx` (ícones listagem)
- [ ] Testar download XML
- [ ] Testar download DANFE
- [ ] Testar erro (arquivo não encontrado)
- [ ] Validar headers HTTP
- [ ] Documentar endpoints

---

## Dependências

- ✅ SPEC #01 (Numeração) - para filename correto
- ✅ SPEC #02 (XML Completo) - para ter XML válido

## Desbloqueia

- ✅ Usabilidade do sistema
- ✅ Envio de NF-e para cliente (email)

---

**Próximo Passo:** Criar as rotas de API e adicionar botões no frontend.
