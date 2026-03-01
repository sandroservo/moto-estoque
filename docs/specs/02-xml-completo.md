# SPEC #02 - XML Completo NF-e 4.0

**Status:** 🔴 Não Implementado
**Prioridade:** ⭐⭐⭐ Crítica
**Estimativa:** 8h

---

## Objetivo

Gerar XML da NF-e 4.0 com **todas as tags obrigatórias** conforme layout oficial da SEFAZ, para que seja aceito em produção.

## Problema Atual

```php
// fiscal-service/src/NfeService.php:191-226
private function buildNFeXml(array $payload, array $config): string
{
    $make = new \NFePHP\NFe\Make();

    // ❌ Só gera a tag <ide>
    $make->tagide($std);

    return $make->getXML();  // XML INCOMPLETO!
}
```

Isso causa:
- ❌ SEFAZ rejeita (faltam tags obrigatórias)
- ❌ Não passa na validação XSD
- ❌ Não pode ser usado em produção

---

## Estrutura XML NF-e 4.0 Completa

```xml
<?xml version="1.0" encoding="UTF-8"?>
<nfeProc versao="4.00">
  <NFe>
    <infNFe versao="4.00" Id="NFe...">
      <ide>        <!-- ✅ JÁ IMPLEMENTADO -->
      <emit>       <!-- ❌ FALTA -->
      <dest>       <!-- ❌ FALTA -->
      <det nItem="1"> <!-- ❌ FALTA -->
        <prod>
        <imposto>
      </det>
      <total>      <!-- ❌ FALTA -->
      <transp>     <!-- ❌ FALTA -->
      <pag>        <!-- ❌ FALTA -->
      <infAdic>    <!-- ❌ FALTA (opcional) -->
    </infNFe>
    <Signature>  <!-- ✅ JÁ ASSINADO -->
  </NFe>
  <protNFe>    <!-- ✅ SEFAZ ADICIONA -->
</nfeProc>
```

---

## Implementação Detalhada

### Arquivo: `fiscal-service/src/NfeService.php`

Substituir completamente o método `buildNFeXml()`:

