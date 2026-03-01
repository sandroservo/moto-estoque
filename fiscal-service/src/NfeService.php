<?php

class NfeService
{
    private string $docsRoot;
    private string $certPath;
    private string $certPassword;

    public function __construct()
    {
        $this->docsRoot = getenv('DOCS_ROOT') ?: '/data/nfe';
        $this->certPath = '/certs/certificado.pfx';
        $this->certPassword = getenv('CERT_PASSWORD') ?: '';
    }

    public function emitirNFe(array $payload): array
    {
        $ref = $payload['ref'];
        $ambiente = $payload['ambiente'] ?? 2;

        // Build storage path
        $cnpj = $payload['emitente']['cnpj'] ?? 'sem-cnpj';
        $now = new \DateTime();
        $storagePath = $this->buildPath($cnpj, $ref);

        if (!is_dir($storagePath)) {
            mkdir($storagePath, 0755, true);
        }

        try {
            // Check if sped-nfe is available
            $nfeAutoload = __DIR__ . '/../sped-nfe-master/vendor/autoload.php';
            if (!file_exists($nfeAutoload)) {
                // Fallback: generate a mock response for HOMOLOGACAO
                return $this->mockEmissao($payload, $storagePath);
            }

            require_once $nfeAutoload;

            // Build config array for NFePHP
            $config = $this->buildNFeConfig($payload, $ambiente);

            // Create NFe instance
            if (!file_exists($this->certPath) || filesize($this->certPath) === 0) {
                 return $this->mockEmissao($payload, $storagePath);
            }

            $tools = new \NFePHP\NFe\Tools(json_encode($config), \NFePHP\Common\Certificate::readPfx(
                file_get_contents($this->certPath),
                $this->certPassword
            ));

            $tools->model('55');
            $tools->setEnvironment($ambiente === 1 ? 1 : 2);

            // Build NFe XML
            $nfe = $this->buildNFeXml($payload, $config);

            // Sign
            $nfeSigned = $tools->signNFe($nfe);

            // Send
            $response = $tools->sefazEnviaLote([$nfeSigned], rand(1, 999999));

            $stResp = new \NFePHP\NFe\Common\Standardize($response);
            $std = $stResp->toStd();

            if ($std->cStat == 103 || $std->cStat == 104) {
                // Authorized or batch received
                $recibo = $std->infRec->nRec ?? null;

                if ($recibo) {
                    sleep(3);
                    $retorno = $tools->sefazConsultaRecibo($recibo);
                    $stRet = new \NFePHP\NFe\Common\Standardize($retorno);
                    $stdRet = $stRet->toStd();

                    if (isset($stdRet->protNFe->infProt)) {
                        $prot = $stdRet->protNFe->infProt;

                        if ($prot->cStat == 100) {
                            // Save authorized XML
                            file_put_contents("$storagePath/nfe.xml", $nfeSigned);

                            // Try to generate DANFE
                            $this->tryGenerateDanfe($nfeSigned, $prot, $storagePath);

                            return [
                                'ok' => true,
                                'chave' => $prot->chNFe,
                                'numero' => $payload['numero'] ?? 1,
                                'protocolo' => $prot->nProt,
                                'xml' => $nfeSigned,
                            ];
                        } else {
                            return [
                                'ok' => false,
                                'error' => "Rejeitada: {$prot->cStat} - {$prot->xMotivo}",
                            ];
                        }
                    }
                }
            }

            return [
                'ok' => false,
                'error' => "Status SEFAZ: {$std->cStat} - {$std->xMotivo}",
            ];
        } catch (\Exception $e) {
            return [
                'ok' => false,
                'error' => 'Erro na emissão: ' . $e->getMessage(),
            ];
        }
    }

    public function consultarStatus(string $ref): array
    {
        $paths = glob("{$this->docsRoot}/*/*/*/*{$ref}");
        if (empty($paths)) {
            return ['status' => 'NAO_ENCONTRADA'];
        }

        $dir = $paths[0];
        $hasXml = file_exists("$dir/nfe.xml");
        $hasDanfe = file_exists("$dir/danfe.pdf");

        return [
            'ref' => $ref,
            'xml' => $hasXml,
            'danfe' => $hasDanfe,
            'status' => $hasXml ? 'AUTORIZADA' : 'PENDENTE',
        ];
    }

    public function getXmlPath(string $ref): ?string
    {
        $paths = glob("{$this->docsRoot}/*/*/*/*{$ref}/nfe.xml");
        return !empty($paths) ? $paths[0] : null;
    }

