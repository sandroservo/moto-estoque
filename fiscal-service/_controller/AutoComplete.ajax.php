<?php
session_start();
ob_start();

require_once '../_class/AutoLoad.php';
$DB = new Database();

$jSON = array();
$getPost['action'] = addslashes(trim(strip_tags($_GET['action'])));
$getPost['term']   = addslashes(trim(strip_tags($_GET['term'])));
$getPost['ide']    = addslashes(trim(strip_tags($_GET['ide'])));
if (empty($getPost['action'])):
    
else:
    $Post1 = array_map("strip_tags", $getPost);
    $Post = array_map("trim", $Post1);
    $Action = $Post['action'];
    unset($Post['action']);
    switch ($Action):
        case 'load_contato':
            $read_contato = $DB->ReadComposta("SELECT contato_nome_razao, contato_nome_fantasia, contato_cpf_cnpj, contato_id FROM contato WHERE (contato_nome_razao LIKE '%".$Post['term']."%') OR (contato_nome_fantasia LIKE '%".$Post['term']."%') OR (contato_cpf_cnpj LIKE '%".$Post['term']."%') ORDER BY contato_nome_razao ASC");
            if($DB->NumQuery($read_contato) > '0'):
                $returnDado = '[';
                foreach($read_contato as $read_contato_view):
                    $returnDado .= '{"label":"'.$read_contato_view['contato_nome_razao'].' | '.$read_contato_view['contato_nome_fantasia'].' | '.$read_contato_view['contato_cpf_cnpj'].'","value":"'.$read_contato_view['contato_id'].'"},';
                endforeach;
                $return = substr($returnDado, 0,-1);
                $return .= ']';
            else:
                $return = '[{"label":"Não encontrado","value":""}]';
            endif;
            $jSON = json_decode($return);
            break;
        case 'load_id_contato':
            $read_contato = $DB->ReadComposta("SELECT * FROM contato WHERE contato_id = '".$Post['ide']."'");
            if($DB->NumQuery($read_contato) > '0'):
                foreach($read_contato as $read_contato_view):
                    $jSON['label'] = $read_contato_view['contato_nome_razao'].' | '.$read_contato_view['contato_nome_fantasia'].' | '.$read_contato_view['contato_cpf_cnpj'];
                    $jSON['label_complete'] = $read_contato_view;
                    $jSON['value'] = $read_contato_view['contato_id'];
                    $jSON['type'] = 'ok';
                endforeach;
            else:
                $jSON['type'] = 'error';
            endif;
            break;
        case 'load_produto':
            $read_produto = $DB->ReadComposta("SELECT produto_descricao, produto_id, produto_valor_unitario FROM produto WHERE (produto_descricao LIKE '%".$Post['term']."%')  ORDER BY produto_descricao ASC");
            if($DB->NumQuery($read_produto) > '0'):
                $returnDado = '[';
                foreach($read_produto as $read_produto_view):
                    $returnDado .= '{"label":"'.$read_produto_view['produto_descricao'].'","value":"'.$read_produto_view['produto_id'].'", "valor_produto":"'.$read_produto_view['produto_valor_unitario'].'"},';
                endforeach;
                $return = substr($returnDado, 0,-1);
                $return .= ']';
            else:
                $return = '[{"label":"Não encontrado","value":""}]';
            endif;
            $jSON = json_decode($return);
            break;
        case 'load_id_produto':
            $read_produto = $DB->ReadComposta("SELECT * FROM produto WHERE produto_id = '".$Post['ide']."'");
            if($DB->NumQuery($read_produto) > '0'):
                foreach($read_produto as $read_produto_view):
                    $jSON['label'] = $read_produto_view['produto_descricao'];
                    $jSON['label_complete'] = $read_produto_view;
                    $jSON['value'] = $read_produto_view['produto_id'];
                    $jSON['type'] = 'ok';
                endforeach;
            else:
                $jSON['type'] = 'error';
            endif;
            break;
    endswitch;
endif;
echo json_encode($jSON);