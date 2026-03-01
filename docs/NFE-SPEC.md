# Especificação Técnica - Módulo NF-e 100%

## Meta do Projeto
Completar o módulo de emissão de Nota Fiscal Eletrônica (NF-e) para deixá-lo 100% funcional e pronto para produção.

**Status Atual:** 65% ✅
**Meta:** 100% 🎯

---

## Arquitetura do Sistema

### Stack Tecnológico
- **Frontend:** Next.js 16 + React 19 + TypeScript
- **Backend:** Next.js API Routes + Prisma ORM
- **Database:** PostgreSQL 16
- **Fiscal Service:** PHP 8.2 + sped-nfe (NFePHP)
- **Worker:** Node.js (async processing com Outbox Pattern)
- **Infraestrutura:** Docker Compose (4 containers)

### Fluxo de Emissão
```
[Vendas Page]
  ↓ (click "Emitir NFe")
[POST /api/fiscal/nfe/{vendaId}/enviar]
  ↓ (cria OutboxJob PENDING)
[Worker Poll]
  ↓ (processa job)
[Fiscal Service PHP]
  ↓ (sped-nfe → SEFAZ)
[Atualiza NFe → AUTORIZADA]
  ↓
[Salva XML em /data/nfe]
```

### Estados da NF-e
```
PENDENTE → ASSINADA → ENVIADA → AUTORIZADA
                              ↓
                          REJEITADA
                              ↓
                          CANCELADA
```

---

## Roadmap de Desenvolvimento

### ✅ FASE 0 - Concluído (65%)
- [x] Infraestrutura Docker completa
- [x] Schema Prisma (NFe, NFeEvent, OutboxJob, FiscalConfig)
- [x] API Routes básicas
- [x] Worker assíncrono funcional
- [x] Frontend básico (listagem, detalhes, config)
- [x] Integração com sped-nfe (mock + produção)
- [x] Validações de negócio (rules.ts)
- [x] Construção de payload básico

### 🔴 FASE 1 - MVP Produção (Crítico)
**Meta:** Deixar o sistema pronto para emitir NF-e em produção real

#### 1.1 Numeração Sequencial ⭐⭐⭐
- [ ] Criar migration para tabela `NFeCounter`
- [ ] Implementar serviço de numeração com lock
- [ ] Integrar no worker antes da emissão
- [ ] Adicionar UI para visualizar/configurar numeração
- [ ] Testes de concorrência

**Spec:** [specs/01-numeracao-sequencial.md](specs/01-numeracao-sequencial.md)

#### 1.2 XML Completo NF-e 4.0 ⭐⭐⭐
- [ ] Implementar tag `<emit>` (emitente completo)
- [ ] Implementar tag `<dest>` (destinatário completo)
- [ ] Implementar tag `<det>` (itens com impostos)
- [ ] Implementar tag `<total>` (totalizadores)
- [ ] Implementar tag `<pag>` (forma de pagamento)
- [ ] Implementar tag `<infAdic>` (informações adicionais)
- [ ] Validar XML contra schema XSD

**Spec:** [specs/02-xml-completo.md](specs/02-xml-completo.md)

#### 1.3 Download XML/DANFE ⭐⭐
- [ ] Criar rota `GET /api/fiscal/nfe/[vendaId]/xml/download`
- [ ] Criar rota `GET /api/fiscal/nfe/[vendaId]/danfe/download`
- [ ] Adicionar botões no frontend (detalhes)
- [ ] Tratar erros (arquivo não encontrado)

**Spec:** [specs/03-downloads.md](specs/03-downloads.md)

#### 1.4 Validação de Certificado ⭐⭐
- [ ] Validar formato PFX no upload
- [ ] Testar senha antes de salvar
- [ ] Extrair e exibir dados do certificado (CNPJ, validade)
- [ ] Alertar sobre certificados próximos do vencimento
- [ ] Impedir emissão com certificado expirado

**Spec:** [specs/04-validacao-certificado.md](specs/04-validacao-certificado.md)

---

### 🟡 FASE 2 - Produção Completa (Importante)

