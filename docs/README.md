# 📚 Documentação do Módulo NF-e

## Visão Geral

Esta pasta contém toda a documentação **spec-driven** do desenvolvimento do módulo de Nota Fiscal Eletrônica (NF-e) do sistema MotoGest.

## Estrutura de Documentos

### 📋 [NFE-SPEC.md](NFE-SPEC.md)
**Documento principal** com overview completo do projeto:
- Arquitetura do sistema
- Roadmap de desenvolvimento (Fases 1-3)
- Checklist geral de progresso
- Contexto técnico para retomada
- Convenções de código

**Leia este documento PRIMEIRO** ao retomar o desenvolvimento.

---

### 📊 [PROGRESS.md](PROGRESS.md)
**Rastreamento de progresso** atualizado diariamente:
- Status de cada SPEC
- Percentual de conclusão por fase
- Próximos passos imediatos
- Notas de desenvolvimento
- Decisões técnicas

**Atualize este documento** após completar cada tarefa.

---

### 📁 [specs/](specs/)
**Especificações detalhadas** de cada feature:

#### Fase 1 - MVP Produção (Crítico)
- **[01-numeracao-sequencial.md](specs/01-numeracao-sequencial.md)** ⭐⭐⭐
  - Controle sequencial de números de NF-e
  - Thread-safe com transações Prisma
  - 4h de desenvolvimento

- **[02-xml-completo.md](specs/02-xml-completo.md)** ⭐⭐⭐
  - Geração de XML NF-e 4.0 completo
  - Todas as tags obrigatórias (emit, dest, det, total, pag)
  - 8h de desenvolvimento

- **[03-downloads.md](specs/03-downloads.md)** ⭐⭐
  - Download de XML e DANFE (PDF)
  - Rotas de API + botões frontend
  - 2h de desenvolvimento

- **[04-validacao-certificado.md](specs/04-validacao-certificado.md)** ⭐⭐
  - Validação de certificado A1 (PFX)
  - Extração de CNPJ, validade
  - Alertas de vencimento
  - 3h de desenvolvimento

#### Fase 2 - Produção Completa (Importante)
- SPEC #05 - Cancelamento de NF-e (TBD)
- SPEC #06 - Sincronização em Tempo Real (TBD)
- SPEC #07 - Status NFe em Vendas (TBD)
- SPEC #08 - Filtros e Busca (TBD)

#### Fase 3 - Evolução (Desejável)
- SPEC #09 - Carta de Correção Eletrônica (TBD)
- SPEC #10 - Inutilização de Numeração (TBD)
- SPEC #11 - Consulta Status SEFAZ (TBD)
- SPEC #12 - Contingência Offline (TBD)

---

## Como Usar esta Documentação

### 🚀 Ao Iniciar uma Nova Feature

1. **Ler a SPEC correspondente** em `specs/{numero}-{nome}.md`
2. **Seguir o checklist** item por item
3. **Implementar conforme exemplos de código** fornecidos
4. **Rodar os casos de teste** descritos
5. **Marcar como concluído** em [PROGRESS.md](PROGRESS.md)
6. **Commitar** com mensagem: `feat(nfe): {descrição} - closes spec #{numero}`

### 🔄 Ao Retomar o Desenvolvimento

1. **Ler** [NFE-SPEC.md](NFE-SPEC.md) para contexto geral
2. **Verificar** [PROGRESS.md](PROGRESS.md) para ver última tarefa
3. **Escolher próxima SPEC** (seguir ordem de dependências)
4. **Implementar** seguindo a spec detalhada

### ✅ Ao Concluir uma Feature

1. **Atualizar PROGRESS.md:**
   ```markdown
   **Status:** ✅ Concluído
   **Data:** 2026-02-28
   **Commit:** abc1234
   ```

2. **Marcar checklist** na spec:
   ```markdown
   - [x] Item 1 ✅
   - [x] Item 2 ✅
   ```

3. **Commitar documentação:**
   ```bash
   git add docs/
   git commit -m "docs(nfe): atualiza progresso - spec #01 concluída"
   ```

---

## Estrutura de Cada SPEC

Toda spec segue o mesmo formato:

