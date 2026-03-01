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
                $order_by = "ORDER BY contato_id DESC";
            else:
                $sort       = addslashes($_POST['sort']);
                $sort_dir   = addslashes($_POST['sort_dir']);
                $order_by   = "ORDER BY ".$sort." ".$sort_dir."";
            endif;
            //PESQUISAR
            if(isset($_POST['search']) && $_POST['search'] == 'true'):
                if($Post['id'] != ''):
                    $sql_id = "AND contato_id = '".$Post['id']."'";
                else:
                    $sql_id = "";
                endif;
                if($Post['nome_razao'] != ''):
                    $sql_nome_razao = "AND contato_nome_razao LIKE '%".$Post['nome_razao']."%'";
                else:
                    $sql_nome_razao = "";
                endif;
                if($Post['nome_fantasia'] != ''):
                    $sql_nome_fantasia = "AND contato_nome_fantasia LIKE '%".$Post['nome_fantasia']."%'";
                else:
                    $sql_nome_fantasia = "";
                endif;
                if($Post['status'] != ''):
                    $sql_status = "AND contato_status = '".$Post['status']."'";
                else:
                    $sql_status = "";
                endif;
                $jSONsEARCH['type'] = 'ok';
                $jSONsEARCH['info'] = $Post;
                $_SESSION['search_contato'] = $jSONsEARCH;
                $_SESSION['sql_contato'] = " ".$sql_nome_razao." ".$sql_nome_fantasia." ".$sql_id." ".$sql_status." ";
            endif;
            //QUERY
            
            $read_contato_paginator = $DB->ReadComposta("SELECT contato_id FROM contato WHERE contato_id != '' {$_SESSION['sql_contato']}");
            $read_contato = $DB->Read('contato', "WHERE contato_id != '' {$_SESSION['sql_contato']} ".$order_by." LIMIT $inicio,$maximo");
            if($DB->NumQuery($read_contato) > '0'):
                $paginas = ceil($DB->NumQuery($read_contato_paginator) / $maximo);
                $jSON["last_page"] = $paginas;
                foreach($read_contato as $read_contato_view):
                    if($read_contato_view['contato_status'] == '0'):
                        $read_contato_view['contato_status'] = 'ATIVO';
                    else:
                        $read_contato_view['contato_status'] = 'INATIVO';
                    endif;
                    $jSON['data'][] = $read_contato_view;
                endforeach;
            endif;
            break;
        case 'search_load':
            unset($_SESSION['search_contato']['info']['search']);
            $jSON = $_SESSION['search_contato'];
            break;
        case 'create':
            if($Post['contato_nome_razao'] == '' || $Post['contato_cpf_cnpj'] == '' || $Post['contato_cep'] == '' || $Post['contato_endereco'] == '' || $Post['contato_numero'] == '' || $Post['contato_bairro'] == '' || $Post['contato_estado'] == '' || $Post['contato_cidade'] == '' || $Post['contato_cidade_ibge'] == ''):
                $jSON['msg'] = 'Existem campos em branco!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            else:
                if($DB->Create('contato', $Post)):
                    $jSON['msg'] = "O registro {$Post['contato_nome_razao']} foi gravado(a) com sucesso!";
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
            $read_contato = $DB->Read('contato', "WHERE contato_id = '".$Post['ide']."' LIMIT 1;");
            if($DB->NumQuery($read_contato) > '0'):
                foreach($read_contato as $read_contato_view):
                endforeach;
                $jSON['type'] = 'ok';
                $jSON['info'] = $read_contato_view;
            else:
                $jSON['msg'] = 'Não encontrei nenhum registro!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            endif;
            break;
        case 'update':
            if($Post['contato_nome_razao'] == '' || $Post['contato_cpf_cnpj'] == '' || $Post['contato_cep'] == '' || $Post['contato_endereco'] == '' || $Post['contato_numero'] == '' || $Post['contato_bairro'] == '' || $Post['contato_estado'] == '' || $Post['contato_cidade'] == '' || $Post['contato_cidade_ibge'] == ''):
                $jSON['msg'] = 'Existem campos em branco!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            else:
                $ide = $Post['ide'];
                unset($Post['ide']);
                if($DB->Update('contato', $Post, "WHERE contato_id = '".$ide."'")):
                    $jSON['msg'] = "O registro {$Post['contato_nome_razao']} foi gravado(a) com sucesso!";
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