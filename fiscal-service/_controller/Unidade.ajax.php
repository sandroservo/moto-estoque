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
        case 'select':
            //PAGINATION
            $pag = (empty($_POST['pageNo']) ? '1' : $_POST['pageNo']);
            if(empty($_GET['size'])):
                $maximo = '100';
            else:
                $maximo = $_POST['size'];
            endif;
            $inicio = ($pag * $maximo) - $maximo;
            //ORDENATION
            if(empty($_POST['sort']) && empty($_POST['sort_dir'])):
                $order_by = "ORDER BY unidade_id DESC";
            else:
                $sort       = addslashes($_POST['sort']);
                $sort_dir   = addslashes($_POST['sort_dir']);
                $order_by   = "ORDER BY ".$sort." ".$sort_dir."";
            endif;
            //PESQUISAR
            if(isset($_POST['search']) && $_POST['search'] == 'true'):
                if($Post['id'] != ''):
                    $sql_id = "AND unidade_id = '".$Post['id']."'";
                else:
                    $sql_id = "";
                endif;
                if($Post['descricao'] != ''):
                    $sql_descricao = "AND unidade_descricao LIKE '%".$Post['descricao']."%'";
                else:
                    $sql_descricao = "";
                endif;
                if($Post['tributaria'] != ''):
                    $sql_tributaria = "AND unidade_tributaria = '".$Post['tributaria']."'";
                else:
                    $sql_tributaria = "";
                endif;
                $jSONsEARCH['type'] = 'ok';
                $jSONsEARCH['info'] = $Post;
                $_SESSION['search_unidade'] = $jSONsEARCH;
                $_SESSION['sql_unidade'] = " ".$sql_descricao." ".$sql_id." ".$sql_tributaria." ";
            endif;
            //QUERY
            $read_unidade_paginator = $DB->ReadComposta("SELECT unidade_id FROM unidade WHERE unidade_id != '' {$_SESSION['sql_unidade']}");
            $read_unidade = $DB->Read('unidade', "WHERE unidade_id != '' {$_SESSION['sql_unidade']} ".$order_by." LIMIT $inicio,$maximo");
            if($DB->NumQuery($read_unidade) > '0'):
                $paginas = ceil($DB->NumQuery($read_unidade_paginator) / $maximo);
                $jSON["last_page"] = $paginas;
                foreach($read_unidade as $read_unidade_view):
                    if($read_unidade_view['unidade_status'] == '0'){
                        $read_unidade_view['unidade_status'] = 'Ativo';
                    }else{
                        $read_unidade_view['unidade_status'] = 'Inativo';
                    }
                    $jSON['data'][] = $read_unidade_view;
                endforeach;
            endif;
            break;
        case 'search_load':
            unset($_SESSION['search_unidade']['info']['search']);
            $jSON = $_SESSION['search_unidade'];
            break;
        case 'create':
            if(in_array('', $Post)):
                $jSON['msg'] = 'Existem campos em branco!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            else:
                if($DB->Create('unidade', $Post)):
                    $jSON['msg'] = "O registro {$Post['unidade_descricao']} foi gravado(a) com sucesso!";
                    $jSON['type'] = 'ok';
                    $jSON['title'] = 'Parabéns';
                else:
                    $jSON['msg'] = 'Houve algum problema!';
                    $jSON['type'] = 'error';
                    $jSON['title'] = 'Erro';
                endif;
            endif;
            break;
        case 'select_id':
            $read_unidade = $DB->Read('unidade', "WHERE unidade_id = '".$Post['ide']."';");
            if($DB->NumQuery($read_unidade) > '0'):
                foreach($read_unidade as $read_unidade_view):
                endforeach;
                $jSON['type'] = 'ok';
                $jSON['info'] = $read_unidade_view;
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
                if($DB->Update('unidade', $Post, "WHERE unidade_id = '".$ide."'")):
                    $jSON['msg'] = "O registro {$Post['unidade_descricao']} foi gravado(a) com sucesso!";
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