```markdown
# SPEC #XX - Nome da Feature

**Status:** 🔴/🟡/✅
**Prioridade:** ⭐⭐⭐
**Estimativa:** Xh

## Objetivo
Descrição clara do que será implementado

## Problema Atual
O que não funciona hoje

## Solução Proposta
Como será implementado (código + exemplos)

## Casos de Teste
Cenários de validação

## Checklist de Implementação
- [ ] Tarefa 1
- [ ] Tarefa 2

## Dependências
Quais SPECs precisam estar prontas

## Desbloqueia
Quais SPECs podem ser feitas após esta
```

---

## Convenções

### Status
- 🔴 **Não Iniciado** - Nenhum código implementado
- 🟡 **Em Progresso** - Parcialmente implementado
- ✅ **Concluído** - Implementado e testado

### Prioridade
- ⭐⭐⭐ **Crítica** - Bloqueia produção
- ⭐⭐ **Alta** - Importante para produção
- ⭐ **Média** - Melhoria de UX
- ⚪ **Baixa** - Feature avançada

### Commits
```
feat(nfe): adiciona numeração sequencial
fix(nfe): corrige validação de certificado
docs(nfe): atualiza spec de cancelamento
test(nfe): adiciona testes de emissão
```

---

## Arquitetura de Arquivos

```
moto-estoque/
├── docs/                           # 📚 VOCÊ ESTÁ AQUI
│   ├── README.md                   # Este arquivo
│   ├── NFE-SPEC.md                 # Overview completo
│   ├── PROGRESS.md                 # Rastreamento
│   └── specs/                      # Specs detalhadas
│       ├── 01-numeracao-sequencial.md
│       ├── 02-xml-completo.md
│       ├── 03-downloads.md
│       └── 04-validacao-certificado.md
│
├── app/                            # Frontend + API Routes
│   ├── api/fiscal/                 # API NF-e
│   └── fiscal/                     # Páginas NF-e
│
├── src/                            # Backend Logic
│   ├── lib/fiscal/                 # Helpers NF-e
│   └── worker/                     # Processamento assíncrono
│
├── fiscal-service/                 # Serviço PHP
│   └── src/NfeService.php          # Lógica de emissão
│
└── prisma/
    └── schema.prisma               # Models
```

---

## Dependências entre SPECs

```mermaid
graph TD
    A[SPEC #01 Numeração] --> B[SPEC #02 XML Completo]
    B --> C[SPEC #03 Downloads]
    B --> D[SPEC #05 Cancelamento]
    A -.-> E[SPEC #04 Validação Cert]
    B --> F[SPEC #09 CC-e]
    A --> G[SPEC #10 Inutilização]
```

**Ordem Sugerida:**
1. SPEC #01 e #04 (paralelo)
2. SPEC #02
3. SPEC #03
4. SPEC #05+
5. Demais features

---

## Ferramentas de Apoio

### Validação de XML
```bash
docker exec moto-estoque-fiscal php test-xml.php
```

### Consultar Numeração
```bash
curl http://localhost:3000/api/fiscal/numeracao
```

### Logs do Worker
```bash
docker logs -f moto-estoque-worker
```

### Prisma Studio
```bash
npx prisma studio
```

---

## Referências Externas

### Documentação Oficial
- [Manual NF-e 7.0](http://www.nfe.fazenda.gov.br/portal/principal.aspx)
- [NFePHP Documentation](https://nfephp-org.github.io/sped-nfe/)
- [Layout NF-e 4.0](http://www.nfe.fazenda.gov.br/portal/listaConteudo.aspx?tipoConteudo=/fNByYJdJU=)

### Tabelas de Códigos
- [Códigos IBGE (Municípios)](https://www.ibge.gov.br/explica/codigos-dos-municipios.php)
- [Tabela NCM](https://www.gov.br/receitafederal/pt-br/assuntos/aduana-e-comercio-exterior/manuais/nomenclatura-comum-do-mercosul-ncm)
- [CST/CSOSN (Tributação)](https://www.nfe.fazenda.gov.br/portal/listaConteudo.aspx?tipoConteudo=tW+YMyk/50s=)

---

## Suporte

Para dúvidas sobre esta documentação ou o desenvolvimento:

1. **Revisar** [NFE-SPEC.md](NFE-SPEC.md) para contexto
2. **Consultar** a spec específica em `specs/`
3. **Verificar** código existente (comentários inline)
4. **Testar** em ambiente de homologação

---

**Última Atualização:** 2026-02-28
**Mantenedor:** Claude Code
