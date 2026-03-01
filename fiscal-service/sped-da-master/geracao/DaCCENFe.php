<?php
    error_reporting(E_ALL);
    ini_set('display_errors', 'On');
    require_once '../bootstrap.php';
    use NFePHP\DA\NFe\Dacce;
    use NFePHP\DA\Legacy\FilesFolders;
    
    require_once '../../_class/AutoLoad.php';
    
    $DB = new Database();
    $Ferraments = new Ferraments();
    
    $jSON = array();
    $getGet = filter_input(INPUT_GET, 'id');
    $read_cce_nfe = $DB->ReadComposta("SELECT * FROM cce_nfe WHERE cce_nfe_id = '".$getGet."' LIMIT 1");
    if ($DB->NumQuery($read_cce_nfe) == '0'):
        echo "<script>window.close();</script>";
    else:
        foreach($read_cce_nfe as $read_cce_nfe_view):
            $Sequencia = $read_cce_nfe_view['cce_nfe_cont'];
            $IdNFe = $read_cce_nfe_view['cce_nfe_id_nfe'];
        endforeach;
        $read_nfe = $DB->ReadComposta("SELECT * FROM nfe WHERE nfe_id = '".$IdNFe."' LIMIT 1");
        if($DB->NumQuery($read_nfe) > '0'):
            
            $aEnd = array(
                'razao' => $Ferraments->GetEmpresa('empresa_nome_razao'),
                'logradouro' => $Ferraments->GetEmpresa('empresa_endereco'),
                'numero' => $Ferraments->GetEmpresa('empresa_numero'),
                'complemento' => $Ferraments->GetEmpresa('empresa_complemento'),
                'bairro' => $Ferraments->GetEmpresa('empresa_bairro'),
                'CEP' => $Ferraments->GetEmpresa('empresa_cep'),
                'municipio' => $Ferraments->GetEmpresa('empresa_cidade'),
                'UF' => $Ferraments->GetEmpresa('empresa_estado'),
                'telefone' => $Ferraments->GetEmpresa('empresa_telefone'),
                'email' => $Ferraments->GetEmpresa('empresa_email') 
            );
            foreach($read_nfe as $read_nfe_view):
                $Chave = $read_nfe_view['nfe_chave'];
                $Recibo = $read_nfe_view['nfe_recibo'];
            endforeach;
            if($Ferraments->GetConfigNFe('config_nfe_ambiente') == '1'):
                $PastaAmbiente = 'producao';
            else:
                $PastaAmbiente = 'homologacao';
            endif;
            $Filename = "../../sped-nfe-master/XML/NF-e/{$Ferraments->GetEmpresa('empresa_cpf_cnpj')}/{$PastaAmbiente}/cartacorrecao/{$Chave}-{$Sequencia}-nfe.xml";
            $xml = $Filename;
            $docxml = FilesFolders::readFile($xml);
            try {
                $docxml = FilesFolders::readFile($xml);
                $dacce = new Dacce($docxml, 'P', 'A4', 'images/logo.jpg', 'I', $aEnd);
                $id = $dacce->chNFe . '-CCE';
                $teste = $dacce->printDACCE($id.'.pdf', 'I');
            } catch (InvalidArgumentException $e) {
                echo $e->getMessage();
            } catch (RuntimeException $e) {
                echo $e->getMessage();
            }
        endif;
    endif;