<?php
session_start();
ob_start();
require_once '../_class/Ferramenta.php';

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
                $order_by = "ORDER BY caixa_id DESC";
            else:
                $sort       = addslashes($_POST['sort']);
                $sort_dir   = addslashes($_POST['sort_dir']);
                $order_by   = "ORDER BY ".$sort." ".$sort_dir."";
            endif;
            //PESQUISAR
            if(isset($_POST['search']) && $_POST['search'] == 'true'):
                if($Post['id'] != ''):
                    $sql_id = "AND caixa_id = '".$Post['id']."'";
                else:
                    $sql_id = "";
                endif;
                if($Post['descricao'] != ''):
                    $sql_descricao = "AND caixa_descricao LIKE '%".$Post['descricao']."%'";
                else:
                    $sql_descricao = "";
                endif;
                if($Post['status'] != ''):
                    $sql_status = "AND caixa_status = '".$Post['status']."'";
                else:
                    $sql_status = "";
                endif;
                $jSONsEARCH['type'] = 'ok';
                $jSONsEARCH['info'] = $Post;
                $_SESSION['search_caixa'] = $jSONsEARCH;
                $_SESSION['sql_caixa'] = " ".$sql_descricao." ".$sql_id." ".$sql_status." ";
            endif;
            //QUERY
            $read_caixa_paginator = ReadComposta("SELECT caixa_id FROM caixa WHERE caixa_id != '' {$_SESSION['sql_caixa']}");
            $read_caixa = Read('caixa', "WHERE caixa_id != '' {$_SESSION['sql_caixa']} ".$order_by." LIMIT $inicio,$maximo");
            if(NumQuery($read_caixa) > '0'):
                $paginas = ceil(NumQuery($read_caixa_paginator) / $maximo);
                $jSON["last_page"] = $paginas;
                foreach($read_caixa as $read_caixa_view):
                    if($read_caixa_view['caixa_status'] == '0'){
                        $read_caixa_view['caixa_status'] = 'Ativo';
                    }else{
                        $read_caixa_view['caixa_status'] = 'Inativo';
                    }
                    $jSON['data'][] = $read_caixa_view;
                endforeach;
            endif;
            break;
        case 'search_load':
            unset($_SESSION['search_caixa']['info']['search']);
            $jSON = $_SESSION['search_caixa'];
            break;
        case 'create':
            if(in_array('', $Post)):
                $jSON['msg'] = 'Existem campos em branco!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            else:
                if(Create('caixa', $Post)):
                    $jSON['msg'] = "O registro {$Post['caixa_descricao']} foi gravado(a) com sucesso!";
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
            $read_caixa = Read('caixa', "WHERE caixa_id = '".$Post['ide']."';");
            if(NumQuery($read_caixa) > '0'):
                foreach($read_caixa as $read_caixa_view):
                endforeach;
                $jSON['type'] = 'ok';
                $jSON['info'] = $read_caixa_view;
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
                if(Update('caixa', $Post, "WHERE caixa_id = '".$ide."'")):
                    $jSON['msg'] = "O registro {$Post['caixa_descricao']} foi gravado(a) com sucesso!";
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