```php
private function buildNFeXml(array $payload, array $config): string
{
    $make = new \NFePHP\NFe\Make();
    $emit = $payload['emitente'];
    $dest = $payload['destinatario'];
    $itens = $payload['itens'];
    $pag = $payload['pagamento'];

    // ========================================
    // 1. TAG: infNFe
    // ========================================
    $std = new \stdClass();
    $std->versao = '4.00';
    $std->Id = null;  // Será preenchido automaticamente
    $std->pk_nItem = null;
    $make->taginfNFe($std);

    // ========================================
    // 2. TAG: ide (Identificação)
    // ========================================
    $std = new \stdClass();
    $std->cUF = $this->getUfCode($emit['uf']);
    $std->cNF = str_pad(rand(1, 99999999), 8, '0', STR_PAD_LEFT);
    $std->natOp = 'VENDA DE MERCADORIA';
    $std->mod = 55;
    $std->serie = $payload['serie'];
    $std->nNF = $payload['numero'];
    $std->dhEmi = date('c');
    $std->dhSaiEnt = date('c');  // Data de saída
    $std->tpNF = 1;  // 1=Saída
    $std->idDest = 1;  // 1=Operação interna
    $std->cMunFG = $this->getMunicipioCodigo($emit['municipio'] ?? '', $emit['uf']);
    $std->tpImp = 1;  // 1=DANFE retrato
    $std->tpEmis = 1;  // 1=Emissão normal
    $std->cDV = 0;  // Será calculado
    $std->tpAmb = $payload['ambiente'];
    $std->finNFe = 1;  // 1=NF-e normal
    $std->indFinal = 1;  // 1=Consumidor final
    $std->indPres = 1;  // 1=Operação presencial
    $std->procEmi = 0;  // 0=Emissão própria
    $std->verProc = '1.0.0';
    $make->tagide($std);

    // ========================================
    // 3. TAG: emit (Emitente)
    // ========================================
    $std = new \stdClass();
    $std->xNome = $emit['razaoSocial'];
    $std->xFant = $emit['nomeFantasia'] ?? $emit['razaoSocial'];
    $std->IE = $emit['inscEstadual'] ?: 'ISENTO';
    $std->CRT = $emit['crt'];  // 1=Simples Nacional
    $std->CNPJ = $emit['cnpj'];
    $make->tagemit($std);

    // Endereço do Emitente
    $std = new \stdClass();
    $std->xLgr = $emit['logradouro'] ?: 'NAO INFORMADO';
    $std->nro = $emit['numero'] ?: 'S/N';
    $std->xBairro = $emit['bairro'] ?: 'NAO INFORMADO';
    $std->cMun = $this->getMunicipioCodigo($emit['municipio'] ?? '', $emit['uf']);
    $std->xMun = $emit['municipio'] ?: 'NAO INFORMADO';
    $std->UF = $emit['uf'];
    $std->CEP = str_pad($emit['cep'], 8, '0', STR_PAD_LEFT);
    $std->cPais = 1058;  // Brasil
    $std->xPais = 'BRASIL';
    $make->tagenderEmit($std);

    // ========================================
    // 4. TAG: dest (Destinatário)
    // ========================================
    $std = new \stdClass();
    $std->xNome = $dest['nome'];
    $std->indIEDest = 9;  // 9=Não contribuinte
    $std->CPF = $dest['cpf'];
    $make->tagdest($std);

    // Endereço do Destinatário
    $std = new \stdClass();
    $std->xLgr = $dest['logradouro'];
    $std->nro = $dest['numero'];
    $std->xBairro = $dest['bairro'];
    $std->cMun = $this->getMunicipioCodigo($dest['municipio'], $dest['uf']);
    $std->xMun = $dest['municipio'];
    $std->UF = $dest['uf'];
    $std->CEP = str_pad($dest['cep'], 8, '0', STR_PAD_LEFT);
    $std->cPais = 1058;
    $std->xPais = 'BRASIL';
    $make->tagenderDest($std);

    // ========================================
    // 5. TAG: det (Itens/Produtos)
    // ========================================
    foreach ($itens as $i => $item) {
        $nItem = $i + 1;

        // Produto
        $std = new \stdClass();
        $std->item = $nItem;
        $std->cProd = 'MOTO-' . ($item['chassi'] ?? $nItem);
        $std->cEAN = 'SEM GTIN';
        $std->xProd = $item['descricao'];
        $std->NCM = $item['ncm'];
        $std->CFOP = $item['cfop'];
        $std->uCom = $item['unidade'];
        $std->qCom = $item['quantidade'];
        $std->vUnCom = number_format($item['valorUnitario'], 2, '.', '');
        $std->vProd = number_format($item['valorTotal'], 2, '.', '');
        $std->cEANTrib = 'SEM GTIN';
        $std->uTrib = $item['unidade'];
        $std->qTrib = $item['quantidade'];
        $std->vUnTrib = number_format($item['valorUnitario'], 2, '.', '');
        $std->indTot = 1;  // 1=Compõe total
        $make->tagprod($std);

        // Veículo (específico para motos/carros)
        if (isset($item['chassi'])) {
            $std = new \stdClass();
            $std->item = $nItem;
            $std->tpOp = 1;  // 1=Venda concessionária
            $std->chassi = $item['chassi'];
            $std->cCor = '01';  // Código DENATRAN (ver tabela)
            $std->xCor = $item['cor'] ?? 'PRETA';
            $std->pot = '0';  // Potência (opcional)
            $std->cilin = '0';  // Cilindradas (opcional)
            $std->pesoL = '0';
            $std->pesoB = '0';
            $std->nSerie = $item['chassi'];
            $std->tpComb = '03';  // 03=Gasolina (ver tabela)
            $std->nMotor = 'NAO INFORMADO';
            $std->CMT = '0';
            $std->dist = '0';
            $std->anoMod = $item['ano'] ?? date('Y');
            $std->anoFab = $item['anoFab'] ?? $item['ano'] ?? date('Y');
            $std->tpPint = '0';
            $std->tpVeic = '02';  // 02=Motocicleta (ver tabela)
            $std->espVeic = 1;  // 1=Passageiro
            $std->VIN = 'R';  // Remarcado
            $std->condVeic = 1;  // 1=Acabado
            $std->cMod = '000000';
            $make->tagveicProd($std);
        }

        // Impostos
        $std = new \stdClass();
        $std->item = $nItem;
        $std->vTotTrib = 0.00;  // Tributos aproximados (Lei 12.741)
        $make->tagimposto($std);

        // ICMS - Simples Nacional
        $std = new \stdClass();
        $std->item = $nItem;
        $std->orig = 0;  // 0=Nacional
        $std->CSOSN = $item['csosn'];  // Ex: 102 (sem permissão crédito)
        $make->tagICMSSN($std);

        // PIS (para Simples Nacional: não tributado)
        $std = new \stdClass();
        $std->item = $nItem;
        $std->CST = '49';  // Outras operações
        $make->tagPISOutr($std);

        // COFINS (para Simples Nacional: não tributado)
        $std = new \stdClass();
        $std->item = $nItem;
        $std->CST = '49';
        $make->tagCOFINSOutr($std);
    }

    // ========================================
    // 6. TAG: total (Totalizadores)
    // ========================================
    $vProd = array_sum(array_column($itens, 'valorTotal'));
    $vNF = $vProd;

    $std = new \stdClass();
    $std->vBC = 0.00;
    $std->vICMS = 0.00;
    $std->vICMSDeson = 0.00;
    $std->vFCP = 0.00;
    $std->vBCST = 0.00;
    $std->vST = 0.00;
    $std->vFCPST = 0.00;
    $std->vFCPSTRet = 0.00;
    $std->vProd = number_format($vProd, 2, '.', '');
    $std->vFrete = 0.00;
    $std->vSeg = 0.00;
    $std->vDesc = 0.00;
    $std->vII = 0.00;
    $std->vIPI = 0.00;
    $std->vIPIDevol = 0.00;
    $std->vPIS = 0.00;
    $std->vCOFINS = 0.00;
    $std->vOutro = 0.00;
    $std->vNF = number_format($vNF, 2, '.', '');
    $std->vTotTrib = 0.00;
    $make->tagICMSTot($std);

    // ========================================
    // 7. TAG: transp (Transporte)
    // ========================================
    $std = new \stdClass();
    $std->modFrete = 9;  // 9=Sem frete
    $make->tagtransp($std);

    // ========================================
    // 8. TAG: pag (Pagamento)
    // ========================================
    $std = new \stdClass();
    $std->vTroco = 0.00;
    $make->tagpag($std);

    $std = new \stdClass();
    $std->tPag = $pag['forma'];  // 01=Dinheiro, 03=Cartão, etc
    $std->vPag = number_format($pag['valor'], 2, '.', '');
    $make->tagdetPag($std);

    // ========================================
    // 9. TAG: infAdic (Informações Adicionais)
    // ========================================
    $std = new \stdClass();
    $std->infCpl = 'Venda de motocicleta - Sistema MotoGest';
    $make->taginfAdic($std);

    // ========================================
    // 10. Gerar XML
    // ========================================
    return $make->getXML();
}
```

