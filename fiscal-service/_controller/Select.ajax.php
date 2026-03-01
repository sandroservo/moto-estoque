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
        case 'load_ipi':
            $read_ipi = $DB->Read('ipi', "WHERE id_ipi != '' ORDER BY desc_ipi ASC");
            if($DB->NumQuery($read_ipi) > '0'):
                foreach($read_ipi as $read_ipi_view):
                    $read_ipi_view['desc_ipi'] = utf8_encode($read_ipi_view['desc_ipi']);
                    $jSON["data"][] = $read_ipi_view;
                endforeach;
            endif;
            break;
        case 'load_pis':
            $read_pis = $DB->Read('pis', "WHERE id_pis != '' ORDER BY desc_pis ASC");
            if($DB->NumQuery($read_pis) > '0'):
                foreach($read_pis as $read_pis_view):
                    $read_pis_view['desc_pis'] = utf8_encode($read_pis_view['desc_pis']);
                    $jSON["data"][] = $read_pis_view;
                endforeach;
            endif;
            break;
        case 'load_cofins':
            $read_cofins = $DB->Read('cofins', "WHERE id_cofins != '' ORDER BY desc_cofins ASC");
            if($DB->NumQuery($read_cofins) > '0'):
                foreach($read_cofins as $read_cofins_view):
                    $read_cofins_view['desc_cofins'] = utf8_encode($read_cofins_view['desc_cofins']);
                    $jSON["data"][] = $read_cofins_view;
                endforeach;
            endif;
            break;
        case 'load_icms':
            $read_icms = $DB->Read('icms', "WHERE id_icms != '' ORDER BY desc_icms ASC");
            if($DB->NumQuery($read_icms) > '0'):
                foreach($read_icms as $read_icms_view):
                    $read_icms_view['desc_icms'] = utf8_encode($read_icms_view['desc_icms']);
                    $jSON["data"][] = $read_icms_view;
                endforeach;
            endif;
            break;
        case 'load_cbs_select':
            // CBS usa a mesma estrutura de PIS
            $read_pis = $DB->Read('pis', "WHERE id_pis != '' ORDER BY desc_pis ASC");
            if($DB->NumQuery($read_pis) > '0'):
                foreach($read_pis as $read_pis_view):
                    $read_pis_view['desc_pis'] = utf8_encode($read_pis_view['desc_pis']);
                    $jSON["data"][] = $read_pis_view;
                endforeach;
            endif;
            break;
        case 'load_ibs_select':
            // IBS usa a mesma estrutura de PIS
            $read_pis = $DB->Read('pis', "WHERE id_pis != '' ORDER BY desc_pis ASC");
            if($DB->NumQuery($read_pis) > '0'):
                foreach($read_pis as $read_pis_view):
                    $read_pis_view['desc_pis'] = utf8_encode($read_pis_view['desc_pis']);
                    $jSON["data"][] = $read_pis_view;
                endforeach;
            endif;
            break;
        case 'load_icms_origem':
            $read_icms_origem = $DB->Read('icms_origem', "WHERE id_icms_origem != '' ORDER BY codigo_icms_origem ASC");
            if($DB->NumQuery($read_icms_origem) > '0'):
                foreach($read_icms_origem as $read_icms_origem_view):
                    $read_icms_origem_view['desc_icms_origem'] = utf8_encode($read_icms_origem_view['desc_icms_origem']);
                    $jSON["data"][] = $read_icms_origem_view;
                endforeach;
            endif;
            break;
        case 'load_icms_mod_bc':
            $read_icms_mod_bc = $DB->Read('icms_modalidade_bc', "WHERE id_icms_modalidade_bc != '' ORDER BY codigo_icms_modalidade_bc ASC");
            if($DB->NumQuery($read_icms_mod_bc) > '0'):
                foreach($read_icms_mod_bc as $read_icms_mod_bc_view):
                    $read_icms_mod_bc_view['desc_icms_modalidade_bc'] = utf8_encode($read_icms_mod_bc_view['desc_icms_modalidade_bc']);
                    $jSON["data"][] = $read_icms_mod_bc_view;
                endforeach;
            endif;
            break;
        case 'load_icms_mod_bc_st':
            $read_icms_mod_bc_st = $DB->Read('icms_modalidade_st', "WHERE id_icms_modalidade_st != '' ORDER BY codigo_icms_modalidade_st ASC");
            if($DB->NumQuery($read_icms_mod_bc_st) > '0'):
                foreach($read_icms_mod_bc_st as $read_icms_mod_bc_st_view):
                    $read_icms_mod_bc_st_view['desc_icms_modalidade_st'] = utf8_encode($read_icms_mod_bc_st_view['desc_icms_modalidade_st']);
                    $jSON["data"][] = $read_icms_mod_bc_st_view;
                endforeach;
            endif;
            break;
        case 'load_icms_motivo_desoneracao':
            $read_icms_motivo_desoneracao = $DB->Read('icms_desoneracao', "WHERE id_icms_desoneracao != '' ORDER BY codigo_icms_desoneracao ASC");
            if($DB->NumQuery($read_icms_motivo_desoneracao) > '0'):
                foreach($read_icms_motivo_desoneracao as $read_icms_motivo_desoneracao_view):
                    $read_icms_motivo_desoneracao_view['desc_icms_desoneracao'] = utf8_encode($read_icms_motivo_desoneracao_view['desc_icms_desoneracao']);
                    $jSON["data"][] = $read_icms_motivo_desoneracao_view;
                endforeach;
            endif;
            break;
        case 'load_unidade_tributaria':
            $read_unidade_tributaria = $DB->Read('unidade', "WHERE unidade_id != '' ORDER BY unidade_descricao ASC");
            if($DB->NumQuery($read_unidade_tributaria) > '0'):
                foreach($read_unidade_tributaria as $read_unidade_tributaria_view):
                    $jSON["data"][] = $read_unidade_tributaria_view;
                endforeach;
            endif;
            break;
        case 'load_tributacao':
            $read_tributacao = $DB->Read('tributacao', "WHERE tributacao_id != '' ORDER BY tributacao_descricao ASC");
            if($DB->NumQuery($read_tributacao) > '0'):
                foreach($read_tributacao as $read_tributacao_view):
                    $jSON["data"][] = $read_tributacao_view;
                endforeach;
            endif;
            break;
        case 'load_cfop':
            $read_cfop = $DB->Read('cfop', "WHERE id_cfop != '' ORDER BY codigo_cfop ASC");
            if($DB->NumQuery($read_cfop) > '0'):
                foreach($read_cfop as $read_cfop_view):
                    $read_cfop_view['desc_cfop'] = utf8_encode($read_cfop_view['desc_cfop']);
                    $jSON["data"][] = $read_cfop_view;
                endforeach;
            endif;
            break;
        case 'load_estado':
            $read_estado = $DB->Read('estado', "WHERE id_estado != '' ORDER BY uf_estado ASC");
            if($DB->NumQuery($read_estado) > '0'):
                foreach($read_estado as $read_estado_view):
                    $read_estado_view['nome_estado'] = utf8_encode($read_estado_view['nome_estado']);
                    $jSON["data"][] = $read_estado_view;
                endforeach;
            endif;
            break;
        case 'load_estado_uf':
            $read_estado = $DB->Read('estado', "WHERE id_estado != '' ORDER BY uf_estado ASC");
            if($DB->NumQuery($read_estado) > '0'):
                foreach($read_estado as $read_estado_view):
                    $read_estado_view['nome_estado'] = utf8_encode($read_estado_view['nome_estado']);
                    $jSON["data"][] = $read_estado_view;
                endforeach;
            endif;
            break;
        case 'load_estado_id':
            $read_estado = $DB->Read('estado', "WHERE id_estado != '' ORDER BY uf_estado ASC");
            if($DB->NumQuery($read_estado) > '0'):
                foreach($read_estado as $read_estado_view):
                    $read_estado_view['nome_estado'] = utf8_encode($read_estado_view['nome_estado']);
                    $jSON["data"][] = $read_estado_view;
                endforeach;
            endif;
            break;
        case 'load_cidade_id':
            $read_cidade = $DB->Read('cidade', "WHERE id_cidade != '' AND id_estado = '".$Post['id_estado']."' ORDER BY nome_cidade ASC");
            if($DB->NumQuery($read_cidade) > '0'):
                foreach($read_cidade as $read_cidade_view):
                    $read_cidade_view['nome_cidade'] = utf8_encode($read_cidade_view['nome_cidade']);
                    $jSON["data"][] = $read_cidade_view;
                endforeach;
            endif;
            break;
        case 'load_cidade_ibge':
            $read_cidade = $DB->Read('cidade', "WHERE id_cidade != '' AND id_cidade = '".$Post['id_cidade']."' ORDER BY nome_cidade ASC");
            if($DB->NumQuery($read_cidade) > '0'):
                foreach($read_cidade as $read_cidade_view):
                    $read_cidade_view['nome_cidade'] = utf8_encode($read_cidade_view['nome_cidade']);
                    $jSON["data"][] = $read_cidade_view;
                endforeach;
            endif;
            break;
    endswitch;
endif;
echo json_encode($jSON);