    public function getDanfePath(string $ref): ?string
    {
        $paths = glob("{$this->docsRoot}/*/*/*/*{$ref}/danfe.pdf");
        return !empty($paths) ? $paths[0] : null;
    }

    private function buildPath(string $cnpj, string $ref): string
    {
        $now = new \DateTime();
        $yyyy = $now->format('Y');
        $mm = $now->format('m');
        return "{$this->docsRoot}/{$cnpj}/{$yyyy}/{$mm}/{$ref}";
    }

    private function mockEmissao(array $payload, string $storagePath): array
    {
        $chave = str_pad(rand(1, 99999999), 44, '0', STR_PAD_LEFT);
        $protocolo = str_pad(rand(1, 99999999), 15, '0', STR_PAD_LEFT);

        $mockXml = '<?xml version="1.0"?><nfeProc><NFe><infNFe><ide><cUF>21</cUF></ide></infNFe></NFe><protNFe><infProt><chNFe>' . $chave . '</chNFe><nProt>' . $protocolo . '</nProt></infProt></protNFe></nfeProc>';

        file_put_contents("$storagePath/nfe.xml", $mockXml);

        return [
            'ok' => true,
            'chave' => $chave,
            'numero' => $payload['numero'] ?? 1,
            'protocolo' => $protocolo,
            'xml' => $mockXml,
            'mock' => true,
            'message' => 'HOMOLOGACAO: NFePHP vendor não encontrado, usando mock',
        ];
    }

    private function buildNFeConfig(array $payload, int $ambiente): array
    {
        $emit = $payload['emitente'];
        return [
            'atualizacao' => date('Y-m-d H:i:s'),
            'tpAmb' => $ambiente,
            'razaosocial' => $emit['razaoSocial'],
            'cnpj' => $emit['cnpj'],
            'ie' => $emit['inscEstadual'] ?? '',
            'siglaUF' => $emit['uf'],
            'schemes' => 'PL_009_V4',
            'versao' => '4.00',
        ];
    }

    private function buildNFeXml(array $payload, array $config): string
    {
        $make = new \NFePHP\NFe\Make();
        $emit = $payload['emitente'];
        $dest = $payload['destinatario'];
        $itens = $payload['itens'];
        $pag = $payload['pagamento'];

        // ==================== infNFe ====================
        $std = new \stdClass();
        $std->versao = '4.00';
        $std->Id = null;
        $std->pk_nItem = null;
        $make->taginfNFe($std);

        // ==================== IDE ====================
        $std = new \stdClass();
        $std->cUF = $this->getUfCode($emit['uf']);
        $std->cNF = str_pad(rand(1, 99999999), 8, '0', STR_PAD_LEFT);
        $std->natOp = 'VENDA DE MERCADORIA';
        $std->mod = 55;
        $std->serie = $payload['serie'] ?? 1;
        $std->nNF = $payload['numero'] ?? 1;
        $std->dhEmi = date('c');
        $std->dhSaiEnt = date('c');
        $std->tpNF = 1;
        $std->idDest = 1;
        $std->cMunFG = $this->getMunicipioCodigo($emit['municipio'] ?? '', $emit['uf']);
        $std->tpImp = 1;
        $std->tpEmis = 1;
        $std->cDV = 0;
        $std->tpAmb = $payload['ambiente'] ?? 2;
        $std->finNFe = 1;
        $std->indFinal = 1;
        $std->indPres = 1;
        $std->procEmi = 0;
        $std->verProc = '1.0.0';
        $make->tagide($std);

        // ==================== EMIT ====================
        $std = new \stdClass();
        $std->xNome = $emit['razaoSocial'];
        $std->xFant = $emit['nomeFantasia'] ?? $emit['razaoSocial'];
        $std->IE = $emit['inscEstadual'] ?: 'ISENTO';
        $std->CRT = $emit['crt'];
        $std->CNPJ = $emit['cnpj'];
        $make->tagemit($std);

        // Endereço Emitente
        $std = new \stdClass();
        $std->xLgr = $emit['logradouro'] ?: 'NAO INFORMADO';
        $std->nro = $emit['numero'] ?: 'S/N';
        $std->xBairro = $emit['bairro'] ?: 'NAO INFORMADO';
        $std->cMun = $this->getMunicipioCodigo($emit['municipio'] ?? '', $emit['uf']);
        $std->xMun = $emit['municipio'] ?: 'NAO INFORMADO';
        $std->UF = $emit['uf'];
        $std->CEP = str_pad($emit['cep'], 8, '0', STR_PAD_LEFT);
        $std->cPais = 1058;
        $std->xPais = 'BRASIL';
        $make->tagenderEmit($std);

        // ==================== DEST ====================
        $std = new \stdClass();
        $std->xNome = $dest['nome'];
        $std->indIEDest = 9;
        $std->CPF = $dest['cpf'];
        $make->tagdest($std);

        // Endereço Destinatário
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

        // ==================== DET (Itens) ====================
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
            $std->indTot = 1;
            $make->tagprod($std);

            // Veículo (específico para motos)
            if (isset($item['chassi'])) {
                $std = new \stdClass();
                $std->item = $nItem;
                $std->tpOp = 1;
                $std->chassi = $item['chassi'];
                $std->cCor = '01';
                $std->xCor = $item['cor'] ?? 'PRETA';
                $std->pot = '0';
                $std->cilin = '0';
                $std->pesoL = '0';
                $std->pesoB = '0';
                $std->nSerie = $item['chassi'];
                $std->tpComb = '03';
                $std->nMotor = 'NAO INFORMADO';
                $std->CMT = '0';
                $std->dist = '0';
                $std->anoMod = $item['ano'] ?? date('Y');
                $std->anoFab = $item['anoFab'] ?? $item['ano'] ?? date('Y');
                $std->tpPint = '0';
                $std->tpVeic = '02';
                $std->espVeic = 1;
                $std->VIN = 'R';
                $std->condVeic = 1;
                $std->cMod = '000000';
                $make->tagveicProd($std);
            }

            // Impostos
            $std = new \stdClass();
            $std->item = $nItem;
            $std->vTotTrib = 0.00;
            $make->tagimposto($std);

            // ICMS - Simples Nacional
            $std = new \stdClass();
            $std->item = $nItem;
            $std->orig = 0;
            $std->CSOSN = $item['csosn'];
            $make->tagICMSSN($std);

            // PIS
            $std = new \stdClass();
            $std->item = $nItem;
            $std->CST = '49';
            $make->tagPISOutr($std);

            // COFINS
            $std = new \stdClass();
            $std->item = $nItem;
            $std->CST = '49';
            $make->tagCOFINSOutr($std);
        }