---

### Método Auxiliar: Código IBGE do Município

```php
private function getMunicipioCodigo(string $municipio, string $uf): string
{
    // Simplificado - em produção, usar tabela completa do IBGE
    // Referência: https://www.ibge.gov.br/explica/codigos-dos-municipios.php

    $codigos = [
        'Sao Luis/MA' => '2111300',
        'Imperatriz/MA' => '2105302',
        'Sao Paulo/SP' => '3550308',
        'Rio de Janeiro/RJ' => '3304557',
        // ... adicionar demais municípios
    ];

    $key = "{$municipio}/{$uf}";
    return $codigos[$key] ?? '9999999';  // Código genérico se não encontrar
}
```

**⚠️ IMPORTANTE:** Em produção, use tabela completa do IBGE ou API.

---

## Atualizar Payload (TypeScript)

### Arquivo: `src/lib/fiscal/payload.ts`

Adicionar campos no payload:

```typescript
export function buildNFePayload(venda: VendaPayload, config: FiscalConfigPayload) {
  // ... código existente ...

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
      municipio: config.municipio || 'NAO INFORMADO',
      cep: (config.cep || '').replace(/\D/g, '').padStart(8, '0'),
      bairro: config.bairro || 'NAO INFORMADO',
      logradouro: config.logradouro || 'NAO INFORMADO',
      numero: config.numero || 'S/N',
    },

    destinatario: dest,

    itens: [
      {
        descricao: `${venda.moto.marca} ${venda.moto.modelo} ${venda.moto.ano}`,
        ncm: venda.moto.ncm || config.ncmPadrao,
        cfop: config.cfopPadrao,
        unidade: 'UN',
        quantidade: 1,
        valorUnitario: valorProd,
        valorTotal: valorProd,
        csosn: config.csosnPadrao,
        chassi: venda.moto.chassi,
        ano: venda.moto.ano,
        anoFab: venda.moto.ano,  // Assumir mesmo ano
        cor: venda.moto.cor,
      },
    ],

    pagamento: {
      forma: mapFormaPgto(venda.formaPgto),
      valor: valorProd,
    },
  }
}
```

