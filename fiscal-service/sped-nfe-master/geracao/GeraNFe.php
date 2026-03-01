<?php
    session_start();
    ob_start();
    error_reporting(E_ALL);
    ini_set('display_errors', 'On');
    require_once '../bootstrap.php';
    require_once '../../_class/AutoLoad.php';
    
    $DB = new Database();
    $Ferraments = new Ferraments();
    
    $nfe = new \NFePHP\NFe\Make();
    
    function CodEstado($UF){
        $DB = new Database();
        $read_estado = $DB->ReadComposta("SELECT * FROM estado WHERE uf_estado = '".$UF."' LIMIT 1");
        if($DB->NumQuery($read_estado)):
            foreach($read_estado as $read_estado_view):
                return $read_estado_view['codigo_estado'];
            endforeach;
        endif;
    }
    
    function ICMSInterEnvio(){
        $ano = date('Y');
        switch ($ano):
            case '2016':
                $valor = '40';
                break;
            case '2017':
                $valor = '60';
                break;
            case '2018':
                $valor = '80';
                break;
            default :
                $valor = '100';
                break;
        endswitch;
        
        return $valor;
    }
    
    function ICMSInterRecebe(){
        $ano = date('Y');
        switch ($ano):
            case '2016':
                $valor = '60';
                break;
            case '2017':
                $valor = '40';
                break;
            case '2018':
                $valor = '20';
                break;
            default :
                $valor = '0';
                break;
        endswitch;
        
        return $valor;
    }
    
    function BuscaAliquota($UFEmitente, $UFDestinatario){
        $DB = new Database();
        $read_aliquota = $DB->ReadComposta("SELECT * FROM nfe_aliquota_interestadual WHERE origem = '".$UFEmitente."' AND destino = '".$UFDestinatario."' LIMIT 1");
        if($DB->NumQuery($read_aliquota)):
            foreach($read_aliquota as $read_aliquota_view):
                return $read_aliquota_view['icms'];
            endforeach;
        endif;
    }


    $jSON = array();
    $getGet = filter_input(INPUT_GET, 'id');
    $read_nfe = $DB->ReadComposta("SELECT * FROM nfe WHERE nfe_id = '".$getGet."' AND nfe_status IN(0,1,2) LIMIT 1");
    if ($DB->NumQuery($read_nfe) == '0'):
        $jSON['msg'] = 'Essa nota não pode ser gerada';
        $jSON['type'] = 'error';
        $jSON['title'] = 'Erro';
    else:
        foreach($read_nfe as $read_nfe_view):
        
            //DADOS INICIAIS DO XML
            $std = new stdClass();
            $std->versao = '4.00';
            $std->Id = '';
            $std->pk_nItem = null;
            $elem = $nfe->taginfNFe($std);
            //FIM DADOS INICIAIS DO XML
            
            //INICIA DADOS DE IDENTIFICAÇÃO DA NFE
            $std = new stdClass();
            /*
             * MODO DE BUSCAR O CODIGO ALEATORIO DA NFE
            $CNF = strlen($read_nfe_view['BnNF']);
            $CNF_1 = '';
            for($i=$CNF;$i<8;$i++){
                $CNF_1 .= '0';
            }*/
            $std->cUF = CodEstado($Ferraments->GetEmpresa('empresa_estado'));
            $std->cNF = str_pad($read_nfe_view['BnNF'], 8, '0', STR_PAD_LEFT);
            $std->natOp = $Ferraments->GetDados('cfop', 'desc_cfop', 'codigo_cfop', $read_nfe_view['BnatOp']);
            $std->indPag = null;
            $std->mod = 55;
            $std->serie = $read_nfe_view['serie'];
            $std->nNF = $read_nfe_view['BnNF'];
            $dhEmissao = $read_nfe_view['meuDataEmi']."T".$read_nfe_view['meuHoraEmi']."-03:00";
            $dhSaiEnt = $read_nfe_view['meuDataSai']."T".$read_nfe_view['meuHoraSai']."-03:00";
            $std->dhEmi = $dhEmissao;
            $std->dhSaiEnt = $dhSaiEnt;
            $std->tpNF = $read_nfe_view['BtpNF'];
            if($read_nfe_view['BidDest'] == '0'):
                if($Ferraments->GetEmpresa('empresa_estado') == $read_nfe_view['EUF']):
                    $idDEST = '1';
                elseif($Ferraments->GetEmpresa('empresa_estado') != $read_nfe_view['EUF']):
                    $idDEST = '2';
                else:
                    $idDEST = '3';
                endif;
            else:
                $idDEST = $read_nfe_view['BidDest'];
            endif;
            $std->idDest = $idDEST;
            $std->cMunFG = $Ferraments->GetEmpresa('empresa_cidade_ibge');
            $std->tpImp = 1;
            $std->tpEmis = 1;
            $std->cDV = null;
            $std->tpAmb = $read_nfe_view['nfe_ambiente'];
            $std->finNFe = $read_nfe_view['BfinNFe'];
            $std->indFinal = $read_nfe_view['BindFinal']; 
            $std->indPres = $read_nfe_view['BindPres'];
            $std->procEmi = '0';
            $std->verProc = '4.0.1';
            $std->dhCont = null;
            $std->xJust = null;
            $elem = $nfe->tagide($std);
            //FIM DADOS DE IDENTIFICALÇÃO DA NFE
            
            
            //INICIA REFERENCIAS
            
            if($read_nfe_view['meuRefNF'] == '1'):
                if($read_nfe_view['meuTipoNotaRef'] == '1'):
                    //REFERENCIA NOTA ELETRONICA
                    $std = new stdClass();
                    $std->refNFe = $read_nfe_view['BrefNFe'];

                    $elem = $nfe->tagrefNFe($std);
                elseif($read_nfe_view['meuTipoNotaRef'] == '2'):
                    //REFERENCIA NOTA AVULSA
                    $std = new stdClass();
                    $std->cUF = $read_nfe_view['BrefcUF'];
                    $std->AAMM = $read_nfe_view['BrefAAMM'];
                    $std->CNPJ = $read_nfe_view['BrefCNPJ'];
                    $std->mod = $read_nfe_view['Brefmod'];
                    $std->serie = $read_nfe_view['Brefserie'];
                    $std->nNF = $read_nfe_view['BrefnNF'];

                    $elem = $nfe->tagrefNF($std);
                elseif($read_nfe_view['meuTipoNotaRef'] == '3'):
                    //REFERENCIA NOTA PRODUTOR RURAL
                    $std = new stdClass();
                    $std->cUF = $read_nfe_view['BrefcUF'];
                    $std->AAMM = $read_nfe_view['BrefAAMM'];
                    if(strlen($read_nfe_view['BrefCNPJ']) == '11'):
                        $std->CNPJ = null;
                        $std->CPF = $read_nfe_view['BrefCNPJ'];
                    elseif(strlen($read_nfe_view['BrefCNPJ']) == '14'):
                        $std->CNPJ = $read_nfe_view['BrefCNPJ'];
                        $std->CPF = null;
                    else:
                        $std->CNPJ = null;
                        $std->CPF = null;
                    endif;
                    $std->IE = $read_nfe_view['Brefserie'];
                    $std->mod = $read_nfe_view['Brefmod'];
                    $std->serie = $read_nfe_view['Brefserie'];
                    $std->nNF = $read_nfe_view['BrefnNF'];

                    $elem = $nfe->tagrefNFP($std);
                elseif($read_nfe_view['meuTipoNotaRef'] == '4'):
                    //REFERENCIA O CTE
                    $std = new stdClass();
                    $std->refCTe = $read_nfe_view['BrefCTe'];

                    $elem = $nfe->tagrefCTe($std);
                elseif($read_nfe_view['meuTipoNotaRef'] == '5'):
                    //REFERENCIA O CUPOM FISCAL
                    $std = new stdClass();
                    $std->mod = $read_nfe_view['BrefCFmod'];
                    $std->nECF = $read_nfe_view['BrefnECF'];
                    $std->nCOO = $read_nfe_view['BrefnCOO'];

                    $elem = $nfe->tagrefECF($std);
                endif;
            endif;
            
            //FIM REFERENCIAS
            
            
            //INICIA EMITENTE
            
            $std = new stdClass();
            $std->xNome = $Ferraments->GetEmpresa('empresa_nome_razao');
            $std->xFant = $Ferraments->GetEmpresa('empresa_nome_fantasia');
            $std->IE = $Ferraments->GetEmpresa('empresa_ie');
            $std->IEST = null;
            $std->IM = $Ferraments->GetEmpresa('empresa_im');
            $std->CNAE = $Ferraments->GetEmpresa('empresa_cnae');
            $std->CRT = $Ferraments->GetEmpresa('empresa_regime_tributario');
            if(strlen($Ferraments->GetEmpresa('empresa_cpf_cnpj')) == '11'):
                $std->CNPJ = null;
                $std->CPF = $Ferraments->GetEmpresa('empresa_cpf_cnpj');
            elseif(strlen($Ferraments->GetEmpresa('empresa_cpf_cnpj')) == '14'):
                $std->CNPJ = $Ferraments->GetEmpresa('empresa_cpf_cnpj');
                $std->CPF = null;
            else:
                $std->CNPJ = null;
                $std->CPF = null;
            endif;

            $elem = $nfe->tagemit($std);
            
            //FIM EMITENTE
            
            
            //INICIA ENDERECO EMITENTE
            
            $std = new stdClass();
            $std->xLgr = $Ferraments->GetEmpresa('empresa_endereco');
            $std->nro = $Ferraments->GetEmpresa('empresa_numero');
            $std->xCpl = $Ferraments->GetEmpresa('empresa_complemento');
            $std->xBairro = $Ferraments->GetEmpresa('empresa_bairro');
            $std->cMun = $Ferraments->GetEmpresa('empresa_cidade_ibge');
            $std->xMun = $Ferraments->GetEmpresa('empresa_cidade');
            $std->UF = $Ferraments->GetEmpresa('empresa_estado');
            $std->CEP = $Ferraments->GetEmpresa('empresa_cep');
            $std->cPais = '1058';
            $std->xPais = 'Brasil';
            $telefone_emitente = str_replace('(', '', $Ferraments->GetEmpresa('empresa_telefone'));
            $telefone_emitente = str_replace(')', '', $telefone_emitente);
            $std->fone = $telefone_emitente;

            $elem = $nfe->tagenderEmit($std);
            
            //FIM ENDERECO EMITENTE
            
            
            //INICIA DESTINATARIO
            
            $std = new stdClass();
            $std->xNome = $read_nfe_view['ExNome'];
            $std->indIEDest = $read_nfe_view['EindIEDest'];
            $std->IE = $read_nfe_view['EIE'];
            $std->ISUF = $read_nfe_view['EISUF'];
            $std->IM = $read_nfe_view['EIM'];
            $std->email = $read_nfe_view['Eemail'];
            if(strlen($read_nfe_view['ECNPJ']) == '11'):
                $std->CNPJ = null;
                $std->CPF = $read_nfe_view['ECNPJ'];
            elseif(strlen($read_nfe_view['ECNPJ']) == '14'):
                $std->CNPJ = $read_nfe_view['ECNPJ'];
                $std->CPF = null;
            else:
                $std->CNPJ = null;
                $std->CPF = null;
            endif;
            $std->idEstrangeiro = null;

            $elem = $nfe->tagdest($std);
            
            //FIM DESTINATARIO
            
            
            //INICIA ENDERECO DESTINATARIO
            
            $std = new stdClass();
            $std->xLgr = $read_nfe_view['ExLgr'];
            $std->nro = $read_nfe_view['Enro'];
            $std->xCpl = $read_nfe_view['ExCpl'];
            $std->xBairro = $read_nfe_view['ExBairro'];
            $std->cMun = $read_nfe_view['EcMun'];
            $std->xMun = $read_nfe_view['ExMun'];
            $std->UF = $read_nfe_view['EUF'];
            $cep_endereco_destinatario = str_replace('-', '', $read_nfe_view['ECEP']);
            $std->CEP = $cep_endereco_destinatario;
            $std->cPais = '1058';
            $std->xPais = 'Brasil';
            $telefone_destinatario = str_replace('(', '', $read_nfe_view['Efone']);
            $telefone_destinatario = str_replace(')', '', $telefone_destinatario);
            $std->fone = $telefone_destinatario;

            $elem = $nfe->tagenderDest($std);
            
            //FIM ENDERECO DESTINATARIO
            
            
            //INICIA DADOS DE RETIRADA
            
            if($read_nfe_view['meuEndRetirada'] == '1'):
                $std = new stdClass();
                $std->xLgr = $read_nfe_view['FxLgr'];
                $std->nro = $read_nfe_view['Fnro'];;
                $std->xCpl = $read_nfe_view['FxCpl'];
                $std->xBairro = $read_nfe_view['FxBairro'];
                $std->cMun = $read_nfe_view['FcMun'];
                $std->xMun = $Ferraments->GetDados('cidade', 'nome_cidade', 'ibge_cidade', $read_nfe_view['FcMun']);
                $std->UF = $Ferraments->GetDados('estado', 'uf_estado', 'id_estado', $read_nfe_view['FUF']);
                if(strlen($read_nfe_view['FCNPJ']) == '11'):
                    $std->CNPJ = null;
                    $std->CPF = $read_nfe_view['FCNPJ'];
                elseif(strlen($read_nfe_view['FCNPJ']) == '14'):
                    $std->CNPJ = $read_nfe_view['FCNPJ'];
                    $std->CPF = null;
                else:
                    $std->CNPJ = null;
                    $std->CPF = null;
                endif;

                $elem = $nfe->tagretirada($std);
            endif;
            
            //FIM DADOS RETIRADA
            
            //INICIA DADOS ENTREGA
            if($read_nfe_view['meuEndEntrega'] == '1'):
                $std = new stdClass();
                $std->xLgr = $read_nfe_view['GxLgr'];
                $std->nro = $read_nfe_view['Gnro'];
                $std->xCpl = $read_nfe_view['GxCpl'];
                $std->xBairro = $read_nfe_view['GxBairro'];
                $std->cMun = $read_nfe_view['GcMun'];
                $std->xMun = $Ferraments->GetDados('cidade', 'nome_cidade', 'ibge_cidade', $read_nfe_view['GcMun']);
                $std->UF = $Ferraments->GetDados('estado', 'uf_estado', 'id_estado', $read_nfe_view['GUF']);
                if(strlen($read_nfe_view['GCNPJ']) == '11'):
                    $std->CNPJ = null;
                    $std->CPF = $read_nfe_view['GCNPJ'];
                elseif(strlen($read_nfe_view['GCNPJ']) == '14'):
                    $std->CNPJ = $read_nfe_view['GCNPJ'];
                    $std->CPF = null;
                else:
                    $std->CNPJ = null;
                    $std->CPF = null;
                endif;

                $elem = $nfe->tagentrega($std);
            endif;
            //FIM DADOS ENTREGA
            
            
            $count_produto = '0';
            $read_itens_nfe = $DB->Read('itens_nfe_temp', "WHERE itens_nfe_session_type = '".$read_nfe_view['nfe_id']."' ORDER BY itens_nfe_id ASC");
            if($DB->NumQuery($read_itens_nfe) > '0'):
                foreach($read_itens_nfe as $read_itens_nfe_view):
                    $count_produto++;
                
                    //INICIA PRODUTO
                
                    $std = new stdClass();
                    $std->item = $count_produto;
                    $std->cProd = ($read_itens_nfe_view['IcProd'] != '') ? $read_itens_nfe_view['IcProd'] : null;
                    $std->cEAN = ($read_itens_nfe_view['IcEAN'] != '') ? $read_itens_nfe_view['IcEAN'] : null;
                    $std->xProd = ($read_itens_nfe_view['IxProd'] != '') ? $read_itens_nfe_view['IxProd'] : null;
                    $std->NCM = ($read_itens_nfe_view['INCM'] != '') ? $read_itens_nfe_view['INCM'] : null;

                    $std->cBenef = null;

                    $std->EXTIPI = ($read_itens_nfe_view['IEXTIPI_'] != '') ? $read_itens_nfe_view['IEXTIPI_'] : null;
                    $std->CFOP = ($read_itens_nfe_view['ICFOP'] != '') ? $read_itens_nfe_view['ICFOP'] : null;
                    $std->uCom = ($read_itens_nfe_view['IuCom'] != '') ? $read_itens_nfe_view['IuCom'] : null;
                    $std->qCom = ($read_itens_nfe_view['IqCom'] != '') ? $read_itens_nfe_view['IqCom'] : null;
                    $std->vUnCom = ($read_itens_nfe_view['IvUnCom'] != '') ? $read_itens_nfe_view['IvUnCom'] : null;
                    $std->vProd = ($read_itens_nfe_view['IvProd'] != '') ? $read_itens_nfe_view['IvProd'] : null;
                    $std->cEANTrib = ($read_itens_nfe_view['IcEAN'] != '') ? $read_itens_nfe_view['IcEAN'] : null;
                    $std->uTrib = ($read_itens_nfe_view['IuCom'] != '') ? $read_itens_nfe_view['IuCom'] : null;
                    $std->qTrib = ($read_itens_nfe_view['IqCom'] != '') ? $read_itens_nfe_view['IqCom'] : null;
                    $std->vUnTrib = ($read_itens_nfe_view['IvUnCom'] != '') ? $read_itens_nfe_view['IvUnCom'] : null;
                    $std->vFrete = ($read_itens_nfe_view['IvFrete'] == '' || $read_itens_nfe_view['IvFrete'] == '0.00') ? null : $read_itens_nfe_view['IvFrete'];
                    $std->vSeg = ($read_itens_nfe_view['IvSeg'] == '' || $read_itens_nfe_view['IvSeg'] == '0.00') ? null : $read_itens_nfe_view['IvSeg'];
                    $std->vDesc = ($read_itens_nfe_view['IvDesc'] == '' || $read_itens_nfe_view['IvDesc'] == '0.00') ? null : $read_itens_nfe_view['IvDesc'];
                    $std->vOutro = ($read_itens_nfe_view['IvOutro'] == '' || $read_itens_nfe_view['IvOutro'] == '0.00') ? null : $read_itens_nfe_view['IvOutro'];
                    $std->indTot = '1';
                    $std->xPed = ($read_itens_nfe_view['IxPed'] != '') ? $read_itens_nfe_view['IxPed'] : null;
                    $std->nItemPed = $count_produto;
                    $std->nFCI = null;

                    $elem = $nfe->tagprod($std);
                
                    //FIM PRODUTO
                    
                    
                    //INICIA INFO PRODUTO
                    
                    if($read_itens_nfe_view['VinfAdProd'] != ''):
                        $std = new stdClass();
                        $std->item = $count_produto;
                        $std->infAdProd = $read_itens_nfe_view['VinfAdProd'];

                        $elem = $nfe->taginfAdProd($std);
                    endif;                    
                    
                    //FIM INFO PRODUTO
                    
                    //INICIA NVE
                    
                    if($read_itens_nfe_view['INVE'] != ''):
                        $std = new stdClass();
                        $std->item = $count_produto; 
                        $std->NVE = $read_itens_nfe_view['INVE'];
                        $elem = $nfe->tagNVE($std);
                    endif;
                    
                    //FIM NVE
                    
                    //INICIO CEST
                    
                    if($read_itens_nfe_view['ICEST'] != ''):
                        $std = new stdClass();
                        $std->item = $count_produto; 
                        $std->CEST = $read_itens_nfe_view['ICEST'];
                        $std->indEscala = null;
                        $std->CNPJFab = null;

                        $elem = $nfe->tagCEST($std);
                    endif;
                    
                    //FIM CEST
                    
                    //INICIO PRODUTO ESPECIFICO
                    if($read_itens_nfe_view['meuUsarProdEspec'] == '1'):
                        $std = new stdClass();
                        $std->item = $count_produto;
                        $std->tpOp = $read_itens_nfe_view['JtpOp'];
                        $std->chassi = $read_itens_nfe_view['Jchassi'];
                        $std->cCor = $read_itens_nfe_view['JcCor'];
                        $std->xCor = $read_itens_nfe_view['JxCor'];
                        $std->pot = $read_itens_nfe_view['Jpot'];
                        $std->cilin = $read_itens_nfe_view['Jcilin'];
                        $std->pesoL = $read_itens_nfe_view['JpesoL'];
                        $std->pesoB = $read_itens_nfe_view['JpesoB'];
                        $std->nSerie = $read_itens_nfe_view['JnSerie'];
                        $std->tpComb = $read_itens_nfe_view['JtpComb'];
                        $std->nMotor = $read_itens_nfe_view['JnMotor'];
                        $std->CMT = $read_itens_nfe_view['JCMT'];
                        $std->dist = $read_itens_nfe_view['Jdist'];
                        $std->anoMod = $read_itens_nfe_view['JanoMod'];
                        $std->anoFab = $read_itens_nfe_view['JanoFab'];
                        $std->tpPint = $read_itens_nfe_view['JtpPint'];
                        $std->tpVeic = $read_itens_nfe_view['JtpVeic'];
                        $std->espVeic = $read_itens_nfe_view['JespVeic'];
                        $std->VIN = $read_itens_nfe_view['JVIN'];
                        $std->condVeic = $read_itens_nfe_view['JcondVeic'];
                        $std->cMod = $read_itens_nfe_view['JcMod'];
                        $std->cCorDENATRAN = $read_itens_nfe_view['JcCorDENATRAN'];
                        $std->lota = $read_itens_nfe_view['Jlota'];
                        $std->tpRest = $read_itens_nfe_view['JtpRest'];

                        $elem = $nfe->tagveicProd($std);
                    elseif($read_itens_nfe_view['meuUsarProdEspec'] == '2'):
                        $std = new stdClass();
                        $std->item = $count_produto;
                        $std->cProdANP = $read_itens_nfe_view['LAcProdANP'];

                        $std->pMixGN = null;

                        $std->descANP = $read_itens_nfe_view['LAdescANP']; //incluido no layout 4.00
                        $std->pGLP = $read_itens_nfe_view['LApGLP']; //incluido no layout 4.00
                        $std->pGNn = $read_itens_nfe_view['LApGNn']; //incluido no layout 4.00
                        $std->pGNi = $read_itens_nfe_view['LApGNi']; //incluido no layout 4.00
                        $std->vPart = $read_itens_nfe_view['LAvPart']; //incluido no layout 4.00

                        $std->CODIF = $read_itens_nfe_view['LACODIF'];
                        $std->qTemp = $read_itens_nfe_view['LAqTemp'];
                        $std->UFCons = $read_itens_nfe_view['LAUFCons'];
                        $std->qBCProd = $read_itens_nfe_view['LAqBCProd'];
                        $std->vAliqProd = $read_itens_nfe_view['LAvAliqProd'];
                        $std->vCIDE = $read_itens_nfe_view['LAvCIDE'];

                        $elem = $nfe->tagcomb($std);
                        
                        if($read_itens_nfe_view['LAencerrante'] == '1'):
                            $std = new stdClass();
                            $std->item = $count_produto; 
                            $std->nBico = $read_itens_nfe_view['LAnBico'];
                            $std->nBomba = $read_itens_nfe_view['LAnBomba'];
                            $std->nTanque = $read_itens_nfe_view['LAnTanque'];
                            $std->vEncIni = $read_itens_nfe_view['LAvEncIni'];
                            $std->vEncFin = $read_itens_nfe_view['LAvEncFin'];

                            $elem = $nfe->tagencerrante($std);
                        endif;
                    elseif($read_itens_nfe_view['meuUsarProdEspec'] == '3'):
                        $std = new stdClass();
                        $std->item = $count_produto; 

                        $std->nLotem = null; //removido no layout 4.00
                        $std->qLote = null; //removido no layout 4.00
                        $std->dFab = null; //removido no layout 4.00
                        $std->dVal = null; //removido no layout 4.00

                        $std->vPMC = $read_itens_nfe_view['KvPMC'];

                        $std->cProdANVISA = $read_itens_nfe_view['KcProdANVISA']; //incluido no layout 4.00

                        $elem = $nfe->tagmed($std);
                    elseif($read_itens_nfe_view['meuUsarProdEspec'] == '4'):
                        $std = new stdClass();
                        $std->item = $count_produto;
                        $std->nAR = null;
                        $std->tpArma = $read_itens_nfe_view['LtpArma'];
                        $std->nSerie = $read_itens_nfe_view['LnSerie'];
                        $std->nCano = $read_itens_nfe_view['LnCano'];
                        $std->descr = $read_itens_nfe_view['Ldescr'];

                        $elem = $nfe->tagarma($std);
                    elseif($read_itens_nfe_view['meuUsarProdEspec'] == '5'):
                        $std = new stdClass();
                        $std->item = $count_produto;
                        $std->nRECOPI = $read_itens_nfe_view['LBnRECOPI'];

                        $elem = $nfe->tagRECOPI($std);
                    endif;
                    
                    //FIM PRODUTO ESPECIFICO
                
                    
                    //INICIA TOT TRIB
                    if($read_itens_nfe_view['MvTotTrib'] != ''):
                        $std = new stdClass();
                        $std->item = $count_produto; //item da NFe
                        $std->vTotTrib = $read_itens_nfe_view['MvTotTrib'];

                        $elem = $nfe->tagimposto($std);
                    endif;                    
                    //FIM TOT TRIB
                    
                    
                    //INICIA ICMS
                    
                    if($read_itens_nfe_view['NCST'] == '00'):
                        $std = new stdClass();
                        $std->item = $count_produto;
                        $std->orig = ($read_itens_nfe_view['Norig'] != '') ? $read_itens_nfe_view['Norig'] : null;
                        $std->CST = ($read_itens_nfe_view['NCST'] != '') ? $read_itens_nfe_view['NCST'] : null;
                        $std->modBC = ($read_itens_nfe_view['NmodBC'] != '') ? $read_itens_nfe_view['NmodBC'] : null;
                        $std->vBC = ($read_itens_nfe_view['NvBC'] != '') ? $read_itens_nfe_view['NvBC'] : null;
                        $std->pICMS = ($read_itens_nfe_view['NpICMS'] != '') ? $read_itens_nfe_view['NpICMS'] : null;
                        $std->vICMS = ($read_itens_nfe_view['NvICMS'] != '') ? $read_itens_nfe_view['NvICMS'] : null;
                        $std->pFCP = ($read_itens_nfe_view['NpFCP'] != '') ? $read_itens_nfe_view['NpFCP'] : null;
                        $std->vFCP = ($read_itens_nfe_view['NvFCP'] != '') ? $read_itens_nfe_view['NvFCP'] : null;
                        
                        $elem = $nfe->tagICMS($std);
                    elseif($read_itens_nfe_view['NCST'] == '10'):
                        $std = new stdClass();
                        $std->item = $count_produto; //item da NFe
                        $std->orig = ($read_itens_nfe_view['Norig'] != '') ? $read_itens_nfe_view['Norig'] : null;
                        $std->CST = ($read_itens_nfe_view['NCST'] != '') ? $read_itens_nfe_view['NCST'] : null;
                        $std->modBC = ($read_itens_nfe_view['NmodBC'] != '') ? $read_itens_nfe_view['NmodBC'] : null;
                        $std->vBC = ($read_itens_nfe_view['NvBC'] != '') ? $read_itens_nfe_view['NvBC'] : null;
                        $std->pICMS = ($read_itens_nfe_view['NpICMS'] != '') ? $read_itens_nfe_view['NpICMS'] : null;
                        $std->vICMS = ($read_itens_nfe_view['NvICMS'] != '') ? $read_itens_nfe_view['NvICMS'] : null;
                        $std->modBCST = ($read_itens_nfe_view['NmodBCST'] != '') ? $read_itens_nfe_view['NmodBCST'] : null;
                        $std->pMVAST = ($read_itens_nfe_view['NpMVAST'] != '') ? $read_itens_nfe_view['NpMVAST'] : null;
                        $std->pRedBCST = ($read_itens_nfe_view['NpRedBCST'] != '') ? $read_itens_nfe_view['NpRedBCST'] : null;
                        $std->vBCST = ($read_itens_nfe_view['NvBCST'] != '') ? $read_itens_nfe_view['NvBCST'] : null;
                        $std->pICMSST = ($read_itens_nfe_view['NpICMSST'] != '') ? $read_itens_nfe_view['NpICMSST'] : null;
                        $std->vICMSST = ($read_itens_nfe_view['NvICMSST'] != '') ? $read_itens_nfe_view['NvICMSST'] : null;
                        $std->vBCFCPST = ($read_itens_nfe_view['NvBCFCPST'] != '') ? $read_itens_nfe_view['NvBCFCPST'] : null;
                        $std->pFCPST = ($read_itens_nfe_view['NpFCPST'] != '') ? $read_itens_nfe_view['NpFCPST'] : null;
                        $std->vFCPST = ($read_itens_nfe_view['NvFCPST'] != '') ? $read_itens_nfe_view['NvFCPST'] : null;
                        
                        $elem = $nfe->tagICMS($std);
                    elseif($read_itens_nfe_view['NCST'] == '20'):
                        $std = new stdClass();
                        $std->item = $count_produto;
                        $std->orig = ($read_itens_nfe_view['Norig'] != '') ? $read_itens_nfe_view['Norig'] : null;
                        $std->CST = ($read_itens_nfe_view['NCST'] != '') ? $read_itens_nfe_view['NCST'] : null;
                        $std->modBC = ($read_itens_nfe_view['NmodBC'] != '') ? $read_itens_nfe_view['NmodBC'] : null;
                        $std->vBC = ($read_itens_nfe_view['NvBC'] != '') ? $read_itens_nfe_view['NvBC'] : null;
                        $std->pICMS = ($read_itens_nfe_view['NpICMS'] != '') ? $read_itens_nfe_view['NpICMS'] : null;
                        $std->vICMS = ($read_itens_nfe_view['NvICMS'] != '') ? $read_itens_nfe_view['NvICMS'] : null;
                        $std->pFCP = ($read_itens_nfe_view['NpFCP'] != '') ? $read_itens_nfe_view['NpFCP'] : null;
                        $std->vFCP = ($read_itens_nfe_view['NvFCP'] != '') ? $read_itens_nfe_view['NvFCP'] : null;
                        $std->vBCFCP = ($read_itens_nfe_view['NvBCFCP'] != '') ? $read_itens_nfe_view['NvBCFCP'] : null;
                        $std->vICMSDeson = ($read_itens_nfe_view['NvICMSDeson'] != '') ? $read_itens_nfe_view['NvICMSDeson'] : null;
                        $std->motDesICMS = ($read_itens_nfe_view['NmotDesICMS'] != '') ? $read_itens_nfe_view['NmotDesICMS'] : null;
                        $std->pRedBC = ($read_itens_nfe_view['NpRedBC'] != '') ? $read_itens_nfe_view['NpRedBC'] : null;
                        
                        $elem = $nfe->tagICMS($std);
                    elseif($read_itens_nfe_view['NCST'] == '30'):
                        $std = new stdClass();
                        $std->item = $count_produto;
                        $std->orig = ($read_itens_nfe_view['Norig'] != '') ? $read_itens_nfe_view['Norig'] : null;
                        $std->CST = ($read_itens_nfe_view['NCST'] != '') ? $read_itens_nfe_view['NCST'] : null;
                        $std->modBC = ($read_itens_nfe_view['NmodBC'] != '') ? $read_itens_nfe_view['NmodBC'] : null;
                        $std->modBCST = ($read_itens_nfe_view['NmodBCST'] != '') ? $read_itens_nfe_view['NmodBCST'] : null;
                        $std->pMVAST = ($read_itens_nfe_view['NpMVAST'] != '') ? $read_itens_nfe_view['NpMVAST'] : null;
                        $std->pRedBCST = ($read_itens_nfe_view['NpRedBCST'] != '') ? $read_itens_nfe_view['NpRedBCST'] : null;
                        $std->vBCST = ($read_itens_nfe_view['NvBCST'] != '') ? $read_itens_nfe_view['NvBCST'] : null;
                        $std->pICMSST = ($read_itens_nfe_view['NpICMSST'] != '') ? $read_itens_nfe_view['NpICMSST'] : null;
                        $std->vICMSST = ($read_itens_nfe_view['NvICMSST'] != '') ? $read_itens_nfe_view['NvICMSST'] : null;
                        $std->vBCFCPST = ($read_itens_nfe_view['NvBCFCPST'] != '') ? $read_itens_nfe_view['NvBCFCPST'] : null;
                        $std->pFCPST = ($read_itens_nfe_view['NpFCPST'] != '') ? $read_itens_nfe_view['NpFCPST'] : null;
                        $std->vFCPST = ($read_itens_nfe_view['NvFCPST'] != '') ? $read_itens_nfe_view['NvFCPST'] : null;
                        $std->vICMSDeson = ($read_itens_nfe_view['NvICMSDeson'] != '') ? $read_itens_nfe_view['NvICMSDeson'] : null;
                        $std->motDesICMS = ($read_itens_nfe_view['NmotDesICMS'] != '') ? $read_itens_nfe_view['NmotDesICMS'] : null;
                        
                        $elem = $nfe->tagICMS($std);
                    elseif($read_itens_nfe_view['NCST'] == '40' || $read_itens_nfe_view['NCST'] == '41' || $read_itens_nfe_view['NCST'] == '50'):
                        $std = new stdClass();
                        $std->item = $count_produto;
                        $std->orig = ($read_itens_nfe_view['Norig'] != '') ? $read_itens_nfe_view['Norig'] : null;
                        $std->CST = ($read_itens_nfe_view['NCST'] != '') ? $read_itens_nfe_view['NCST'] : null;
                        $std->vICMSDeson = ($read_itens_nfe_view['NvICMSDeson'] != '') ? $read_itens_nfe_view['NvICMSDeson'] : null;
                        $std->motDesICMS = ($read_itens_nfe_view['NmotDesICMS'] != '') ? $read_itens_nfe_view['NmotDesICMS'] : null;

                        $elem = $nfe->tagICMS($std);
                    elseif($read_itens_nfe_view['NCST'] == '51'):
                        $std = new stdClass();
                        $std->item = $count_produto;
                        $std->orig = ($read_itens_nfe_view['Norig'] != '') ? $read_itens_nfe_view['Norig'] : null;
                        $std->CST = ($read_itens_nfe_view['NCST'] != '') ? $read_itens_nfe_view['NCST'] : null;
                        $std->modBC = ($read_itens_nfe_view['NmodBC'] != '') ? $read_itens_nfe_view['NmodBC'] : null;
                        $std->vBC = ($read_itens_nfe_view['NvBC'] != '') ? $read_itens_nfe_view['NvBC'] : null;
                        $std->pICMS = ($read_itens_nfe_view['NpICMS'] != '') ? $read_itens_nfe_view['NpICMS'] : null;
                        $std->vICMS = ($read_itens_nfe_view['NvICMS'] != '') ? $read_itens_nfe_view['NvICMS'] : null;
                        $std->pFCP = ($read_itens_nfe_view['NpFCP'] != '') ? $read_itens_nfe_view['NpFCP'] : null;
                        $std->vFCP = ($read_itens_nfe_view['NvFCP'] != '') ? $read_itens_nfe_view['NvFCP'] : null;
                        $std->vBCFCP = ($read_itens_nfe_view['NvBCFCP'] != '') ? $read_itens_nfe_view['NvBCFCP'] : null;
                        $std->pRedBC = ($read_itens_nfe_view['NpRedBC'] != '') ? $read_itens_nfe_view['NpRedBC'] : null;
                        $std->vICMSOp = ($read_itens_nfe_view['NvICMSOp'] != '') ? $read_itens_nfe_view['NvICMSOp'] : null;
                        $std->pDif = ($read_itens_nfe_view['NpDif'] != '') ? $read_itens_nfe_view['NpDif'] : null;
                        $std->vICMSDif = ($read_itens_nfe_view['NvICMSDif'] != '') ? $read_itens_nfe_view['NvICMSDif'] : null;

                        $elem = $nfe->tagICMS($std);
                    elseif($read_itens_nfe_view['NCST'] == '70' || $read_itens_nfe_view['NCST'] == '90'):
                        $std = new stdClass();
                        $std->item = $count_produto;
                        $std->orig = ($read_itens_nfe_view['Norig'] != '') ? $read_itens_nfe_view['Norig'] : null;
                        $std->CST = ($read_itens_nfe_view['NCST'] != '') ? $read_itens_nfe_view['NCST'] : null;
                        $std->modBC = ($read_itens_nfe_view['NmodBC'] != '') ? $read_itens_nfe_view['NmodBC'] : null;
                        $std->vBC = ($read_itens_nfe_view['NvBC'] != '') ? $read_itens_nfe_view['NvBC'] : null;
                        $std->pICMS = ($read_itens_nfe_view['NpICMS'] != '') ? $read_itens_nfe_view['NpICMS'] : null;
                        $std->vICMS = ($read_itens_nfe_view['NvICMS'] != '') ? $read_itens_nfe_view['NvICMS'] : null;
                        $std->pFCP = ($read_itens_nfe_view['NpFCP'] != '') ? $read_itens_nfe_view['NpFCP'] : null;
                        $std->vFCP = ($read_itens_nfe_view['NvFCP'] != '') ? $read_itens_nfe_view['NvFCP'] : null;
                        $std->vBCFCP = ($read_itens_nfe_view['NvBCFCP'] != '') ? $read_itens_nfe_view['NvBCFCP'] : null;
                        $std->modBCST = ($read_itens_nfe_view['NmodBCST'] != '') ? $read_itens_nfe_view['NmodBCST'] : null;
                        $std->pMVAST = ($read_itens_nfe_view['NpMVAST'] != '') ? $read_itens_nfe_view['NpMVAST'] : null;
                        $std->pRedBCST = ($read_itens_nfe_view['NpRedBCST'] != '') ? $read_itens_nfe_view['NpRedBCST'] : null;
                        $std->vBCST = ($read_itens_nfe_view['NvBCST'] != '') ? $read_itens_nfe_view['NvBCST'] : null;
                        $std->pICMSST = ($read_itens_nfe_view['NpICMSST'] != '') ? $read_itens_nfe_view['NpICMSST'] : null;
                        $std->vICMSST = ($read_itens_nfe_view['NvICMSST'] != '') ? $read_itens_nfe_view['NvICMSST'] : null;
                        $std->vBCFCPST = ($read_itens_nfe_view['NvBCFCPST'] != '') ? $read_itens_nfe_view['NvBCFCPST'] : null;
                        $std->pFCPST = ($read_itens_nfe_view['NpFCPST'] != '') ? $read_itens_nfe_view['NpFCPST'] : null;
                        $std->vFCPST = ($read_itens_nfe_view['NvFCPST'] != '') ? $read_itens_nfe_view['NvFCPST'] : null;
                        $std->vICMSDeson = ($read_itens_nfe_view['NvICMSDeson'] != '') ? $read_itens_nfe_view['NvICMSDeson'] : null;
                        $std->motDesICMS = ($read_itens_nfe_view['NmotDesICMS'] != '') ? $read_itens_nfe_view['NmotDesICMS'] : null;
                        $std->pRedBC = ($read_itens_nfe_view['NpRedBC'] != '') ? $read_itens_nfe_view['NpRedBC'] : null;
                        
                        $elem = $nfe->tagICMS($std);
                    elseif($read_itens_nfe_view['NCST'] == '60'):
                        $std = new stdClass();
                        $std->item = $count_produto;
                        $std->orig = ($read_itens_nfe_view['Norig'] != '') ? $read_itens_nfe_view['Norig'] : null;
                        $std->CST = ($read_itens_nfe_view['NCST'] != '') ? $read_itens_nfe_view['NCST'] : null;
                        $std->vBCSTRet = ($read_itens_nfe_view['NvBCSTRet'] != '') ? $read_itens_nfe_view['NvBCSTRet'] : null;
                        $std->vICMSSTRet = ($read_itens_nfe_view['NvICMSSTRet'] != '') ? $read_itens_nfe_view['NvICMSSTRet'] : null;

                        $elem = $nfe->tagICMSST($std);
                    elseif($read_itens_nfe_view['NCST'] == '101'):
                        $std = new stdClass();
                        $std->item = $count_produto;
                        $std->orig = ($read_itens_nfe_view['Norig'] != '') ? $read_itens_nfe_view['Norig'] : null;
                        $std->CSOSN = ($read_itens_nfe_view['NCST'] != '') ? $read_itens_nfe_view['NCST'] : null;
                        $std->pCredSN = ($read_itens_nfe_view['NpCredSN'] != '') ? $read_itens_nfe_view['NpCredSN'] : null;
                        $std->vCredICMSSN = ($read_itens_nfe_view['NvCredICMSSN'] != '') ? $read_itens_nfe_view['NvCredICMSSN'] : null;

                        $elem = $nfe->tagICMSSN($std);
                    elseif($read_itens_nfe_view['NCST'] == '102' || $read_itens_nfe_view['NCST'] == '103' || $read_itens_nfe_view['NCST'] == '300' || $read_itens_nfe_view['NCST'] == '400'):
                        $std = new stdClass();
                        $std->item = $count_produto;
                        $std->orig = ($read_itens_nfe_view['Norig'] != '') ? $read_itens_nfe_view['Norig'] : null;
                        $std->CSOSN = ($read_itens_nfe_view['NCST'] != '') ? $read_itens_nfe_view['NCST'] : null;

                        $elem = $nfe->tagICMSSN($std);
                    elseif($read_itens_nfe_view['NCST'] == '201'):    
                        $std = new stdClass();
                        $std->item = $count_produto;
                        $std->orig = ($read_itens_nfe_view['Norig'] != '') ? $read_itens_nfe_view['Norig'] : null;
                        $std->CSOSN = ($read_itens_nfe_view['NCST'] != '') ? $read_itens_nfe_view['NCST'] : null;
                        $std->pCredSN = ($read_itens_nfe_view['NpCredSN'] != '') ? $read_itens_nfe_view['NpCredSN'] : null;
                        $std->vCredICMSSN = ($read_itens_nfe_view['NvCredICMSSN'] != '') ? $read_itens_nfe_view['NvCredICMSSN'] : null;
                        $std->modBCST = ($read_itens_nfe_view['NmodBCST'] != '') ? $read_itens_nfe_view['NmodBCST'] : null;
                        $std->pMVAST = ($read_itens_nfe_view['NpMVAST'] != '') ? $read_itens_nfe_view['NpMVAST'] : null;
                        $std->pRedBCST = ($read_itens_nfe_view['NpRedBCST'] != '') ? $read_itens_nfe_view['NpRedBCST'] : null;
                        $std->vBCST = ($read_itens_nfe_view['NvBCST'] != '') ? $read_itens_nfe_view['NvBCST'] : null;
                        $std->pICMSST = ($read_itens_nfe_view['NpICMSST'] != '') ? $read_itens_nfe_view['NpICMSST'] : null;
                        $std->vICMSST = ($read_itens_nfe_view['NvICMS'] != '') ? $read_itens_nfe_view['NvICMS'] : null;
                        $std->vBCFCPST = ($read_itens_nfe_view['NvBCFCPST'] != '') ? $read_itens_nfe_view['NvBCFCPST'] : null; //incluso no layout 4.00
                        $std->pFCPST = ($read_itens_nfe_view['NpFCPST'] != '') ? $read_itens_nfe_view['NpFCPST'] : null; //incluso no layout 4.00
                        $std->vFCPST = ($read_itens_nfe_view['NvFCPST'] != '') ? $read_itens_nfe_view['NvFCPST'] : null; //incluso no layout 4.00
                        
                        $elem = $nfe->tagICMSSN($std);
                    elseif($read_itens_nfe_view['NCST'] == '202' || $read_itens_nfe_view['NCST'] == '203'):   
                        $std = new stdClass();
                        $std->item = $count_produto;
                        $std->orig = ($read_itens_nfe_view['Norig'] != '') ? $read_itens_nfe_view['Norig'] : null;
                        $std->CSOSN = ($read_itens_nfe_view['NCST'] != '') ? $read_itens_nfe_view['NCST'] : null;
                        $std->modBCST = ($read_itens_nfe_view['NmodBCST'] != '') ? $read_itens_nfe_view['NmodBCST'] : null;
                        $std->pMVAST = ($read_itens_nfe_view['NpMVAST'] != '') ? $read_itens_nfe_view['NpMVAST'] : null;
                        $std->pRedBCST = ($read_itens_nfe_view['NpRedBCST'] != '') ? $read_itens_nfe_view['NpRedBCST'] : null;
                        $std->vBCST = ($read_itens_nfe_view['NvBCST'] != '') ? $read_itens_nfe_view['NvBCST'] : null;
                        $std->pICMSST = ($read_itens_nfe_view['NpICMSST'] != '') ? $read_itens_nfe_view['NpICMSST'] : null;
                        $std->vICMSST = ($read_itens_nfe_view['NvICMS'] != '') ? $read_itens_nfe_view['NvICMS'] : null;
                        $std->vBCFCPST = ($read_itens_nfe_view['NvBCFCPST'] != '') ? $read_itens_nfe_view['NvBCFCPST'] : null; //incluso no layout 4.00
                        $std->pFCPST = ($read_itens_nfe_view['NpFCPST'] != '') ? $read_itens_nfe_view['NpFCPST'] : null; //incluso no layout 4.00
                        $std->vFCPST = ($read_itens_nfe_view['NvFCPST'] != '') ? $read_itens_nfe_view['NvFCPST'] : null; //incluso no layout 4.00
                       
                        $elem = $nfe->tagICMSSN($std);
                    elseif($read_itens_nfe_view['NCST'] == '900'):
                        $std = new stdClass();
                        $std->item = $count_produto;
                        $std->orig = ($read_itens_nfe_view['Norig'] != '') ? $read_itens_nfe_view['Norig'] : null;
                        $std->CSOSN = ($read_itens_nfe_view['NCST'] != '') ? $read_itens_nfe_view['NCST'] : null;
                        $std->pCredSN = ($read_itens_nfe_view['NpCredSN'] != '') ? $read_itens_nfe_view['NpCredSN'] : null;
                        $std->vCredICMSSN = ($read_itens_nfe_view['NvCredICMSSN'] != '') ? $read_itens_nfe_view['NvCredICMSSN'] : null;
                        $std->modBCST = ($read_itens_nfe_view['NmodBCST'] != '') ? $read_itens_nfe_view['NmodBCST'] : null;
                        $std->pMVAST = ($read_itens_nfe_view['NpMVAST'] != '') ? $read_itens_nfe_view['NpMVAST'] : null;
                        $std->pRedBCST = ($read_itens_nfe_view['NpRedBCST'] != '') ? $read_itens_nfe_view['NpRedBCST'] : null;
                        $std->vBCST = ($read_itens_nfe_view['NvBCST'] != '') ? $read_itens_nfe_view['NvBCST'] : null;
                        $std->pICMSST = ($read_itens_nfe_view['NpICMSST'] != '') ? $read_itens_nfe_view['NpICMSST'] : null;
                        $std->vICMSST = ($read_itens_nfe_view['NvICMS'] != '') ? $read_itens_nfe_view['NvICMS'] : null;
                        $std->vBCFCPST = ($read_itens_nfe_view['NvBCFCPST'] != '') ? $read_itens_nfe_view['NvBCFCPST'] : null; //incluso no layout 4.00
                        $std->pFCPST = ($read_itens_nfe_view['NpFCPST'] != '') ? $read_itens_nfe_view['NpFCPST'] : null; //incluso no layout 4.00
                        $std->vFCPST = ($read_itens_nfe_view['NvFCPST'] != '') ? $read_itens_nfe_view['NvFCPST'] : null; //incluso no layout 4.00
                        $std->modBC = ($read_itens_nfe_view['NmodBC'] != '') ? $read_itens_nfe_view['NmodBC'] : null;
                        $std->vBC = ($read_itens_nfe_view['NvBC'] != '') ? $read_itens_nfe_view['NvBC'] : null;
                        $std->pRedBC = ($read_itens_nfe_view['NpRedBC'] != '') ? $read_itens_nfe_view['NpRedBC'] : null;
                        $std->pICMS = ($read_itens_nfe_view['NpICMS'] != '') ? $read_itens_nfe_view['NpICMS'] : null;
                        $std->vICMS = ($read_itens_nfe_view['NvICMS'] != '') ? $read_itens_nfe_view['NvICMS'] : null;

                        $elem = $nfe->tagICMSSN($std);
                    elseif($read_itens_nfe_view['NCST'] == '10Part' || $read_itens_nfe_view['NCST'] == '90Part'):
                        if($read_itens_nfe_view['NCST'] == '10Part'):
                            $CST_Prod = '10';
                        else:
                            $CST_Prod = '90';
                        endif;
                        
                        
                        $std = new stdClass();
                        $std->item = $count_produto;
                        $std->orig = ($read_itens_nfe_view['Norig'] != '') ? $read_itens_nfe_view['Norig'] : null;
                        $std->CST = ($CST_Prod != '') ? $CST_Prod : null;
                        $std->modBC = ($read_itens_nfe_view['NmodBC'] != '') ? $read_itens_nfe_view['NmodBC'] : null;
                        $std->vBC = ($read_itens_nfe_view['NvBC'] != '') ? $read_itens_nfe_view['NvBC'] : null;
                        $std->pRedBC = ($read_itens_nfe_view['NpRedBC'] != '') ? $read_itens_nfe_view['NpRedBC'] : null;
                        $std->pICMS = ($read_itens_nfe_view['NpICMS'] != '') ? $read_itens_nfe_view['NpICMS'] : null;
                        $std->vICMS = ($read_itens_nfe_view['NvICMS'] != '') ? $read_itens_nfe_view['NvICMS'] : null;
                        $std->modBCST = ($read_itens_nfe_view['NmodBCST'] != '') ? $read_itens_nfe_view['NmodBCST'] : null;
                        $std->pMVAST = ($read_itens_nfe_view['NpMVAST'] != '') ? $read_itens_nfe_view['NpMVAST'] : null;
                        $std->pRedBCST = ($read_itens_nfe_view['NpRedBCST'] != '') ? $read_itens_nfe_view['NpRedBCST'] : null;
                        $std->vBCST = ($read_itens_nfe_view['NvBCST'] != '') ? $read_itens_nfe_view['NvBCST'] : null;
                        $std->pICMSST = ($read_itens_nfe_view['NpICMSST'] != '') ? $read_itens_nfe_view['NpICMSST'] : null;
                        $std->vICMSST = ($read_itens_nfe_view['NvICMS'] != '') ? $read_itens_nfe_view['NvICMS'] : null;
                        $std->pBCOp = ($read_itens_nfe_view['NpBCOp'] != '') ? $read_itens_nfe_view['NpBCOp'] : null;
                        $std->UFST = ($read_itens_nfe_view['NUFST'] != '') ? $read_itens_nfe_view['NUFST'] : null;

                        $elem = $nfe->tagICMSPart($std);
                        
                    endif;
                    
                    //FIM ICMS
                    
                    //INICIA PARTILHA ICMS
                    
                    if($Ferraments->GetEmpresa('empresa_estado') != $read_nfe_view['EUF']):
                        $std = new stdClass();
                        $std->item = $count_produto;
                        $std->vBCUFDest = ($read_itens_nfe_view['IvProd'] != '') ? $read_itens_nfe_view['IvProd'] : null;
                        $std->vBCFCPUFDest = ($read_itens_nfe_view['IvProd'] != '') ? $read_itens_nfe_view['IvProd'] : null;
                        $std->pFCPUFDest = ($Ferraments->GetConfigNFe('config_nfe_fcp_padrao') != '') ? $Ferraments->GetConfigNFe('config_nfe_fcp_padrao') : null;
                        $std->pICMSUFDest = BuscaAliquota($Ferraments->GetEmpresa('empresa_estado'), $Ferraments->GetEmpresa('empresa_estado'));
                        $std->pICMSInter = BuscaAliquota($Ferraments->GetEmpresa('empresa_estado'), $read_nfe_view['EUF']);
                        $std->pICMSInterPart = ICMSInterEnvio(); 
                        
                        $ValFCP = ($read_itens_nfe_view['IvProd'] * ($Ferraments->GetConfigNFe('config_nfe_fcp_padrao') / 100));
                        $std->vFCPUFDest = ($ValFCP != '') ? number_format($ValFCP, 2, '.', '') : null;
                        
                        $ICMSINTRA = BuscaAliquota($Ferraments->GetEmpresa('empresa_estado'), $Ferraments->GetEmpresa('empresa_estado'));
                        
                        $ICMSINTER = BuscaAliquota($Ferraments->GetEmpresa('empresa_estado'), $read_nfe_view['EUF']);
                        
                        $ValDIFAL = $read_itens_nfe_view['IvProd'] * (($ICMSINTRA - $ICMSINTER) / 100);
                        
                        $ValUFDEST = $ValDIFAL * (ICMSInterEnvio() / 100);
                        $std->vICMSUFDest = ($ValUFDEST != '') ? number_format($ValUFDEST, 2, '.', '') : null;
                        
                        $ValUFREMET = $ValDIFAL * (ICMSInterRecebe() / 100);
                        $std->vICMSUFRemet = ($ValUFREMET != '') ? number_format($ValUFREMET, 2, '.', '') : null;
                        
                        $elem = $nfe->tagICMSUFDest($std);
                    endif;
                    
                    //FIM PARTILHA ICMS
                    
                    
                    //INICIO IPI
                    
                    if($read_itens_nfe_view['OCST'] != ''):
                        $std = new stdClass();
                        $std->item = $count_produto;
                        $std->clEnq = ($read_itens_nfe_view['OclEnq'] != '') ? $read_itens_nfe_view['OclEnq'] : null;
                        $std->CNPJProd = ($read_itens_nfe_view['OCNPJProd'] != '') ? $read_itens_nfe_view['OCNPJProd'] : null;
                        $std->cSelo = ($read_itens_nfe_view['OcSelo'] != '') ? $read_itens_nfe_view['OcSelo'] : null;
                        $std->qSelo = ($read_itens_nfe_view['OqSelo'] != '') ? $read_itens_nfe_view['OqSelo'] : null;
                        $std->cEnq = ($read_itens_nfe_view['OcEnq'] != '') ? $read_itens_nfe_view['OcEnq'] : null;
                        $std->CST = ($read_itens_nfe_view['OCST'] != '') ? $read_itens_nfe_view['OCST'] : null;
                        if($read_itens_nfe_view['OCST'] == '00' || $read_itens_nfe_view['OCST'] == '49' || $read_itens_nfe_view['OCST'] == '50' || $read_itens_nfe_view['OCST'] == '99'):
                            if($read_itens_nfe_view['OTipoCalc'] == '1'):
                                $std->vBC = ($read_itens_nfe_view['OvBC'] != '') ? $read_itens_nfe_view['OvBC'] : null;
                                $std->pIPI = ($read_itens_nfe_view['OpIPI'] != '') ? $read_itens_nfe_view['OpIPI'] : null;
                                $std->vIPI = ($read_itens_nfe_view['OvIPI'] != '') ? $read_itens_nfe_view['OvIPI'] : null;
                            elseif($read_itens_nfe_view['OTipoCalc'] == '2'):
                                $std->qUnid = ($read_itens_nfe_view['IqCom'] != '') ? $read_itens_nfe_view['IqCom'] : null;
                                $std->vUnid = ($read_itens_nfe_view['OvUnid'] != '') ? $read_itens_nfe_view['OvUnid'] : null;
                                $std->vIPI = ($read_itens_nfe_view['OvIPI'] != '') ? $read_itens_nfe_view['OvIPI'] : null;
                            endif;
                        endif;
                        $elem = $nfe->tagIPI($std);
                    endif;
                    
                    //FIM IPI
                    
                    
                    //INICIO PIS
                    $std = new stdClass();
                    $std->item = $count_produto;
                    $std->CST = ($read_itens_nfe_view['QCST'] != '') ? $read_itens_nfe_view['QCST'] : null;
                    if($read_itens_nfe_view['QCST'] == '01' || $read_itens_nfe_view['QCST'] == '02'):
                        $std->vBC = ($read_itens_nfe_view['QvBC'] != '') ? $read_itens_nfe_view['QvBC'] : null;
                        $std->pPIS = ($read_itens_nfe_view['QpPIS'] != '') ? $read_itens_nfe_view['QpPIS'] : null;
                        $std->vPIS = ($read_itens_nfe_view['QvPIS'] != '') ? $read_itens_nfe_view['QvPIS'] : null;
                    elseif($read_itens_nfe_view['QCST'] == '03'):
                        $std->vAliqProd = ($read_itens_nfe_view['QvAliqProd'] != '') ? $read_itens_nfe_view['QvAliqProd'] : null;
                        $std->qBCProd = ($read_itens_nfe_view['IqCom'] != '') ? $read_itens_nfe_view['IqCom'] : null;
                        $std->vPIS = ($read_itens_nfe_view['QvPIS'] != '') ? $read_itens_nfe_view['QvPIS'] : null;
                    elseif($read_itens_nfe_view['QCST'] == '99'):
                        if($read_itens_nfe_view['QTipoCalc'] == '1'):
                            $std->vBC = ($read_itens_nfe_view['QvBC'] != '') ? $read_itens_nfe_view['QvBC'] : null;
                            $std->pPIS = ($read_itens_nfe_view['QpPIS'] != '') ? $read_itens_nfe_view['QpPIS'] : null;
                            $std->vPIS = ($read_itens_nfe_view['QvPIS'] != '') ? $read_itens_nfe_view['QvPIS'] : null;
                        elseif($read_itens_nfe_view['QTipoCalc'] == '1'):
                            $std->vAliqProd = ($read_itens_nfe_view['QvAliqProd'] != '') ? $read_itens_nfe_view['QvAliqProd'] : null;
                            $std->qBCProd = ($read_itens_nfe_view['IqCom'] != '') ? $read_itens_nfe_view['IqCom'] : null;
                            $std->vPIS = ($read_itens_nfe_view['QvPIS'] != '') ? $read_itens_nfe_view['QvPIS'] : null;
                        endif;
                    endif;

                    $elem = $nfe->tagPIS($std);
                    
                    //FIM PIS
                    
                    //INICIO PISST
                    if($read_itens_nfe_view['RTipoCalc'] == '1'):
                        $std = new stdClass();
                        $std->item = $count_produto;
                        $std->vBC = ($read_itens_nfe_view['RvBC'] != '') ? $read_itens_nfe_view['RvBC'] : null;
                        $std->pPIS = ($read_itens_nfe_view['RpPIS'] != '') ? $read_itens_nfe_view['RpPIS'] : null;
                        $std->vPIS =  ($read_itens_nfe_view['RvPIS'] != '') ? $read_itens_nfe_view['RvPIS'] : null;
                        $elem = $nfe->tagPISST($std);
                    elseif($read_itens_nfe_view['RTipoCalc'] == '2'):
                        $std = new stdClass();
                        $std->item = $count_produto;
                        $std->qBCProd = ($read_itens_nfe_view['IqCom'] != '') ? $read_itens_nfe_view['IqCom'] : null;
                        $std->vAliqProd = ($read_itens_nfe_view['RvAliqProd'] != '') ? $read_itens_nfe_view['RvAliqProd'] : null;
                        $std->vPIS = ($read_itens_nfe_view['RvPIS'] != '') ? $read_itens_nfe_view['RvPIS'] : null;
                        $elem = $nfe->tagPISST($std);
                    endif;
                    //FIM PISST
                    
                    
                    
                    //INICIO COFINS
                    $std = new stdClass();
                    $std->item = $count_produto;
                    $std->CST = ($read_itens_nfe_view['SCST'] != '') ? $read_itens_nfe_view['SCST'] : null;
                    if($read_itens_nfe_view['SCST'] == '01' || $read_itens_nfe_view['SCST'] == '02'):
                        $std->vBC = ($read_itens_nfe_view['SvBC'] != '') ? $read_itens_nfe_view['SvBC'] : null;
                        $std->pCOFINS = ($read_itens_nfe_view['SpCOFINS'] != '') ? $read_itens_nfe_view['SpCOFINS'] : null;
                        $std->vCOFINS = ($read_itens_nfe_view['SvCOFINS'] != '') ? $read_itens_nfe_view['SvCOFINS'] : null;
                    elseif($read_itens_nfe_view['SCST'] == '03'):
                        $std->vAliqProd = ($read_itens_nfe_view['SvAliqProd'] != '') ? $read_itens_nfe_view['SvAliqProd'] : null;
                        $std->qBCProd = ($read_itens_nfe_view['IqCom'] != '') ? $read_itens_nfe_view['IqCom'] : null;
                        $std->vCOFINS = ($read_itens_nfe_view['SvCOFINS'] != '') ? $read_itens_nfe_view['SvCOFINS'] : null;
                    elseif($read_itens_nfe_view['SCST'] == '99'):
                        if($read_itens_nfe_view['STipoCalc'] == '1'):
                            $std->vBC = ($read_itens_nfe_view['SvBC'] != '') ? $read_itens_nfe_view['SvBC'] : null;
                            $std->pCOFINS = ($read_itens_nfe_view['SpCOFINS'] != '') ? $read_itens_nfe_view['SpCOFINS'] : null;
                            $std->vCOFINS = ($read_itens_nfe_view['SvCOFINS'] != '') ? $read_itens_nfe_view['SvCOFINS'] : null;
                        elseif($read_itens_nfe_view['STipoCalc'] == '1'):
                            $std->vAliqProd = ($read_itens_nfe_view['SvAliqProd'] != '') ? $read_itens_nfe_view['SvAliqProd'] : null;
                            $std->qBCProd = ($read_itens_nfe_view['IqCom'] != '') ? $read_itens_nfe_view['IqCom'] : null;
                            $std->vCOFINS = ($read_itens_nfe_view['SvCOFINS'] != '') ? $read_itens_nfe_view['SvCOFINS'] : null;
                        endif;
                    endif;

                    $elem = $nfe->tagCOFINS($std);
                    
                    //FIM COFINS
                    
                    
                    //INICIO COFINSST
                    if($read_itens_nfe_view['TTipoCalc'] == '1'):
                        $std = new stdClass();
                        $std->item = $count_produto;
                        $std->vBC = ($read_itens_nfe_view['TvBC'] != '') ? $read_itens_nfe_view['TvBC'] : null;
                        $std->pCOFINS = ($read_itens_nfe_view['TpCOFINS'] != '') ? $read_itens_nfe_view['TpCOFINS'] : null;
                        $std->vCOFINS =  ($read_itens_nfe_view['TvCOFINS'] != '') ? $read_itens_nfe_view['TvCOFINS'] : null;
                        $elem = $nfe->tagCOFINSST($std);
                    elseif($read_itens_nfe_view['TTipoCalc'] == '2'):
                        $std = new stdClass();
                        $std->item = $count_produto;
                        $std->qBCProd = ($read_itens_nfe_view['IqCom'] != '') ? $read_itens_nfe_view['IqCom'] : null;
                        $std->vAliqProd = ($read_itens_nfe_view['TvAliqProd'] != '') ? $read_itens_nfe_view['TvAliqProd'] : null;
                        $std->vCOFINS = ($read_itens_nfe_view['TvCOFINS'] != '') ? $read_itens_nfe_view['TvCOFINS'] : null;
                        $elem = $nfe->tagCOFINSST($std);
                    endif;
                    
                    //FIM COFINSST
                endforeach;
            endif;
            
            //INICIO ICMS TOT
            
            $std = new stdClass();
            $std->vBC = null;
            $std->vICMS = null;
            $std->vICMSDeson = null;
            $std->vFCP = null; //incluso no layout 4.00
            $std->vBCST = null;
            $std->vST = null;
            $std->vFCPST = null; //incluso no layout 4.00
            $std->vFCPSTRet = null; //incluso no layout 4.00
            $std->vProd = null;
            $std->vFrete = null;
            $std->vSeg = null;
            $std->vDesc = null;
            $std->vII = null;
            $std->vIPI = null;
            $std->vIPIDevol = null; //incluso no layout 4.00
            $std->vPIS = null;
            $std->vCOFINS = null;
            $std->vOutro = null;
            $std->vNF = null;
            $std->vTotTrib = null;

            $elem = $nfe->tagICMSTot($std);
            
            //FIM ICMS TOT
            
            
            //INICIA RETENCOES
            
            
            if($read_nfe_view['meuRetencoes'] == '1'):
                
                $std = new stdClass();
                $std->vRetPIS = ($read_nfe_view['WvRetPIS'] != '') ? $read_nfe_view['WvRetPIS'] : null;
                $std->vRetCOFINS = ($read_nfe_view['WvRetCOFINS'] != '') ? $read_nfe_view['WvRetCOFINS'] : null;
                $std->vRetCSLL = ($read_nfe_view['WvRetCSLL'] != '') ? $read_nfe_view['WvRetCSLL'] : null;
                $std->vBCIRRF = ($read_nfe_view['WvBCIRRF'] != '') ? $read_nfe_view['WvBCIRRF'] : null;
                $std->vIRRF = ($read_nfe_view['WvIRRF'] != '') ? $read_nfe_view['WvIRRF'] : null;
                $std->vBCRetPrev = ($read_nfe_view['WvBCRetPrev'] != '') ? $read_nfe_view['WvBCRetPrev'] : null;
                $std->vRetPrev = ($read_nfe_view['WvRetPrev'] != '') ? $read_nfe_view['WvRetPrev'] : null;

                $elem = $nfe->tagretTrib($std);
                
            endif;
            
            //FIM RETENCOES
            
            
            //INICIA TIPO FRETE
            
            $std = new stdClass();
            $std->modFrete = $read_nfe_view['XmodFrete'];

            $elem = $nfe->tagtransp($std);
            
            //FIM TIPO FRETE
            
            //INICIO DADOS TRANSPORTE
            
            if($read_nfe_view['XxNome'] != ''):
                
                $std = new stdClass();
                $std->xNome = ($read_nfe_view['XxNome'] != '') ? $read_nfe_view['XxNome'] : null;
                $std->IE = ($read_nfe_view['XIE'] != '') ? $read_nfe_view['XIE'] : null;
                $std->xEnder = ($read_nfe_view['XxEnder'] != '') ? $read_nfe_view['XxEnder'] : null;
                $std->xMun = ($read_nfe_view['XxMun'] != '') ? $read_nfe_view['XxMun'] : null;
                $std->UF = ($read_nfe_view['XUF'] != '') ? $read_nfe_view['XUF'] : null;
                if(strlen($read_nfe_view['XCNPJ']) == '11'):
                    $std->CNPJ = null;
                    $std->CPF = $read_nfe_view['XCNPJ'];
                elseif(strlen($read_nfe_view['XCNPJ']) == '14'):
                    $std->CNPJ = $read_nfe_view['XCNPJ'];
                    $std->CPF = null;
                else:
                    $std->CNPJ = null;
                    $std->CPF = null;
                endif;

                $elem = $nfe->tagtransporta($std);
                
            endif;
            
            //FIM DADOS TRANSPORTE
            
            //INFORMAR RETENCOES TRANSPORTE
            
            if($read_nfe_view['meuRetTrans'] == '1'):
                $std = new stdClass();
                $std->vServ = ($read_nfe_view['XvServ'] != '') ? $read_nfe_view['XvServ'] : null;
                $std->vBCRet = ($read_nfe_view['XvBCRet'] != '') ? $read_nfe_view['XvBCRet'] : null;
                $std->pICMSRet = ($read_nfe_view['XpICMSRet'] != '') ? $read_nfe_view['XpICMSRet'] : null;
                $std->vICMSRet = ($read_nfe_view['XvICMSRet'] != '') ? $read_nfe_view['XvICMSRet'] : null;
                $std->CFOP = ($read_nfe_view['XCFOP'] != '') ? $read_nfe_view['XCFOP'] : null;
                $std->cMunFG = ($read_nfe_view['XcMunFG'] != '') ? $read_nfe_view['XcMunFG'] : null;

                $elem = $nfe->tagveicTransp($std);
            endif;
            
            //FIM INFORMAR RETENCOES TRANSPORTE
            
            
            //INICIO DADOS VEICULO
            
            if($read_nfe_view['Xplaca'] != ''):
                $std = new stdClass();
                $std->placa = ($read_nfe_view['Xplaca'] != '') ? $read_nfe_view['Xplaca'] : null;
                $std->UF = ($read_nfe_view['XvUF'] != '') ? $read_nfe_view['XvUF'] : null;
                $std->RNTC = ($read_nfe_view['XRNTC'] != '') ? $read_nfe_view['XRNTC'] : null;

                $elem = $nfe->tagveicTransp($std);
                
                $std = new stdClass();
                $std->placa = ($read_nfe_view['Xplaca'] != '') ? $read_nfe_view['Xplaca'] : null;
                $std->UF = ($read_nfe_view['XvUF'] != '') ? $read_nfe_view['XvUF'] : null;
                $std->RNTC = ($read_nfe_view['XRNTC'] != '') ? $read_nfe_view['XRNTC'] : null;
                $std->vagao = ($read_nfe_view['Xvagao'] != '') ? $read_nfe_view['Xvagao'] : null;
                $std->balsa = ($read_nfe_view['Xbalsa'] != '') ? $read_nfe_view['Xbalsa'] : null;

                $elem = $nfe->tagreboque($std);
            endif;
            
            //FIM DADOS VEICULO
            
            
            //INICIO DADOS VOLUMA
            
            if($read_nfe_view['XqVol'] != ''):
                $std = new stdClass();
                $std->item = 1;
                $std->qVol = ($read_nfe_view['XqVol'] != '') ? $read_nfe_view['XqVol'] : null;
                $std->esp = ($read_nfe_view['Xesp'] != '') ? $read_nfe_view['Xesp'] : null;
                $std->marca = ($read_nfe_view['Xmarca'] != '') ? $read_nfe_view['Xmarca'] : null;
                $std->nVol = ($read_nfe_view['XnVol'] != '') ? $read_nfe_view['XnVol'] : null;
                $std->pesoL = ($read_nfe_view['XpesoL'] != '') ? $read_nfe_view['XpesoL'] : null;
                $std->pesoB = ($read_nfe_view['XpesoB'] != '') ? $read_nfe_view['XpesoB'] : null;

                $elem = $nfe->tagvol($std);
            endif;
            
            //FIM DADOS VOLUME
            
            
            //INICIO LACRE
            
            if($read_nfe_view['Xlacres'] != ''):
                $std = new stdClass();
                $std->item = 1;
                $std->nLacre = ($read_nfe_view['Xlacres'] != '') ? $read_nfe_view['Xlacres'] : null;

                $elem = $nfe->taglacres($std);
            endif;
            
            //FIM LACRE
            
            //INICIO FATURA
            
            if($read_nfe_view['YnFat'] != ''):
                $std = new stdClass();
                $std->nFat = ($read_nfe_view['YnFat'] != '') ? $read_nfe_view['YnFat'] : null;
                $std->vOrig = ($read_nfe_view['YvOrig'] == '' || $read_nfe_view['YvOrig'] == '0.00') ? null : $read_nfe_view['YvOrig'];
                $std->vDesc = ($read_nfe_view['YvDesc'] == '' || $read_nfe_view['YvDesc'] == '0.00') ? null : $read_nfe_view['YvDesc'];
                $std->vLiq = ($read_nfe_view['YvLiq'] == '' || $read_nfe_view['YvLiq'] == '0.00') ? null : $read_nfe_view['YvLiq'];

                $elem = $nfe->tagfat($std);
            endif;
            
            //FIM FATURA
            
            
            
            //INICIO DUPLICATA
            
            $read_duplicata = $DB->Read('duplicata_nfe', "WHERE duplicata_nfe_id_nfe = '".$read_nfe_view['nfe_id']."'");
            if($DB->NumQuery($read_duplicata) > '0'):
                foreach($read_duplicata as $read_duplicata_view):
                    $std = new stdClass();
                    $std->nDup = ($read_duplicata_view['YnDup'] != '') ? $read_duplicata_view['YnDup'] : null;
                    $std->dVenc = ($read_duplicata_view['YdVenc'] != '') ? $read_duplicata_view['YdVenc'] : null;
                    $std->vDup = ($read_duplicata_view['YvDup'] != '') ? $read_duplicata_view['YvDup'] : null;

                    $elem = $nfe->tagdup($std);
                endforeach;
            endif;
            
            //FIM DUPLICATA
            
            
            //INICIO DADOS DE PAGAMENTO
            $std = new stdClass();
            $std->vTroco = null;

            $elem = $nfe->tagpag($std);
            
            $std = new stdClass();
            $std->tPag = '14';
            $std->vPag = $read_nfe_view['YvLiq'];
            $std->CNPJ = null;
            $std->tBand = null;
            $std->cAut = null;
            $std->tpIntegra = null;
            $std->indPag = '0';

            $elem = $nfe->tagdetPag($std);
            
            //FIM DADOS DE PAGAMENTO
            
            
            //INICIO INFO COMPLEMENTARES
            
            $std = new stdClass();
            $std->infAdFisco = ($read_nfe_view['ZinfAdFisco'] != '') ? $read_nfe_view['ZinfAdFisco'] : null;
            $std->infCpl = ($read_nfe_view['ZinfCpl'] != '') ? $read_nfe_view['ZinfCpl'] : null;

            $elem = $nfe->taginfAdic($std);
            
            //FIM INFO COMPLEMENTARES
        
            //GERA O XML PEGANDO AS VARIÁVEIS ACIMA
            $Result = $nfe->montaNFe();
            if($Result):
                header('Content-type: text/xml; charset=UTF-8');
                $XML = $nfe->getXML();
                $Chave = $nfe->getChave();
                if($Ferraments->GetConfigNFe('config_nfe_ambiente') == '1'):
                    $PastaAmbiente = 'producao';
                else:
                    $PastaAmbiente = 'homologacao';
                endif;
                $Filename = "../XML/NF-e/{$Ferraments->GetEmpresa('empresa_cpf_cnpj')}/{$PastaAmbiente}/temporarias/{$Chave}-nfe.xml";
                
                $UpdateNFe['nfe_chave'] = $Chave;
                $DB->Update('nfe', $UpdateNFe, "WHERE nfe_id = '".$getGet."'");

                file_put_contents($Filename, $XML);
                chmod($Filename, 0777);
                $jSON['msg'] = 'XML gerado com sucesso';
                $jSON['type'] = 'ok';
                $jSON['title'] = 'ok';
            else:
                $jSON['msg'] = 'XML não pode ser gerado';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            endif;
        endforeach;
    endif;
    echo json_encode($jSON);