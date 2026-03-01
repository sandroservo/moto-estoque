<?php
session_start();
ob_start();
require_once '../_class/AutoLoad.php';
$DB = new Database();

$jSON = array();
$getPost = filter_input_array(INPUT_POST, FILTER_DEFAULT);
if (empty($getPost['action'])):
    $jSON['msg'] = 'Uma ação não foi selecionada no formulário!';
    $jSON['type'] = 'error';
    $jSON['title'] = 'Erro';
else:
    $Post = array_map("strip_tags", $getPost);
    $Action = $Post['action'];
    unset($Post['action']);
    
    switch ($Action):
        case 'select_id':
            $read_empresa = $DB->Read('empresa', "WHERE empresa_id = '1' LIMIT 1;");
            if($DB->NumQuery($read_empresa) > '0'):
                foreach($read_empresa as $read_empresa_view):
                endforeach;
                $jSON['type'] = 'ok';
                $jSON['info'] = $read_empresa_view;
            else:
                $jSON['msg'] = 'Não encontrei nenhum registro!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            endif;
            break;
        case 'update':
            if($Post['empresa_nome_razao'] == ''):
                $jSON['msg'] = 'Existem campos em branco!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            else:
                if($DB->Update('empresa', $Post, "WHERE empresa_id = '1'")):
                    $jSON['msg'] = "O registro {$Post['empresa_nome_razao']} foi gravado(a) com sucesso!";
                    $jSON['type'] = 'ok';
                    $jSON['title'] = 'Parabéns';
                else:
                    $jSON['msg'] = 'Houve algum problema!';
                    $jSON['type'] = 'error';
                    $jSON['title'] = 'Erro';
                endif;
            endif;
            break;
    endswitch;
endif;
echo json_encode($jSON);