#### 2.1 Cancelamento de NF-e ⭐⭐
- [ ] API: `POST /api/fiscal/nfe/[vendaId]/cancelar`
- [ ] Fiscal Service: implementar cancelamento SEFAZ
- [ ] Worker: job `CANCELAR_NFE`
- [ ] Frontend: botão cancelar + modal de confirmação
- [ ] Validar regras (apenas AUTORIZADA, até 24h)

**Spec:** [specs/05-cancelamento.md](specs/05-cancelamento.md)

#### 2.2 Sincronização em Tempo Real ⭐
- [ ] Adicionar polling na página de detalhes
- [ ] Atualizar status automaticamente
- [ ] Indicador visual "processando..."
- [ ] Notificação quando concluir

**Spec:** [specs/06-sync-realtime.md](specs/06-sync-realtime.md)

#### 2.3 Status NFe em Vendas ⭐
- [ ] Adicionar coluna `nfe` na query de vendas
- [ ] Badge visual: Sem NFe / Pendente / Autorizada / Rejeitada
- [ ] Link direto para detalhes da NFe
- [ ] Desabilitar botão se já autorizada

**Spec:** [specs/07-status-vendas.md](specs/07-status-vendas.md)

#### 2.4 Filtros e Busca ⭐
- [ ] Filtro por status (multi-select)
- [ ] Busca por chave de acesso
- [ ] Filtro por período (data inicial/final)
- [ ] Busca por nome do cliente
- [ ] Exportar CSV da listagem

**Spec:** [specs/08-filtros-busca.md](specs/08-filtros-busca.md)

---

### 🟢 FASE 3 - Evolução (Desejável)

#### 3.1 Carta de Correção Eletrônica
**Spec:** [specs/09-cce.md](specs/09-cce.md)

#### 3.2 Inutilização de Numeração
**Spec:** [specs/10-inutilizacao.md](specs/10-inutilizacao.md)

#### 3.3 Consulta Status SEFAZ
**Spec:** [specs/11-consulta-sefaz.md](specs/11-consulta-sefaz.md)

#### 3.4 Contingência Offline
**Spec:** [specs/12-contingencia.md](specs/12-contingencia.md)

---

## Checklist de Progresso

### Infraestrutura
- [x] Docker Compose configurado
- [x] PostgreSQL rodando
- [x] Fiscal Service (PHP) rodando
- [x] Worker rodando
- [x] Volumes persistentes (XMLs, certificados)

### Backend
- [x] Schema Prisma completo
- [x] API Routes básicas
- [ ] Numeração sequencial
- [ ] Rotas de download
- [ ] Rota de cancelamento
- [x] Validações de negócio
- [x] Construção de payload

### Fiscal Service (PHP)
- [x] Integração sped-nfe
- [x] Mock para homologação
- [ ] XML completo (todas as tags)
- [ ] Cancelamento SEFAZ
- [x] Geração de DANFE
- [x] Storage de XMLs

### Worker
- [x] Polling funcional
- [x] Job EMITIR_NFE
- [ ] Job CANCELAR_NFE
- [x] Retry automático
- [x] Lock distribuído

### Frontend
- [x] Página de listagem
- [x] Página de detalhes
- [x] Página de configuração
- [x] Botão emitir em vendas
- [ ] Botões de download
- [ ] Botão de cancelamento
- [ ] Filtros e busca
- [ ] Sync em tempo real

### Validações e Testes
- [x] Validação de CPF
- [x] Gate de emissão
- [ ] Validação de certificado
- [ ] Testes de numeração concorrente
- [ ] Testes E2E de emissão
- [ ] Testes de cancelamento

---

## Métricas de Qualidade

### Cobertura de Funcionalidades
- **Atual:** 65%
- **Após Fase 1:** 85%
- **Após Fase 2:** 95%
- **Após Fase 3:** 100%

### Prioridade de Implementação
1. **Numeração Sequencial** (sem isso, não pode produção)
2. **XML Completo** (sem isso, SEFAZ rejeita)
3. **Validação Certificado** (segurança)
4. **Downloads** (usabilidade)
5. **Cancelamento** (operacional)
6. **Demais features** (melhorias)

---

