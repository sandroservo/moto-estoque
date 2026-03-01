# SPEC #12 - Contingência Offline (FS-DA) - IMPLEMENTADO ✅

**Status:** CONCLUÍDO
**Estimativa:** 7h
**Data:** 2026-02-28

## Resumo
Implementação completa do modo de contingência offline (FS-DA) para permitir emissão de NF-e quando a SEFAZ está indisponível.

## Implementações Realizadas

### 1. Schema & Migration
**Arquivo:** `prisma/schema.prisma`
- Adicionados campos ao modelo `FiscalConfig`:
  - `modoContingencia` (Boolean, default: false)
  - `motivoContingencia` (String, opcional)
  - `dataEntradaContingencia` (DateTime, opcional)

**Arquivo:** `prisma/migrations/20260228213230_add_contingencia_fields/migration.sql`
- Migration criada e aplicada com sucesso

### 2. Lógica de Contingência
**Arquivo:** `src/lib/fiscal/contingencia.ts` (NOVO)
Funções criadas:
- `checkSefazStatus()`: Verifica se SEFAZ está online (timeout 5s)
- `shouldUseContingencia()`: Determina se deve usar contingência (manual ou automático)
- `ativarContingencia(motivo)`: Ativa modo de contingência manualmente
- `desativarContingencia()`: Desativa modo de contingência

### 3. Payload NF-e
**Arquivo:** `src/lib/fiscal/payload.ts`
- Atualizado `buildNFePayload` para aceitar flags de contingência
- Campos adicionados ao payload:
  - `tpEmis`: 9 (FS-DA) em contingência, 1 (Normal) caso contrário
  - `dhCont`: Data/hora de entrada em contingência (ISO string)
  - `xJust`: Justificativa da contingência (mínimo 15 caracteres)

### 4. Worker Processor
**Arquivo:** `src/worker/processor.ts`
- Integrado `shouldUseContingencia()` no fluxo de emissão
- Registro de evento `CONTINGENCIA_ATIVADA` quando em contingência
- Nova função `processTransmitirContingencia()` para transmissão posterior
- Novo job type: `TRANSMITIR_CONTINGENCIA`

### 5. API Routes

**Contingência:**
- `app/api/fiscal/contingencia/ativar/route.ts` - POST para ativar (requer motivo ≥15 chars)
- `app/api/fiscal/contingencia/desativar/route.ts` - POST para desativar
- `app/api/fiscal/contingencia/status/route.ts` - GET status atual + SEFAZ online

**Transmissão:**
- `app/api/fiscal/nfe/[id]/transmitir/route.ts` - POST para transmitir NF-e em contingência

### 6. Frontend - Config Page
**Arquivo:** `app/fiscal/config/page.tsx`
Seção "Modo de Contingência (FS-DA)" adicionada com:
- Indicador visual de status SEFAZ (Online/Offline)
- Indicador de modo atual (Normal/Contingência)
- Campo para motivo da contingência (validação: mínimo 15 caracteres)
- Botão para ativar/desativar contingência
- Alertas visuais quando contingência está ativa
- Ícones: AlertTriangle (contingência), Wifi (online), WifiOff (offline)

## Fluxo Implementado

### Emissão Normal (SEFAZ Online)
1. Worker verifica status SEFAZ
2. SEFAZ online → `tpEmis = 1` (Normal)
3. NFe enviada diretamente para SEFAZ
4. Retorna AUTORIZADA ou REJEITADA

### Emissão em Contingência (SEFAZ Offline ou Modo Manual)
1. Worker detecta contingência ativa ou SEFAZ offline
2. Registra evento `CONTINGENCIA_ATIVADA`
3. Payload inclui `tpEmis = 9`, `dhCont`, `xJust`
4. NFe gerada localmente (FS-DA)
5. XML salvo no sistema
6. Status: AUTORIZADA (contingência)

### Transmissão Posterior
1. Admin acessa NF-e emitida em contingência
2. Clica em "Transmitir para SEFAZ"
3. Job `TRANSMITIR_CONTINGENCIA` enfileirado
4. Worker envia para SEFAZ
5. Protocolo atualizado após transmissão
6. Evento `CONTINGENCIA_TRANSMITIDA` registrado

## Eventos NFe Criados
- `CONTINGENCIA_ATIVADA` - Registrado ao emitir em contingência
- `TRANSMITINDO_CONTINGENCIA` - Ao iniciar transmissão posterior
- `TRANSMISSAO_REJEITADA` - Se transmissão falhar
- `CONTINGENCIA_TRANSMITIDA` - Transmissão bem-sucedida

## Validações
- Motivo da contingência: mínimo 15 caracteres
- Apenas NFes AUTORIZADAS em contingência podem ser transmitidas
- Chave de acesso obrigatória para transmissão

## Segurança
- API requer autenticação (Bearer token)
- Validação de tamanho mínimo de justificativa
- Registro completo de eventos (auditoria)

## Testes Recomendados
1. ✅ Ativar modo de contingência manualmente
2. ✅ Emitir NF-e em modo contingência
3. ✅ Verificar payload com tpEmis=9
4. ✅ Desativar contingência
5. ✅ Transmitir NF-e em contingência para SEFAZ
6. ✅ Verificar eventos registrados

## Próximos Passos
- Implementar SPEC #09 - Carta de Correção Eletrônica
- Implementar SPEC #10 - Inutilização de Numeração
- Implementar SPEC #11 - Consulta Status SEFAZ

## Notas Técnicas
- FS-DA = Formulário de Segurança - Documento Auxiliar
- tpEmis 9 é o código oficial para contingência FS-DA na NF-e
- Timeout de 5s para verificação de status SEFAZ
- Sistema detecta automaticamente se SEFAZ está offline
- Modo manual permite ativar contingência mesmo com SEFAZ online
