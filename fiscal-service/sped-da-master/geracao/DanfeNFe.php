<?php
    error_reporting(E_ALL);
    ini_set('display_errors', 'On');
    require_once '../bootstrap.php';
    use NFePHP\DA\NFe\Danfe;
    use NFePHP\DA\Legacy\FilesFolders;
    
    require_once '../../_class/AutoLoad.php';
    
    $DB = new Database();
    $Ferraments = new Ferraments();
    
    $jSON = array();
    $getGet = filter_input(INPUT_GET, 'id');
    $read_nfe = $DB->ReadComposta("SELECT * FROM nfe WHERE nfe_id = '".$getGet."' AND nfe_status IN(3,4,5) LIMIT 1");
    if ($DB->NumQuery($read_nfe) == '0'):
        echo "<script>window.close();</script>";
    else:
        foreach($read_nfe as $read_nfe_view):
            $Chave = $read_nfe_view['nfe_chave'];
            $Recibo = $read_nfe_view['nfe_recibo'];
        endforeach;
        if($Ferraments->GetConfigNFe('config_nfe_ambiente') == '1'):
            $PastaAmbiente = 'producao';
        else:
            $PastaAmbiente = 'homologacao';
        endif;
        $Filename = "../../sped-nfe-master/XML/NF-e/{$Ferraments->GetEmpresa('empresa_cpf_cnpj')}/{$PastaAmbiente}/enviadas/aprovadas/{$Chave}-nfe.xml";
        $xml = $Filename;
        $docxml = FilesFolders::readFile($xml);
        try {
            $danfe = new Danfe($docxml, 'P', 'A4', '', 'I', '');
            $id = $danfe->montaDANFE();
            $pdf = $danfe->render();
            //o pdf porde ser exibido como view no browser
            //salvo em arquivo
            //ou setado para download forçado no browser 
            //ou ainda gravado na base de dados
            header('Content-Type: application/pdf');
            echo $pdf;
        } catch (InvalidArgumentException $e) {
            echo "Ocorreu um erro durante o processamento :" . $e->getMessage();
        }   
    endif;