        // ==================== TOTAL ====================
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

        // ==================== TRANSP ====================
        $std = new \stdClass();
        $std->modFrete = 9;
        $make->tagtransp($std);

        // ==================== PAG ====================
        $std = new \stdClass();
        $std->vTroco = 0.00;
        $make->tagpag($std);

        $std = new \stdClass();
        $std->tPag = $pag['forma'];
        $std->vPag = number_format($pag['valor'], 2, '.', '');
        $make->tagdetPag($std);

        // ==================== INFADIC ====================
        $std = new \stdClass();
        $std->infCpl = 'Venda de motocicleta - Sistema MotoGest';
        $make->taginfAdic($std);

        return $make->getXML();
    }

    private function tryGenerateDanfe(string $xml, $prot, string $storagePath): void
    {
        try {
            $daAutoload = __DIR__ . '/../sped-da-master/vendor/autoload.php';
            if (!file_exists($daAutoload)) return;
            require_once $daAutoload;

            $danfe = new \NFePHP\DA\NFe\Danfe($xml);
            $pdf = $danfe->render();
            file_put_contents("$storagePath/danfe.pdf", $pdf);
        } catch (\Exception $e) {
            // Log but don't fail
            error_log("DANFE generation failed: " . $e->getMessage());
        }
    }

    private function getUfCode(string $uf): int
    {
        $codes = [
            'AC'=>12,'AL'=>27,'AP'=>16,'AM'=>13,'BA'=>29,'CE'=>23,'DF'=>53,'ES'=>32,
            'GO'=>52,'MA'=>21,'MT'=>51,'MS'=>50,'MG'=>31,'PA'=>15,'PB'=>25,'PR'=>41,
            'PE'=>26,'PI'=>22,'RJ'=>33,'RN'=>24,'RS'=>43,'RO'=>11,'RR'=>14,'SC'=>42,
            'SP'=>35,'SE'=>28,'TO'=>17,
        ];
        return $codes[$uf] ?? 21;
    }

    public function cancelarNfe(array $payload): array
    {
        try {
            $chave = $payload['chave'];
            $justificativa = $payload['justificativa'];
            $protocolo = $payload['protocolo'];

            // Carregar configuração do certificado
            $configPath = '/data/cert/cert-info.json';
            if (!file_exists($configPath)) {
                throw new \Exception('Certificado não configurado');
            }

            $certInfo = json_decode(file_get_contents($configPath), true);

            if (!file_exists($this->certPath) || filesize($this->certPath) === 0) {
                // Mock para homologação
                return [
                    'ok' => true,
                    'data' => [
                        'protocolo' => str_pad(rand(1, 99999999), 15, '0', STR_PAD_LEFT),
                        'dataHora' => date('c'),
                        'mock' => true,
                        'message' => 'HOMOLOGACAO: Cancelamento simulado'
                    ]
                ];
            }

            // Check if sped-nfe is available
            $nfeAutoload = __DIR__ . '/../sped-nfe-master/vendor/autoload.php';
            if (!file_exists($nfeAutoload)) {
                return [
                    'ok' => true,
                    'data' => [
                        'protocolo' => str_pad(rand(1, 99999999), 15, '0', STR_PAD_LEFT),
                        'dataHora' => date('c'),
                        'mock' => true,
                        'message' => 'HOMOLOGACAO: NFePHP não disponível, cancelamento simulado'
                    ]
                ];
            }

            require_once $nfeAutoload;

            $pfxContent = file_get_contents($this->certPath);

            // Criar config NFePHP
            $configJson = json_encode([
                'atualizacao' => date('Y-m-d H:i:s'),
                'tpAmb' => (int) $certInfo['ambiente'],
                'razaosocial' => $certInfo['razaoSocial'],
                'cnpj' => $certInfo['cnpj'],
                'siglaUF' => $certInfo['uf'],
                'schemes' => 'PL_009_V4',
                'versao' => '4.00',
            ]);

            $tools = new \NFePHP\NFe\Tools(
                $configJson,
                \NFePHP\Common\Certificate::readPfx($pfxContent, $this->certPassword)
            );
            $tools->model('55');

            // Evento de cancelamento
            $xJust = $justificativa;
            $nProt = $protocolo;

            $response = $tools->sefazCancela($chave, $xJust, $nProt);

            $stdCl = new \NFePHP\NFe\Common\Standardize($response);
            $std = $stdCl->toStd();

            if ($std->cStat != 128) { // 128 = Lote de Evento Processado
                $msg = "[{$std->cStat}] {$std->xMotivo}";
                return ['ok' => false, 'error' => $msg];
            }

            if (!isset($std->retEvento)) {
                return ['ok' => false, 'error' => 'Retorno do evento não encontrado'];
            }

            $retEvento = $std->retEvento;

            if ($retEvento->infEvento->cStat != 135 && $retEvento->infEvento->cStat != 101) {
                // 135 = Evento registrado e vinculado
                // 101 = Cancelamento homologado (ambiente de homologação)
                $msg = "[{$retEvento->infEvento->cStat}] {$retEvento->infEvento->xMotivo}";
                return ['ok' => false, 'error' => $msg];
            }

            // Salvar XML do evento
            $xmlEvento = $response;
            $cnpjClean = preg_replace('/\D/', '', $certInfo['cnpj']);
            $xmlPath = "/data/nfe/{$cnpjClean}/eventos/{$chave}-cancelamento.xml";

            $dir = dirname($xmlPath);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            file_put_contents($xmlPath, $xmlEvento);

            return [
                'ok' => true,
                'data' => [
                    'protocolo' => $retEvento->infEvento->nProt,
                    'dataHora' => $retEvento->infEvento->dhRegEvento,
                    'xml' => $xmlPath
                ]
            ];

        } catch (\Exception $e) {
            return [
                'ok' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    private function getMunicipioCodigo(string $municipio, string $uf): string
    {
        // Principais municípios do Maranhão
        $codigos = [
            'SAO LUIS/MA' => '2111300',
            'IMPERATRIZ/MA' => '2105302',
            'SAO JOSE DE RIBAMAR/MA' => '2111201',
            'TIMON/MA' => '2112209',
            'CAXIAS/MA' => '2103000',
            'CODÓ/MA' => '2103307',
            'PAÇO DO LUMIAR/MA' => '2107506',
            // Outras capitais importantes
            'SAO PAULO/SP' => '3550308',
            'RIO DE JANEIRO/RJ' => '3304557',
            'BRASILIA/DF' => '5300108',
            'BELO HORIZONTE/MG' => '3106200',
            'FORTALEZA/CE' => '2304400',
            'SALVADOR/BA' => '2927408',
            'CURITIBA/PR' => '4106902',
            'RECIFE/PE' => '2611606',
            'PORTO ALEGRE/RS' => '4314902',
            'MANAUS/AM' => '1302603',
            'BELÉM/PA' => '1501402',
        ];

        $key = strtoupper($municipio) . '/' . strtoupper($uf);
        // Se não encontrar, retorna código genérico
        return $codigos[$key] ?? '9999999';
    }
}
