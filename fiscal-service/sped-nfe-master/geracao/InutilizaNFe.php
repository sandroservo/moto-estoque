<?php
    session_start();
    ob_start();
    error_reporting(E_ALL);
    ini_set('display_errors', 'On');
    require_once '../bootstrap.php';
    require_once '../../_class/AutoLoad.php';
    
    $DB = new Database();
    $Ferraments = new Ferraments();
    
    use NFePHP\NFe\Tools;
    use NFePHP\Common\Certificate;
    use NFePHP\NFe\Common\Standardize;
    use NFePHP\NFe\Complements;
    
    $arr = [
        "atualizacao" => $Ferraments->GetEmpresa('empresa_data_hora'),
        "tpAmb" => intval($Ferraments->GetConfigNFe('config_nfe_ambiente')),
        "razaosocial" => $Ferraments->GetEmpresa('empresa_nome_razao'),
        "cnpj" => $Ferraments->GetEmpresa('empresa_cpf_cnpj'),
        "siglaUF" => $Ferraments->GetEmpresa('empresa_estado'),
        "schemes" => "PL_009_V4",
        "versao" => '4.00',
        "tokenIBPT" => "",
        "CSC" => "",
        "CSCid" => "",
        "proxyConf" => [
            "proxyIp" => "",
            "proxyPort" => "",
            "proxyUser" => "",
            "proxyPass" => ""
        ]   
    ];
    $jSON = array();
    $getSerie = filter_input(INPUT_GET, 'serie_nfe');
    $getNumIni = filter_input(INPUT_GET, 'num_inicial');
    $getNumFim = filter_input(INPUT_GET, 'num_final');
    $getJust = filter_input(INPUT_GET, 'just');
    
    if($getSerie == '' || $getNumIni == '' || $getNumFim == '' || $getJust == ''):
        $jSON['msg'] = 'Existem campos em branco';
        $jSON['type'] = 'error';
        $jSON['title'] = 'Erro';
    else:
        $configJson = json_encode($arr);
        $pfxcontent = file_get_contents('../certificados/'.$Ferraments->GetConfigNFe('config_nfe_certificado'));
        try {
            $tools = new Tools($configJson, Certificate::readPfx($pfxcontent, $Ferraments->GetConfigNFe('config_nfe_certificado_senha')));
            if($Ferraments->GetConfigNFe('config_nfe_ambiente') == '1'):
                $PastaAmbiente = 'producao';
            else:
                $PastaAmbiente = 'homologacao';
            endif;

            $nSerie = $getSerie;
            $nIni = $getNumIni;
            $nFin = $getNumFim;
            $xJust = $getJust;
            $response = $tools->sefazInutiliza($nSerie, $nIni, $nFin, $xJust);
            
            $stdCl = new Standardize($response);
            $std = $stdCl->toStd();
            $arr = $stdCl->toArray();
            
            if($std->infInut->cStat == '102'):
                $jSON['msg'] = $std->infInut->xMotivo;
                $jSON['type'] = 'ok';
                $jSON['title'] = 'ok';
                
                $InutilizaForm['inutiliza_nfe_serie'] = $std->infInut->serie;
                $InutilizaForm['inutiliza_nfe_num_ini'] = $std->infInut->nNFIni;
                $InutilizaForm['inutiliza_nfe_num_fim'] = $std->infInut->nNFFin;
                $InutilizaForm['inutiliza_nfe_just'] = $getJust;
                $InutilizaForm['inutiliza_nfe_ambiente'] = $std->infInut->tpAmb;
                $InutilizaForm['inutiliza_nfe_mod'] = $std->infInut->mod;
                $InutilizaForm['inutiliza_nfe_cnpj'] = $std->infInut->CNPJ;
                $InutilizaForm['inutiliza_nfe_prot'] = $std->infInut->nProt;
                $DB->Create('inutiliza_nfe', $InutilizaForm);
            else:
                $jSON['msg'] = 'Inutilização não pode ser finalizada: '.$std->infInut->xMotivo;
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            endif;

        } catch (\Exception $e) {
            $jSON['msg'] = 'Inutilização não pode ser finalizada';
            $jSON['type'] = 'error';
            $jSON['title'] = 'Erro';
        } 
    endif;
    echo json_encode($jSON);
    
    