## Contexto Técnico para Retomada

### Arquivos Principais
```
app/
├── api/fiscal/
│   ├── nfe/route.ts                    # GET (listar)
│   ├── nfe/[vendaId]/route.ts          # GET (detalhes)
│   ├── nfe/[vendaId]/enviar/route.ts   # POST (enfileirar)
│   ├── config/route.ts                 # GET/PUT (config)
│   └── certificado/route.ts            # GET/POST (upload cert)
├── fiscal/
│   ├── page.tsx                        # Listagem NF-e
│   ├── [id]/page.tsx                   # Detalhes NF-e
│   └── config/page.tsx                 # Configuração
└── vendas/page.tsx                     # Botão "Emitir NFe"

src/
├── lib/fiscal/
│   ├── client.ts                       # HTTP client p/ fiscal-service
│   ├── payload.ts                      # Construção payload NF-e
│   ├── rules.ts                        # Validações de negócio
│   ├── storage.ts                      # Salvar XMLs
│   └── env.ts                          # Variáveis de ambiente
└── worker/
    ├── processor.ts                    # Processa jobs (EMITIR_NFE)
    ├── claim.ts                        # Claim jobs com lock
    └── worker.ts                       # Main worker loop

fiscal-service/
├── src/
│   ├── NfeService.php                  # Lógica de emissão
│   └── NfeController.php               # Rotas HTTP
└── public/index.php                    # Entry point

prisma/
└── schema.prisma                       # Models: NFe, NFeEvent, OutboxJob, FiscalConfig
```

### Variáveis de Ambiente
```bash
DATABASE_URL=postgresql://...
FISCAL_SERVICE_URL=http://fiscal-service:8080
FISCAL_API_KEY=***
NFE_STORAGE_ROOT=/data/nfe
WORKER_POLL_MS=2000
CERT_PASSWORD=***
```

### Estado do Banco
```sql
-- Tabelas principais
NFe            # Notas fiscais
NFeEvent       # Log de eventos
OutboxJob      # Fila de jobs assíncronos
FiscalConfig   # Configuração fiscal (única)
Venda          # Vendas (1:1 com NFe)
Cliente        # CPF, endereço
Moto           # Chassi, NCM
```

---

## Como Retomar o Desenvolvimento

1. **Ler esta spec** (`docs/NFE-SPEC.md`)
2. **Verificar última feature implementada** (ver commits + TODOs)
3. **Escolher próxima spec** (ordem: FASE 1 → FASE 2 → FASE 3)
4. **Ler spec detalhada** em `docs/specs/{numero}-{nome}.md`
5. **Implementar conforme spec**
6. **Marcar como concluído** neste arquivo
7. **Commitar com mensagem:** `feat(nfe): {descrição} - closes spec #{numero}`

---

## Convenções de Código

### Commits
- `feat(nfe): adiciona numeração sequencial`
- `fix(nfe): corrige validação de certificado`
- `docs(nfe): atualiza spec de cancelamento`
- `test(nfe): adiciona testes de emissão`

### Nomenclatura
- **API Routes:** kebab-case (`nfe/[vendaId]/enviar`)
- **Componentes:** PascalCase (`FiscalConfigPage`)
- **Funções:** camelCase (`buildNFePayload`)
- **Constantes:** UPPER_SNAKE_CASE (`NFE_STORAGE_ROOT`)

### Tipos TypeScript
- Sempre tipar parâmetros e retornos
- Usar interfaces para payloads
- Evitar `any` (usar `unknown` se necessário)

---

## Referências

### Documentação Oficial
- [Manual NF-e 7.0](http://www.nfe.fazenda.gov.br/portal/principal.aspx)
- [NFePHP Docs](https://nfephp-org.github.io/sped-nfe/)
- [Next.js 16 Docs](https://nextjs.org/docs)
- [Prisma Docs](https://www.prisma.io/docs)

### Schemas XML
- `/fiscal-service/sped-nfe-master/schemas/`
- XSD NF-e 4.0

---

**Última Atualização:** 2026-02-28
**Próximo Passo:** Implementar Fase 1.1 - Numeração Sequencial