---

## Validação de XML

### Script de Teste (PHP)

```php
// fiscal-service/test-xml.php
require_once __DIR__ . '/sped-nfe-master/vendor/autoload.php';

$xml = file_get_contents(__DIR__ . '/test-nfe.xml');

try {
    $validator = new \NFePHP\NFe\Common\Validator($xml);
    $result = $validator->isValid();

    if ($result) {
        echo "✅ XML VÁLIDO!\n";
    } else {
        echo "❌ XML INVÁLIDO:\n";
        print_r($validator->getErrors());
    }
} catch (Exception $e) {
    echo "❌ ERRO: " . $e->getMessage() . "\n";
}
```

Rodar:
```bash
docker exec moto-estoque-fiscal php test-xml.php
```

---

## Tabelas de Referência

### Códigos de Forma de Pagamento
```typescript
01 - Dinheiro
02 - Cheque
03 - Cartão de Crédito
04 - Cartão de Débito
05 - Crédito Loja
10 - Vale Alimentação
11 - Vale Refeição
12 - Vale Presente
13 - Vale Combustível
15 - Boleto Bancário
17 - PIX
90 - Sem pagamento
99 - Outros
```

### Tipo de Veículo
```
02 - Motocicleta
03 - Motoneta
04 - Ciclomotor
05 - Triciclo
06 - Automóvel
```

### Tipo de Combustível
```
01 - Álcool
02 - Gasolina
03 - Diesel
16 - Elétrico
```

---

## Casos de Teste

### Teste 1: XML Básico Válido
```
DADO uma venda simples com moto
QUANDO gerar o XML
ENTÃO deve passar na validação XSD
E conter todas as tags obrigatórias
```

### Teste 2: Envio para SEFAZ Homologação
```
DADO um XML completo
QUANDO enviar para SEFAZ homologação
ENTÃO deve retornar status 100 (Autorizada)
OU status específico de erro (ex: 539 - Duplicidade)
```

### Teste 3: Múltiplos Itens
```
DADO uma venda com 2 motos
QUANDO gerar o XML
ENTÃO deve ter 2 tags <det>
E totalizar corretamente
```

---

## Checklist de Implementação

- [ ] Atualizar `fiscal-service/src/NfeService.php::buildNFeXml()`
- [ ] Adicionar método `getMunicipioCodigo()`
- [ ] Atualizar `src/lib/fiscal/payload.ts`
- [ ] Criar script de validação `test-xml.php`
- [ ] Testar geração de XML completo
- [ ] Validar XML contra XSD
- [ ] Enviar para SEFAZ homologação
- [ ] Verificar retorno (autorização ou erro)
- [ ] Corrigir possíveis rejeições
- [ ] Documentar códigos de tabelas

---

## Dependências

- ✅ SPEC #01 (Numeração) - precisa do número correto

## Desbloqueia

- ✅ Emissão em produção real
- ✅ SPEC #05 (Cancelamento)
- ✅ SPEC #09 (CC-e)

---

**Próximo Passo:** Implementar método `buildNFeXml()` completo.
