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
    $Post1 = array_map("strip_tags", $getPost);
    $Post = array_map("trim", $Post1);
    $Action = $Post['action'];
    unset($Post['action']);
    
    switch ($Action):
        case 'select_id':
            $read_smtp = $DB->Read('smtp', "WHERE smtp_id = '1';");
            if($DB->NumQuery($read_smtp) > '0'):
                foreach($read_smtp as $read_smtp_view):
                endforeach;
                $jSON['type'] = 'ok';
                $jSON['info'] = $read_smtp_view;
            else:
                $jSON['msg'] = 'Não encontrei nenhum registro!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            endif;
            break;
        case 'update':
            if(in_array('', $Post)):
                $jSON['msg'] = 'Existem campos em branco!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            else:
                $ide = $Post['ide'];
                unset($Post['ide']);
                if($DB->Update('smtp', $Post, "WHERE smtp_id = '1'")):
                    $jSON['msg'] = "O registro foi gravado(a) com sucesso!";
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