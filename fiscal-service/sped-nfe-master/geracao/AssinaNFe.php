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
    $read_nfe = $DB->ReadComposta("SELECT * FROM nfe WHERE nfe_id = '".$getGet."' AND nfe_status IN(0,1,2) LIMIT 1");
    if ($DB->NumQuery($read_nfe) == '0'):
        $jSON['msg'] = 'Essa nota não pode ser gerada';
        $jSON['type'] = 'error';
        $jSON['title'] = 'Erro';
    else:
        $configJson = json_encode($arr);
        $pfxcontent = file_get_contents('../certificados/'.$Ferraments->GetConfigNFe('config_nfe_certificado'));
        foreach($read_nfe as $read_nfe_view):
            $Chave = $read_nfe_view['nfe_chave'];
        endforeach;
        try {
            $tools = new Tools($configJson, Certificate::readPfx($pfxcontent, $Ferraments->GetConfigNFe('config_nfe_certificado_senha')));
            if($Ferraments->GetConfigNFe('config_nfe_ambiente') == '1'):
                $PastaAmbiente = 'producao';
            else:
                $PastaAmbiente = 'homologacao';
            endif;
            $XML = "../XML/NF-e/{$Ferraments->GetEmpresa('empresa_cpf_cnpj')}/{$PastaAmbiente}/temporarias/{$Chave}-nfe.xml";
            
            $response = $tools->signNFe(file_get_contents($XML));
            
            $Filename = "../XML/NF-e/{$Ferraments->GetEmpresa('empresa_cpf_cnpj')}/{$PastaAmbiente}/assinadas/{$Chave}-nfe.xml";
            file_put_contents($Filename, $response);
            chmod($Filename, 0777);
            
            $UpdateNFe['nfe_status'] = '1';
            $DB->Update('nfe', $UpdateNFe, "WHERE nfe_id = '".$getGet."'");
            
            
            $jSON['msg'] = 'XML assinado com sucesso';
            $jSON['type'] = 'ok';
            $jSON['title'] = 'ok';
        } catch (\Exception $e) {
            $jSON['msg'] = 'XML não pode ser assinado';
            $jSON['error'] = $e->getMessage();
            $jSON['type'] = 'error';
            $jSON['title'] = 'Erro';
        }  
    endif;
    echo json_encode($jSON);
    
    