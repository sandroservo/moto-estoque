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
    $getGet = filter_input(INPUT_GET, 'id');
    $getJust = filter_input(INPUT_GET, 'just');
    $read_nfe = $DB->ReadComposta("SELECT * FROM nfe WHERE nfe_id = '".$getGet."' AND nfe_status IN(3,5) LIMIT 1");
    if ($DB->NumQuery($read_nfe) == '0'):
        $jSON['msg'] = 'Essa nota não pode emitir cce';
        $jSON['type'] = 'error';
        $jSON['title'] = 'Erro';
    else:
        $configJson = json_encode($arr);
        $pfxcontent = file_get_contents('../certificados/'.$Ferraments->GetConfigNFe('config_nfe_certificado'));
        foreach($read_nfe as $read_nfe_view):
            $Chave = $read_nfe_view['nfe_chave'];
            $Recibo = $read_nfe_view['nfe_recibo'];
            $Protocolo = $read_nfe_view['nfe_prot'];
        endforeach;
        try {
            $tools = new Tools($configJson, Certificate::readPfx($pfxcontent, $Ferraments->GetConfigNFe('config_nfe_certificado_senha')));
            if($Ferraments->GetConfigNFe('config_nfe_ambiente') == '1'):
                $PastaAmbiente = 'producao';
            else:
                $PastaAmbiente = 'homologacao';
            endif;
            
            $tools->model('55');
            $read_cce = $DB->Read('cce_nfe', "WHERE cce_nfe_id_nfe = '".$getGet."' ORDER BY cce_nfe_cont DESC LIMIT 1");
            if($DB->NumQuery($read_cce) > '0'):
                foreach($read_cce as $read_cce_view):
                    $sequencia_cce = $read_cce_view['cce_nfe_cont'] + 1;
                endforeach;
            else:
                $sequencia_cce = '1';
            endif;
            
            $nSeqEvento = $sequencia_cce;
            $response = $tools->sefazCCe($Chave, $getJust, $nSeqEvento);
            $stdCl = new Standardize($response);
            
            $arr = $stdCl->toArray();
            
            $std = $stdCl->toStd();
            
            if($std->cStat != 128):
                $jSON['msg'] = 'O lote nem foi processado, houve um problema '.$std->xMotivo;
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            else:
                $cStat = $std->retEvento->infEvento->cStat;
                if($cStat == '135' || $cStat == '136'):
                    $xml = Complements::toAuthorize($tools->lastRequest, $response);
                    $XML = "../XML/NF-e/{$Ferraments->GetEmpresa('empresa_cpf_cnpj')}/{$PastaAmbiente}/cartacorrecao/{$Chave}-{$sequencia_cce}-nfe.xml";
                    file_put_contents($XML, $xml);
                    chmod($XML, 0777);
                    
                    $UpdateNFe['nfe_status'] = '5';
                    $DB->Update('nfe', $UpdateNFe, "WHERE nfe_id = '".$getGet."'");
                    
                    $CCeForm['cce_nfe_id_nfe'] = $getGet;
                    $CCeForm['cce_nfe_cont'] = $sequencia_cce;
                    $CCeForm['cce_nfe_just'] = $getJust;
                    $DB->Create('cce_nfe', $CCeForm);
                    
                    $jSON['msg'] = 'Operação realizada com sucesso ';
                    $jSON['type'] = 'ok';
                    $jSON['title'] = 'ok';
                else:
                    $jSON['msg'] = 'XML não pode ser cancelado: '.$std->retEvento->infEvento->xMotivo;
                    $jSON['type'] = 'error';
                    $jSON['title'] = 'Erro';
                endif;
            endif;
            
        } catch (\Exception $e) {
            $jSON['msg'] = 'XML não pode ser consultado';
            $jSON['error'] = $e->getMessage();
            $jSON['type'] = 'error';
            $jSON['title'] = 'Erro';
        }  
    endif;
    echo json_encode($jSON);
    
    