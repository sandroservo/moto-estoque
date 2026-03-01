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
                $order_by = "ORDER BY produto_id DESC";
            else:
                $sort       = addslashes($_POST['sort']);
                $sort_dir   = addslashes($_POST['sort_dir']);
                $order_by   = "ORDER BY ".$sort." ".$sort_dir."";
            endif;
            //PESQUISAR
            if(isset($_POST['search']) && $_POST['search'] == 'true'):
                if($Post['id'] != ''):
                    $sql_id = "AND produto_id = '".$Post['id']."'";
                else:
                    $sql_id = "";
                endif;
                if($Post['descricao'] != ''):
                    $sql_descricao = "AND produto_descricao LIKE '%".$Post['descricao']."%'";
                else:
                    $sql_descricao = "";
                endif;
                $jSONsEARCH['type'] = 'ok';
                $jSONsEARCH['info'] = $Post;
                $_SESSION['search_produto'] = $jSONsEARCH;
                $_SESSION['sql_produto'] = " ".$sql_descricao." ".$sql_id." ";
            endif;
            //QUERY
            $read_produto_paginator = $DB->ReadComposta("SELECT produto_id FROM produto WHERE produto_id != '' {$_SESSION['sql_produto']}");
            $read_produto = $DB->Read('produto', "WHERE produto_id != '' {$_SESSION['sql_produto']} ".$order_by." LIMIT $inicio,$maximo");
            if($DB->NumQuery($read_produto) > '0'):
                $paginas = ceil($DB->NumQuery($read_produto_paginator) / $maximo);
                $jSON["last_page"] = $paginas;
                foreach($read_produto as $read_produto_view):
                    $jSON['data'][] = $read_produto_view;
                endforeach;
            endif;
            break;
        case 'search_load':
            unset($_SESSION['search_produto']['info']['search']);
            $jSON = $_SESSION['search_produto'];
            break;
        case 'create':
            if($Post['produto_descricao'] == ''):
                $jSON['msg'] = 'Existem campos em branco!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            else:
                if($DB->Create('produto', $Post)):
                    $jSON['msg'] = "O registro {$Post['produto_descricao']} foi gravado(a) com sucesso!";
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
            $read_produto = $DB->Read('produto', "WHERE produto_id = '".$Post['ide']."';");
            if($DB->NumQuery($read_produto) > '0'):
                foreach($read_produto as $read_produto_view):
                endforeach;
                $jSON['type'] = 'ok';
                $jSON['info'] = $read_produto_view;
            else:
                $jSON['msg'] = 'Não encontrei nenhum registro!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            endif;
            break;
        case 'update':
            if($Post['produto_descricao'] == ''):
                $jSON['msg'] = 'Existem campos em branco!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            else:
                $ide = $Post['ide'];
                unset($Post['ide']);
                if($DB->Update('produto', $Post, "WHERE produto_id = '".$ide."'")):
                    $jSON['msg'] = "O registro {$Post['produto_descricao']} foi gravado(a) com sucesso!";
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