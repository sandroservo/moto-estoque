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
                $order_by = "ORDER BY tributacao_id DESC";
            else:
                $sort       = addslashes($_POST['sort']);
                $sort_dir   = addslashes($_POST['sort_dir']);
                $order_by   = "ORDER BY ".$sort." ".$sort_dir."";
            endif;
            //PESQUISAR
            if(isset($_POST['search']) && $_POST['search'] == 'true'):
                if($Post['id'] != ''):
                    $sql_id = "AND tributacao_id = '".$Post['id']."'";
                else:
                    $sql_id = "";
                endif;
                if($Post['descricao'] != ''):
                    $sql_descricao = "AND tributacao_descricao LIKE '%".$Post['descricao']."%'";
                else:
                    $sql_descricao = "";
                endif;
                $jSONsEARCH['type'] = 'ok';
                $jSONsEARCH['info'] = $Post;
                $_SESSION['search_tributacao'] = $jSONsEARCH;
                $_SESSION['sql_tributacao'] = "".$sql_id." ".$sql_descricao." ";
            endif;
            //QUERY
            $read_tributacao_paginator = $DB->ReadComposta("SELECT tributacao_id FROM tributacao WHERE tributacao_id != '' {$_SESSION['sql_tributacao']}");
            $read_tributacao = $DB->Read('tributacao', "WHERE tributacao_id != '' {$_SESSION['sql_tributacao']} ".$order_by." LIMIT $inicio,$maximo");
            if($DB->NumQuery($read_tributacao) > '0'):
                $paginas = ceil($DB->NumQuery($read_tributacao_paginator) / $maximo);
                $jSON["last_page"] = $paginas;
                foreach($read_tributacao as $read_tributacao_view):
                    $jSON['data'][] = $read_tributacao_view;
                endforeach;
            endif;
            break;
        case 'search_load':
            unset($_SESSION['search_tributacao']['info']['search']);
            $jSON = $_SESSION['search_tributacao'];
            break;
        case 'create':
            if($Post['tributacao_descricao'] == ''):
                $jSON['msg'] = 'Existem campos em branco!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            else:
                $tributacao_form['tributacao_descricao'] = $Post['tributacao_descricao'];
                if($DB->Create('tributacao', $tributacao_form)):
                    $read_ultimo_tributacao = $DB->ReadComposta("SELECT tributacao_id FROM tributacao ORDER BY tributacao_id DESC LIMIT 1");
                    if($DB->NumQuery($read_ultimo_tributacao) > '0'):
                        foreach($read_ultimo_tributacao as $read_ultimo_tributacao_view):
                            $id_tributacao = $read_ultimo_tributacao_view['tributacao_id'];
                        endforeach;
                        
                        //IPI - VERIFICAÇÕES
                        $tributacao_ipi_form['tributacao_ipi_id_tributacao'] = $id_tributacao;
                        if($Post['OclEnq'] != ''):
                            $tributacao_ipi_form['OclEnq'] = $Post['OclEnq'];
                        endif;
                        if($Post['OCNPJProd'] != ''):
                            $tributacao_ipi_form['OCNPJProd'] = $Post['OCNPJProd'];
                        endif;
                        if($Post['OcSelo'] != ''):
                            $tributacao_ipi_form['OcSelo'] = $Post['OcSelo'];
                        endif;
                        if($Post['OqSelo'] != ''):
                            $tributacao_ipi_form['OqSelo'] = $Post['OqSelo'];
                        endif;
                        if($Post['OcEnq'] != ''):
                            $tributacao_ipi_form['OcEnq'] = $Post['OcEnq'];
                        endif;
                        if($Post['OTipoCalc'] != ''):
                            $tributacao_ipi_form['OTipoCalc'] = $Post['OTipoCalc'];
                        endif;
                        if($Post['OpIPI'] != ''):
                            $tributacao_ipi_form['OpIPI'] = $Post['OpIPI'];
                        endif;
                        if($Post['OvUnid'] != ''):
                            $tributacao_ipi_form['OvUnid'] = $Post['OvUnid'];
                        endif;
                        if($Post['OCST'] != ''):
                            $tributacao_ipi_form['OCST'] = $Post['OCST'];
                        endif;
                        if($Post['OCST'] != ''):
                            $DB->Create('tributacao_ipi', $tributacao_ipi_form);
                        endif;
                        //IPI FIM VERIFICAÇÕES
                    
                        //PIS VERIFICAÇÕES
                        $tributacao_pis_form['tributacao_pis_id_tributacao'] = $id_tributacao;
                        if($Post['QCST'] != ''):
                            $tributacao_pis_form['QCST'] = $Post['QCST'];
                        endif;
                        if($Post['QpPIS'] != ''):
                            $tributacao_pis_form['QpPIS'] = $Post['QpPIS'];
                        endif;
                        if($Post['RTipoCalc'] != ''):
                            $tributacao_pis_form['RTipoCalc'] = $Post['RTipoCalc'];
                        endif;
                        if($Post['RpPIS'] != ''):
                            $tributacao_pis_form['RpPIS'] = $Post['RpPIS'];
                        endif;
                        if($Post['RvAliqProd'] != ''):
                            $tributacao_pis_form['RvAliqProd'] = $Post['RvAliqProd'];
                        endif;
                        if($Post['QvAliqProd'] != ''):
                            $tributacao_pis_form['QvAliqProd'] = $Post['QvAliqProd'];
                        endif;
                        if($Post['QTipoCalc'] != ''):
                            $tributacao_pis_form['QTipoCalc'] = $Post['QTipoCalc'];
                        endif;
                        if($Post['QCST'] != ''):
                            $DB->Create('tributacao_pis', $tributacao_pis_form);
                        endif;
                        
                        //PIS FIM VERIFICAÇÕES
                        
                        //COFINS VERIFICAÇÕES
                        $tributacao_cofins_form['tributacao_cofins_id_tributacao'] = $id_tributacao;
                        if($Post['SCST'] != ''):
                            $tributacao_cofins_form['SCST'] = $Post['SCST'];
                        endif;
                        if($Post['SpCOFINS'] != ''):
                            $tributacao_cofins_form['SpCOFINS'] = $Post['SpCOFINS'];
                        endif;
                        if($Post['TTipoCalc'] != ''):
                            $tributacao_cofins_form['TTipoCalc'] = $Post['TTipoCalc'];
                        endif;
                        if($Post['TpCOFINS'] != ''):
                            $tributacao_cofins_form['TpCOFINS'] = $Post['TpCOFINS'];
                        endif;
                        if($Post['TvAliqProd'] != ''):
                            $tributacao_cofins_form['TvAliqProd'] = $Post['TvAliqProd'];
                        endif;
                        if($Post['SvAliqProd'] != ''):
                            $tributacao_cofins_form['SvAliqProd'] = $Post['SvAliqProd'];
                        endif;
                        if($Post['STipoCalc'] != ''):
                            $tributacao_cofins_form['STipoCalc'] = $Post['STipoCalc'];
                        endif;
                        if($Post['SCST'] != ''):
                            $DB->Create('tributacao_cofins', $tributacao_cofins_form);
                        endif;
                        
                        //COFINS FIM VERIFICAÇÕES
                        
                        //ICMS VERIFICAÇÕES
                        
                        $tributacao_icms_form['tributacao_icms_id_tributacao'] = $id_tributacao;
                        
                        if($Post['NCST'] != ''):
                            $tributacao_icms_form['NCST'] = $Post['NCST'];
                        endif;
                        if($Post['Norig'] != ''):
                            $tributacao_icms_form['Norig'] = $Post['Norig'];
                        endif;
                        if($Post['NmodBC'] != ''):
                            $tributacao_icms_form['NmodBC'] = $Post['NmodBC'];
                        endif;
                        if($Post['NpICMS'] != ''):
                            $tributacao_icms_form['NpICMS'] = $Post['NpICMS'];
                        endif;
                        if($Post['NmodBCST'] != ''):
                            $tributacao_icms_form['NmodBCST'] = $Post['NmodBCST'];
                        endif;
                        if($Post['NpMVAST'] != ''):
                            $tributacao_icms_form['NpMVAST'] = $Post['NpMVAST'];
                        endif;
                        if($Post['NpRedBCST'] != ''):
                            $tributacao_icms_form['NpRedBCST'] = $Post['NpRedBCST'];
                        endif;
                        if($Post['meuPautaST'] != ''):
                            $tributacao_icms_form['meuPautaST'] = $Post['meuPautaST'];
                        endif;
                        if($Post['NpICMSST'] != ''):
                            $tributacao_icms_form['NpICMSST'] = $Post['NpICMSST'];
                        endif;
                        if($Post['NpRedBC'] != ''):
                            $tributacao_icms_form['NpRedBC'] = $Post['NpRedBC'];
                        endif;
                        if($Post['NmotDesICMS'] != ''):
                            $tributacao_icms_form['NmotDesICMS'] = $Post['NmotDesICMS'];
                        endif;
                        if($Post['NpBCOp'] != ''):
                            $tributacao_icms_form['NpBCOp'] = $Post['NpBCOp'];
                        endif;
                        if($Post['NUFST'] != ''):
                            $tributacao_icms_form['NUFST'] = $Post['NUFST'];
                        endif;
                        if($Post['NpCredSN'] != ''):
                            $tributacao_icms_form['NpCredSN'] = $Post['NpCredSN'];
                        endif;
                        if($Post['NpFCPST'] != ''):
                            $tributacao_icms_form['NpFCPST'] = $Post['NpFCPST'];
                        endif;
                        if($Post['NpFCP'] != ''):
                            $tributacao_icms_form['NpFCP'] = $Post['NpFCP'];
                        endif;
                        if($Post['NCST'] != ''):
                            $DB->Create('tributacao_icms', $tributacao_icms_form);
                        endif;
                        //ICMS FIM VERIFICAÇÕES
                        
                        //CBS VERIFICAÇÕES
                        $tributacao_cbs_form['tributacao_cbs_id_tributacao'] = $id_tributacao;
                        if($Post['CCST'] != ''):
                            $tributacao_cbs_form['CCST'] = $Post['CCST'];
                        endif;
                        if($Post['CTipoCalc'] != ''):
                            $tributacao_cbs_form['CTipoCalc'] = $Post['CTipoCalc'];
                        endif;
                        if($Post['CpCBS'] != ''):
                            $tributacao_cbs_form['CpCBS'] = $Post['CpCBS'];
                        endif;
                        if($Post['CCST'] != ''):
                            $DB->Create('tributacao_cbs', $tributacao_cbs_form);
                        endif;
                        //CBS FIM VERIFICAÇÕES
                        
                        //IBS VERIFICAÇÕES
                        $tributacao_ibs_form['tributacao_ibs_id_tributacao'] = $id_tributacao;
                        if($Post['ICST'] != ''):
                            $tributacao_ibs_form['ICST'] = $Post['ICST'];
                        endif;
                        if($Post['ITipoCalc'] != ''):
                            $tributacao_ibs_form['ITipoCalc'] = $Post['ITipoCalc'];
                        endif;
                        if($Post['IpIBS'] != ''):
                            $tributacao_ibs_form['IpIBS'] = $Post['IpIBS'];
                        endif;
                        if($Post['ICST'] != ''):
                            $DB->Create('tributacao_ibs', $tributacao_ibs_form);
                        endif;
                        //IBS FIM VERIFICAÇÕES
                    endif;
                    
                    $jSON['msg'] = "O registro {$Post['tributacao_descricao']} foi gravado(a) com sucesso!";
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
            $read_tributacao = $DB->Read('tributacao', "WHERE tributacao_id = '".$Post['ide']."' LIMIT 1;");
            if($DB->NumQuery($read_tributacao) > '0'):
                foreach($read_tributacao as $read_tributacao_view):
                endforeach;
                $jSON['type'] = 'ok';
                $jSON['info'] = $read_tributacao_view;
            else:
                $jSON['msg'] = 'Não encontrei nenhum registro!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            endif;
            break;
        case 'select_id_ipi':
            $read_tributacao_ipi = $DB->Read('tributacao_ipi', "WHERE tributacao_ipi_id_tributacao = '".$Post['ide']."' LIMIT 1;");
            if($DB->NumQuery($read_tributacao_ipi) > '0'):
                foreach($read_tributacao_ipi as $read_tributacao_ipi_view):
                endforeach;
                $jSON['type'] = 'ok';
                $jSON['info'] = $read_tributacao_ipi_view;
            else:
                $jSON['msg'] = 'Não encontrei nenhum registro!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            endif;
            break;
        case 'select_id_pis':
            $read_tributacao_pis = $DB->Read('tributacao_pis', "WHERE tributacao_pis_id_tributacao = '".$Post['ide']."' LIMIT 1;");
            if($DB->NumQuery($read_tributacao_pis) > '0'):
                foreach($read_tributacao_pis as $read_tributacao_pis_view):
                endforeach;
                $jSON['type'] = 'ok';
                $jSON['info'] = $read_tributacao_pis_view;
            else:
                $jSON['msg'] = 'Não encontrei nenhum registro!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            endif;
            break;
        case 'select_id_cofins':
            $read_tributacao_cofins = $DB->Read('tributacao_cofins', "WHERE tributacao_cofins_id_tributacao = '".$Post['ide']."' LIMIT 1;");
            if($DB->NumQuery($read_tributacao_cofins) > '0'):
                foreach($read_tributacao_cofins as $read_tributacao_cofins_view):
                endforeach;
                $jSON['type'] = 'ok';
                $jSON['info'] = $read_tributacao_cofins_view;
            else:
                $jSON['msg'] = 'Não encontrei nenhum registro!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            endif;
            break;
        case 'select_id_icms':
            $read_tributacao_icms = $DB->Read('tributacao_icms', "WHERE tributacao_icms_id_tributacao = '".$Post['ide']."' LIMIT 1;");
            if($DB->NumQuery($read_tributacao_icms) > '0'):
                foreach($read_tributacao_icms as $read_tributacao_icms_view):
                endforeach;
                $jSON['type'] = 'ok';
                $jSON['info'] = $read_tributacao_icms_view;
            else:
                $jSON['msg'] = 'Não encontrei nenhum registro!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            endif;
            break;
        case 'select_id_cbs':
            $read_tributacao_cbs = $DB->Read('tributacao_cbs', "WHERE tributacao_cbs_id_tributacao = '".$Post['ide']."' LIMIT 1;");
            if($DB->NumQuery($read_tributacao_cbs) > '0'):
                foreach($read_tributacao_cbs as $read_tributacao_cbs_view):
                endforeach;
                $jSON['type'] = 'ok';
                $jSON['info'] = $read_tributacao_cbs_view;
            else:
                $jSON['msg'] = 'Não encontrei nenhum registro!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            endif;
            break;
        case 'select_id_ibs':
            $read_tributacao_ibs = $DB->Read('tributacao_ibs', "WHERE tributacao_ibs_id_tributacao = '".$Post['ide']."' LIMIT 1;");
            if($DB->NumQuery($read_tributacao_ibs) > '0'):
                foreach($read_tributacao_ibs as $read_tributacao_ibs_view):
                endforeach;
                $jSON['type'] = 'ok';
                $jSON['info'] = $read_tributacao_ibs_view;
            else:
                $jSON['msg'] = 'Não encontrei nenhum registro!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            endif;
            break;
        case 'update':
            if($Post['tributacao_descricao'] == ''):
                $jSON['msg'] = 'Existem campos em branco!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            else:
                $ide = $Post['ide'];
                unset($Post['ide']);
                $tributacao_form['tributacao_descricao'] = $Post['tributacao_descricao'];
                if($DB->Update('tributacao', $tributacao_form, "WHERE tributacao_id = '".$ide."'")):
                    
                    $id_tributacao = $ide;
                
                    $DB->Delete('tributacao_ipi', "WHERE tributacao_ipi_id_tributacao = '".$ide."'");
                    $DB->Delete('tributacao_pis', "WHERE tributacao_pis_id_tributacao = '".$ide."'");
                    $DB->Delete('tributacao_cofins', "WHERE tributacao_cofins_id_tributacao = '".$ide."'");
                    $DB->Delete('tributacao_icms', "WHERE tributacao_icms_id_tributacao = '".$ide."'");
                    $DB->Delete('tributacao_cbs', "WHERE tributacao_cbs_id_tributacao = '".$ide."'");
                    $DB->Delete('tributacao_ibs', "WHERE tributacao_ibs_id_tributacao = '".$ide."'");
                    
                    //IPI - VERIFICAÇÕES
                    $tributacao_ipi_form['tributacao_ipi_id_tributacao'] = $id_tributacao;
                    if($Post['OclEnq'] != ''):
                        $tributacao_ipi_form['OclEnq'] = $Post['OclEnq'];
                    endif;
                    if($Post['OCNPJProd'] != ''):
                        $tributacao_ipi_form['OCNPJProd'] = $Post['OCNPJProd'];
                    endif;
                    if($Post['OcSelo'] != ''):
                        $tributacao_ipi_form['OcSelo'] = $Post['OcSelo'];
                    endif;
                    if($Post['OqSelo'] != ''):
                        $tributacao_ipi_form['OqSelo'] = $Post['OqSelo'];
                    endif;
                    if($Post['OcEnq'] != ''):
                        $tributacao_ipi_form['OcEnq'] = $Post['OcEnq'];
                    endif;
                    if($Post['OTipoCalc'] != ''):
                        $tributacao_ipi_form['OTipoCalc'] = $Post['OTipoCalc'];
                    endif;
                    if($Post['OpIPI'] != ''):
                        $tributacao_ipi_form['OpIPI'] = $Post['OpIPI'];
                    endif;
                    if($Post['OvUnid'] != ''):
                        $tributacao_ipi_form['OvUnid'] = $Post['OvUnid'];
                    endif;
                    if($Post['OCST'] != ''):
                        $tributacao_ipi_form['OCST'] = $Post['OCST'];
                    endif;
                    if($Post['OCST'] != ''):
                        $DB->Create('tributacao_ipi', $tributacao_ipi_form);
                    endif;
                    //IPI FIM VERIFICAÇÕES

                    //PIS VERIFICAÇÕES
                    $tributacao_pis_form['tributacao_pis_id_tributacao'] = $id_tributacao;
                    if($Post['QCST'] != ''):
                        $tributacao_pis_form['QCST'] = $Post['QCST'];
                    endif;
                    if($Post['QpPIS'] != ''):
                        $tributacao_pis_form['QpPIS'] = $Post['QpPIS'];
                    endif;
                    if($Post['RTipoCalc'] != ''):
                        $tributacao_pis_form['RTipoCalc'] = $Post['RTipoCalc'];
                    endif;
                    if($Post['RpPIS'] != ''):
                        $tributacao_pis_form['RpPIS'] = $Post['RpPIS'];
                    endif;
                    if($Post['RvAliqProd'] != ''):
                        $tributacao_pis_form['RvAliqProd'] = $Post['RvAliqProd'];
                    endif;
                    if($Post['QvAliqProd'] != ''):
                        $tributacao_pis_form['QvAliqProd'] = $Post['QvAliqProd'];
                    endif;
                    if($Post['QTipoCalc'] != ''):
                        $tributacao_pis_form['QTipoCalc'] = $Post['QTipoCalc'];
                    endif;
                    if($Post['QCST'] != ''):
                        $DB->Create('tributacao_pis', $tributacao_pis_form);
                    endif;

                    //PIS FIM VERIFICAÇÕES

                    //COFINS VERIFICAÇÕES
                    $tributacao_cofins_form['tributacao_cofins_id_tributacao'] = $id_tributacao;
                    if($Post['SCST'] != ''):
                        $tributacao_cofins_form['SCST'] = $Post['SCST'];
                    endif;
                    if($Post['SpCOFINS'] != ''):
                        $tributacao_cofins_form['SpCOFINS'] = $Post['SpCOFINS'];
                    endif;
                    if($Post['TTipoCalc'] != ''):
                        $tributacao_cofins_form['TTipoCalc'] = $Post['TTipoCalc'];
                    endif;
                    if($Post['TpCOFINS'] != ''):
                        $tributacao_cofins_form['TpCOFINS'] = $Post['TpCOFINS'];
                    endif;
                    if($Post['TvAliqProd'] != ''):
                        $tributacao_cofins_form['TvAliqProd'] = $Post['TvAliqProd'];
                    endif;
                    if($Post['SvAliqProd'] != ''):
                        $tributacao_cofins_form['SvAliqProd'] = $Post['SvAliqProd'];
                    endif;
                    if($Post['STipoCalc'] != ''):
                        $tributacao_cofins_form['STipoCalc'] = $Post['STipoCalc'];
                    endif;
                    if($Post['SCST'] != ''):
                        $DB->Create('tributacao_cofins', $tributacao_cofins_form);
                    endif;

                    //COFINS FIM VERIFICAÇÕES

                    //ICMS VERIFICAÇÕES

                    $tributacao_icms_form['tributacao_icms_id_tributacao'] = $id_tributacao;

                    if($Post['NCST'] != ''):
                        $tributacao_icms_form['NCST'] = $Post['NCST'];
                    endif;
                    if($Post['Norig'] != ''):
                        $tributacao_icms_form['Norig'] = $Post['Norig'];
                    endif;
                    if($Post['NmodBC'] != ''):
                        $tributacao_icms_form['NmodBC'] = $Post['NmodBC'];
                    endif;
                    if($Post['NpICMS'] != ''):
                        $tributacao_icms_form['NpICMS'] = $Post['NpICMS'];
                    endif;
                    if($Post['NmodBCST'] != ''):
                        $tributacao_icms_form['NmodBCST'] = $Post['NmodBCST'];
                    endif;
                    if($Post['NpMVAST'] != ''):
                        $tributacao_icms_form['NpMVAST'] = $Post['NpMVAST'];
                    endif;
                    if($Post['NpRedBCST'] != ''):
                        $tributacao_icms_form['NpRedBCST'] = $Post['NpRedBCST'];
                    endif;
                    if($Post['meuPautaST'] != ''):
                        $tributacao_icms_form['meuPautaST'] = $Post['meuPautaST'];
                    endif;
                    if($Post['NpICMSST'] != ''):
                        $tributacao_icms_form['NpICMSST'] = $Post['NpICMSST'];
                    endif;
                    if($Post['NpRedBC'] != ''):
                        $tributacao_icms_form['NpRedBC'] = $Post['NpRedBC'];
                    endif;
                    if($Post['NmotDesICMS'] != ''):
                        $tributacao_icms_form['NmotDesICMS'] = $Post['NmotDesICMS'];
                    endif;
                    if($Post['NpBCOp'] != ''):
                        $tributacao_icms_form['NpBCOp'] = $Post['NpBCOp'];
                    endif;
                    if($Post['NUFST'] != ''):
                        $tributacao_icms_form['NUFST'] = $Post['NUFST'];
                    endif;
                     if($Post['NpCredSN'] != ''):
                        $tributacao_icms_form['NpCredSN'] = $Post['NpCredSN'];
                    endif;
                    if($Post['NpFCPST'] != ''):
                        $tributacao_icms_form['NpFCPST'] = $Post['NpFCPST'];
                    endif;
                    if($Post['NpFCP'] != ''):
                        $tributacao_icms_form['NpFCP'] = $Post['NpFCP'];
                    endif;
                    if($Post['NCST'] != ''):
                        $DB->Create('tributacao_icms', $tributacao_icms_form);
                    endif;
                    //ICMS FIM VERIFICAÇÕES
                    
                    //CBS VERIFICAÇÕES
                    $tributacao_cbs_form['tributacao_cbs_id_tributacao'] = $id_tributacao;
                    if($Post['CCST'] != ''):
                        $tributacao_cbs_form['CCST'] = $Post['CCST'];
                    endif;
                    if($Post['CTipoCalc'] != ''):
                        $tributacao_cbs_form['CTipoCalc'] = $Post['CTipoCalc'];
                    endif;
                    if($Post['CpCBS'] != ''):
                        $tributacao_cbs_form['CpCBS'] = $Post['CpCBS'];
                    endif;
                    if($Post['CCST'] != ''):
                        $DB->Create('tributacao_cbs', $tributacao_cbs_form);
                    endif;
                    //CBS FIM VERIFICAÇÕES
                    
                    //IBS VERIFICAÇÕES
                    $tributacao_ibs_form['tributacao_ibs_id_tributacao'] = $id_tributacao;
                    if($Post['ICST'] != ''):
                        $tributacao_ibs_form['ICST'] = $Post['ICST'];
                    endif;
                    if($Post['ITipoCalc'] != ''):
                        $tributacao_ibs_form['ITipoCalc'] = $Post['ITipoCalc'];
                    endif;
                    if($Post['IpIBS'] != ''):
                        $tributacao_ibs_form['IpIBS'] = $Post['IpIBS'];
                    endif;
                    if($Post['ICST'] != ''):
                        $DB->Create('tributacao_ibs', $tributacao_ibs_form);
                    endif;
                    //IBS FIM VERIFICAÇÕES
                    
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