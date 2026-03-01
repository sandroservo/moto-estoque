<?php
session_start();
ob_start();
require_once '../_class/AutoLoad.php';
$DB = new Database();
$Ferraments = new Ferraments();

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
                $order_by = "ORDER BY nfe_id DESC";
            else:
                $sort       = addslashes($_POST['sort']);
                $sort_dir   = addslashes($_POST['sort_dir']);
                $order_by   = "ORDER BY ".$sort." ".$sort_dir."";
            endif;
            //PESQUISAR
            if(isset($_POST['search']) && $_POST['search'] == 'true'):
                if($Post['id'] != ''):
                    $sql_id = "AND BnNF = '".$Post['id']."'";
                else:
                    $sql_id = "";
                endif;
                if($Post['status'] != ''):
                    $sql_status = "AND nfe_status = '".$Post['status']."'";
                else:
                    $sql_status = "";
                endif;
                if($Post['cfop'] != ''):
                    $sql_cfop = "AND BnatOp = '".$Post['cfop']."'";
                else:
                    $sql_cfop = "";
                endif;
                if($Post['data_inicial'] != '' && $Post['data_final'] != ''):
                    $sql_periodo = "AND meuDataEmi BETWEEN '".$Post['data_inicial']."' AND '".$Post['data_final']."'";
                else:
                    $sql_periodo = "";
                endif;
                $jSONsEARCH['type'] = 'ok';
                $jSONsEARCH['info'] = $Post;
                $_SESSION['search_nfe'] = $jSONsEARCH;
                $_SESSION['sql_nfe'] = " ".$sql_id." ".$sql_status." ".$sql_cfop." ".$sql_periodo." ";
            endif;
            //QUERY
            $read_nfe_paginator = $DB->ReadComposta("SELECT nfe_id, WvNF FROM nfe WHERE nfe_id != '' {$_SESSION['sql_nfe']}");
            if($DB->NumQuery($read_nfe_paginator) > '0'):
                foreach($read_nfe_paginator as $read_nfe_paginator_view):
                    $quantidade_nfe += '1';
                    $valor_total_nfe += $read_nfe_paginator_view['WvNF'];
                endforeach;
            endif;
            $read_nfe = $DB->Read('nfe', "WHERE nfe_id != '' {$_SESSION['sql_nfe']} ".$order_by." LIMIT $inicio,$maximo");
            if($DB->NumQuery($read_nfe) > '0'):
                $paginas = ceil($DB->NumQuery($read_nfe_paginator) / $maximo);
                $jSON["last_page"] = $paginas;
                $jSON["nfe_qtd"] = $quantidade_nfe;
                $jSON["nfe_valor"] = $valor_total_nfe;
                foreach($read_nfe as $read_nfe_view):
                    if($read_nfe_view['nfe_status'] == '0'):
                        $read_nfe_view['nfe_status'] = 'Em digitação';
                    elseif($read_nfe_view['nfe_status'] == '1'):
                        $read_nfe_view['nfe_status'] = 'Assinada';
                    elseif($read_nfe_view['nfe_status'] == '2'):
                        $read_nfe_view['nfe_status'] = 'Validada';
                    elseif($read_nfe_view['nfe_status'] == '3'):
                        $read_nfe_view['nfe_status'] = 'Autorizada';
                    elseif($read_nfe_view['nfe_status'] == '4'):
                        $read_nfe_view['nfe_status'] = 'Cancelada';
                    elseif($read_nfe_view['nfe_status'] == '5'):
                        $read_nfe_view['nfe_status'] = 'Autorizada(CCe)';
                    endif;
                    
                    $jSON['data'][] = $read_nfe_view;
                endforeach;
            endif;
            break;
        case 'search_load':
            unset($_SESSION['search_nfe']['info']['search']);
            $jSON = $_SESSION['search_nfe'];
            break;
        case 'create':
            if($Post['BnNF'] == ''):
                $Post['BnNF'] = $Ferraments->NextNFe($Ferraments->GetConfigNFe('config_nfe_ambiente'), $Ferraments->GetConfigNFe('config_nfe_serie'));
            endif;
            $Post['serie'] = $Ferraments->GetConfigNFe('config_nfe_serie');
            $Post['nfe_status'] = '0';
            $Post['nfe_ambiente'] = $Ferraments->GetConfigNFe('config_nfe_ambiente');
            if($DB->Create('nfe', $Post)):
                $read_ultima_nfe = $DB->ReadComposta("SELECT nfe_id FROM nfe ORDER BY nfe_id DESC LIMIT 1");
                if($DB->NumQuery($read_ultima_nfe) > '0'):
                    foreach($read_ultima_nfe as $read_ultima_nfe_view):
                        $itens_nfe_session_update['itens_nfe_session_type'] = $read_ultima_nfe_view['nfe_id'];
                        $DB->Update('itens_nfe_temp', $itens_nfe_session_update, "WHERE itens_nfe_session_type = '".$_SESSION['session_itens_nfe']."'");
                        $DB->Update('duplicata_nfe', $itens_nfe_session_update, "WHERE duplicata_nfe_id_nfe = '".$_SESSION['session_itens_nfe']."'");
                        $jSON['msg'] = "O registro foi gravado(a) com sucesso!";
                        $jSON['type'] = 'ok';
                        $jSON['title'] = 'Parabéns';
                    endforeach;
                endif;
            else:
                $jSON['msg'] = 'Houve algum problema!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            endif;
            
            break;
        case 'select_id':
            $read_nfe = $DB->Read('nfe', "WHERE nfe_id = '".$Post['ide']."' AND nfe_status IN(0,1,2);");
            if($DB->NumQuery($read_nfe) > '0'):
                foreach($read_nfe as $read_nfe_view):
                endforeach;
                $jSON['type'] = 'ok';
                $jSON['info'] = $read_nfe_view;
            else:
                $jSON['msg'] = 'Não encontrei nenhum registro!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            endif;
            break;
        case 'update':
            $ide = $Post['ide'];
            unset($Post['ide']);
            if($DB->Update('nfe', $Post, "WHERE nfe_id = '".$ide."'")):
                $jSON['msg'] = "O registro foi gravado(a) com sucesso!";
                $jSON['type'] = 'ok';
                $jSON['title'] = 'Parabéns';
            else:
                $jSON['msg'] = 'Houve algum problema!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            endif;
            break;
        case 'insert_produto':
            //$read_produto = $DB->Read('produto', "WHERE produto_id = '".$Post['id_produto']."' LIMIT 1");   
            $read_produto = $DB->ReadComposta("SELECT * FROM produto INNER JOIN unidade ON produto.produto_id_unidade_tributaria = unidade.unidade_id WHERE produto.produto_id = '".$Post['id_produto']."' LIMIT 1");
            if($DB->NumQuery($read_produto) > '0'):
                foreach($read_produto as $read_produto_view):
                    //CREATE ITENS NFE TEMPS
                    
                    $itens_nfe_temps_form = $Ferraments->ICMS($read_produto_view['produto_id_tributacao'], $Post['valor_total'], $Ferraments->IPICalc($read_produto_view['produto_id_tributacao'], $Post['valor_total'], $Post['quantidade']));
                
                    $itens_nfe_temps_form['itens_nfe_session_type'] = $_SESSION['session_itens_nfe'];
                    $itens_nfe_temps_form['IxProd'] = $Post['descricao'];
                    $itens_nfe_temps_form['IcProd'] = $read_produto_view['produto_id'];
                    $itens_nfe_temps_form['ICFOP'] = $Post['cfop'];
                    $itens_nfe_temps_form['IuCom'] = $read_produto_view['unidade_tributaria'];
                    $itens_nfe_temps_form['IqCom'] = $Post['quantidade'];
                    $itens_nfe_temps_form['IvUnCom'] = $Post['valor_unitario'];
                    $itens_nfe_temps_form['IvProd'] = $Post['valor_total'];
                    $itens_nfe_temps_form['VinfAdProd'] = '';
                    $itens_nfe_temps_form['IcEAN'] = $read_produto_view['produto_ean'];
                    $itens_nfe_temps_form['IxPed'] = '';
                    $itens_nfe_temps_form['InItemPed'] = '';
                    $itens_nfe_temps_form['IvFrete'] = $Post['frete'];
                    $itens_nfe_temps_form['IvSeg'] = $Post['seguro'];
                    $itens_nfe_temps_form['IvDesc'] = $Post['desconto'];
                    $itens_nfe_temps_form['IvOutro'] = $Post['despesa'];
                    
                    //NCM
                    $itens_nfe_temps_form['INCM']       = $read_produto_view['produto_ncm'];
                    $itens_nfe_temps_form['IEXTIPI_']   = $read_produto_view['produto_excecao_table_ipi'];
                    $itens_nfe_temps_form['ICEST']      = $read_produto_view['produto_cest'];
                    $itens_nfe_temps_form['MvTotTrib']  = ($Post['valor_total'] * ($Ferraments->IBPTNCM($read_produto_view['produto_ncm'], $Ferraments->GetEmpresa('empresa_estado'), $NI) / 100));
                    
                    //IPI
                    $itens_nfe_temps_form['OclEnq'] = $Ferraments->IPIBuscar($read_produto_view['produto_id_tributacao'], 'OclEnq');
                    $itens_nfe_temps_form['OCNPJProd'] = $Ferraments->IPIBuscar($read_produto_view['produto_id_tributacao'], 'OCNPJProd');
                    $itens_nfe_temps_form['OcSelo'] = $Ferraments->IPIBuscar($read_produto_view['produto_id_tributacao'], 'OcSelo');
                    $itens_nfe_temps_form['OqSelo'] = $Ferraments->IPIBuscar($read_produto_view['produto_id_tributacao'], 'OqSelo');
                    $itens_nfe_temps_form['OcEnq'] = $Ferraments->IPIBuscar($read_produto_view['produto_id_tributacao'], 'OcEnq');
                    $itens_nfe_temps_form['OTipoCalc'] = $Ferraments->IPIBuscar($read_produto_view['produto_id_tributacao'], 'OTipoCalc');
                    $itens_nfe_temps_form['OpIPI'] = $Ferraments->IPIBuscar($read_produto_view['produto_id_tributacao'], 'OpIPI');
                    $itens_nfe_temps_form['OvUnid'] = $Ferraments->IPIBuscar($read_produto_view['produto_id_tributacao'], 'OvUnid');
                    $itens_nfe_temps_form['OCST'] = $Ferraments->IPIBuscar($read_produto_view['produto_id_tributacao'], 'OCST');
                    $itens_nfe_temps_form['OvBC'] = $Post['valor_total'];
                    $itens_nfe_temps_form['OvIPI'] = $Ferraments->IPICalc($read_produto_view['produto_id_tributacao'], $itens_nfe_temps_form['OvBC'], $Post['quantidade']);
                    
                    //PIS
                    
                    $itens_nfe_temps_form['QCST'] = $Ferraments->PISBuscar($read_produto_view['produto_id_tributacao'], 'QCST');
                    $itens_nfe_temps_form['QpPIS'] = $Ferraments->PISBuscar($read_produto_view['produto_id_tributacao'], 'QpPIS');
                    $itens_nfe_temps_form['RTipoCalc'] = $Ferraments->PISBuscar($read_produto_view['produto_id_tributacao'], 'RTipoCalc');
                    $itens_nfe_temps_form['RpPIS'] = $Ferraments->PISBuscar($read_produto_view['produto_id_tributacao'], 'RpPIS');
                    $itens_nfe_temps_form['RvAliqProd'] = $Ferraments->PISBuscar($read_produto_view['produto_id_tributacao'], 'RvAliqProd');
                    $itens_nfe_temps_form['QvAliqProd'] = $Ferraments->PISBuscar($read_produto_view['produto_id_tributacao'], 'QvAliqProd');
                    $itens_nfe_temps_form['QTipoCalc'] = $Ferraments->PISBuscar($read_produto_view['produto_id_tributacao'], 'QTipoCalc');
                    $itens_nfe_temps_form['RvBC'] = $Post['valor_total'];
                    $itens_nfe_temps_form['QvBC'] = $Post['valor_total'];
                    $itens_nfe_temps_form['QvPIS'] = $Ferraments->PISCalc($read_produto_view['produto_id_tributacao'], $Post['valor_total'], $Post['quantidade']);
                    $itens_nfe_temps_form['RvPIS'] = $Ferraments->PISCalcST($read_produto_view['produto_id_tributacao'], $itens_nfe_temps_form['QvPIS'], $Post['valor_total'], $Post['quantidade']);
                    
                    //COFINS
                    
                    $itens_nfe_temps_form['SCST'] = $Ferraments->COFINSBuscar($read_produto_view['produto_id_tributacao'], 'SCST');
                    $itens_nfe_temps_form['SpCOFINS'] = $Ferraments->COFINSBuscar($read_produto_view['produto_id_tributacao'], 'SpCOFINS');
                    $itens_nfe_temps_form['TTipoCalc'] = $Ferraments->COFINSBuscar($read_produto_view['produto_id_tributacao'], 'TTipoCalc');
                    $itens_nfe_temps_form['TpCOFINS'] = $Ferraments->COFINSBuscar($read_produto_view['produto_id_tributacao'], 'TpCOFINS');
                    $itens_nfe_temps_form['TvAliqProd'] = $Ferraments->COFINSBuscar($read_produto_view['produto_id_tributacao'], 'TvAliqProd');
                    $itens_nfe_temps_form['SvAliqProd'] = $Ferraments->COFINSBuscar($read_produto_view['produto_id_tributacao'], 'SvAliqProd');
                    $itens_nfe_temps_form['STipoCalc'] = $Ferraments->COFINSBuscar($read_produto_view['produto_id_tributacao'], 'STipoCalc');
                    $itens_nfe_temps_form['TvBC'] = $Post['valor_total'];
                    $itens_nfe_temps_form['SvBC'] = $Post['valor_total'];
                    $itens_nfe_temps_form['SvCOFINS'] = $Ferraments->COFINSCalc($read_produto_view['produto_id_tributacao'], $Post['valor_total'], $Post['quantidade']);
                    $itens_nfe_temps_form['TvCOFINS'] = $Ferraments->COFINSCalcST($read_produto_view['produto_id_tributacao'], $itens_nfe_temps_form['SvCOFINS'], $Post['valor_total'], $Post['quantidade']);
                    
                    //CBS (Contribuição sobre Bens e Serviços)
                    $itens_nfe_temps_form['CCST'] = $Ferraments->CBSBuscar($read_produto_view['produto_id_tributacao'], 'CCST');
                    $itens_nfe_temps_form['CTipoCalc'] = $Ferraments->CBSBuscar($read_produto_view['produto_id_tributacao'], 'CTipoCalc');
                    $itens_nfe_temps_form['CpCBS'] = $Ferraments->CBSBuscar($read_produto_view['produto_id_tributacao'], 'CpCBS');
                    $itens_nfe_temps_form['CvBC'] = $Post['valor_total'];
                    $itens_nfe_temps_form['CvCBS'] = $Ferraments->CBSCalc($read_produto_view['produto_id_tributacao'], $Post['valor_total'], $Post['quantidade']);
                    
                    //IBS (Imposto sobre Bens e Serviços)
                    $itens_nfe_temps_form['ICST'] = $Ferraments->IBSBuscar($read_produto_view['produto_id_tributacao'], 'ICST');
                    $itens_nfe_temps_form['ITipoCalc'] = $Ferraments->IBSBuscar($read_produto_view['produto_id_tributacao'], 'ITipoCalc');
                    $itens_nfe_temps_form['IpIBS'] = $Ferraments->IBSBuscar($read_produto_view['produto_id_tributacao'], 'IpIBS');
                    $itens_nfe_temps_form['IvBC'] = $Post['valor_total'];
                    $itens_nfe_temps_form['IvIBS'] = $Ferraments->IBSCalc($read_produto_view['produto_id_tributacao'], $Post['valor_total'], $Post['quantidade']);
                    
                    //eclasstrib (Classificação Tributária)
                    $itens_nfe_temps_form['eclasstrib'] = ''; // Pode ser preenchido manualmente ou via produto
                    
                    
                    
                    if($DB->Create('itens_nfe_temp', $itens_nfe_temps_form)):
                        $jSON['msg'] = "O registro foi gravado(a) com sucesso!";
                        $jSON['type'] = 'ok';
                        $jSON['title'] = 'Parabéns';
                    else:
                        $jSON['msg'] = 'Houve algum problema!';
                        $jSON['type'] = 'error';
                        $jSON['title'] = 'Erro';
                    endif;
                endforeach;
            else:
                $jSON['msg'] = 'Houve algum problema, produto não encontrado!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            endif;
            break;
        case 'delete_produto_nfe_grid':
            if($DB->Delete('itens_nfe_temp', "WHERE itens_nfe_id = '".$Post['id_produto']."'")):
                $jSON['msg'] = "O registro foi deletado(a) com sucesso!";
                $jSON['type'] = 'ok';
                $jSON['title'] = 'Parabéns';
            else:
                $jSON['msg'] = 'Houve algum problema, produto não deletado!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            endif;
            break;
        case 'insert_duplicata':
            $Post['duplicata_nfe_id_nfe'] = $_SESSION['session_itens_nfe'];
            if($DB->Create('duplicata_nfe', $Post)):
                $jSON['msg'] = "O registro foi inserido(a) com sucesso!";
                $jSON['type'] = 'ok';
                $jSON['title'] = 'Parabéns';
            else:
                $jSON['msg'] = 'Houve algum problema, registro não inserido!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            endif;
            break;
        case 'delete_duplicata_nfe_grid':
            if($DB->Delete('duplicata_nfe', "WHERE duplicata_nfe_id = '".$Post['id_duplicata']."'")):
                $jSON['msg'] = "O registro foi deletado(a) com sucesso!";
                $jSON['type'] = 'ok';
                $jSON['title'] = 'Parabéns';
            else:
                $jSON['msg'] = 'Houve algum problema, duuplicata não deletado!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            endif;
            break;
        case 'select_produto_nfe_id':
            $read_produto_nfe = $DB->Read('itens_nfe_temp', "WHERE itens_nfe_id = '".$Post['ide']."';");
            if($DB->NumQuery($read_produto_nfe) > '0'):
                foreach($read_produto_nfe as $read_produto_nfe_view):
                endforeach;
                $jSON['type'] = 'ok';
                $jSON['info'] = $read_produto_nfe_view;
            else:
                $jSON['msg'] = 'Não encontrei nenhum registro!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            endif;
            break;
        case 'update_produto_nfe':
            if($Post['IvProd'] == ''):
                $jSON['msg'] = 'Existem campos em branco!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            else:
                $ide = $Post['ide'];
                unset($Post['ide']);
                
                
                $read_buscar_produto = $DB->Read('itens_nfe_temp', "WHERE itens_nfe_id = '".$ide."' LIMIT 1");
                if($DB->NumQuery($read_buscar_produto) > '0'):
                    foreach($read_buscar_produto as $read_buscar_produto_view):
                        $Post['itens_nfe_session_type'] = $read_buscar_produto_view['itens_nfe_session_type'];
                        $Post['IxProd'] = $read_buscar_produto_view['IxProd'];
                        $Post['IcProd'] = $read_buscar_produto_view['IcProd'];
                        $Post['IuCom'] = $read_buscar_produto_view['IuCom'];
                    endforeach;
                endif;
                
                if($DB->Delete('itens_nfe_temp', "WHERE itens_nfe_id = '".$ide."'")):
                    //$DB->Update('itens_nfe_temp', $Post, "WHERE itens_nfe_id = '".$ide."'")
                    $DB->Create('itens_nfe_temp', $Post);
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
        case 'load_ncm':
            $read_itens_nfe = $DB->Read('itens_nfe_temp', "WHERE itens_nfe_id = '".$Post['ide']."' LIMIT 1");
            if($DB->NumQuery($read_itens_nfe) > '0'):
                foreach($read_itens_nfe as $read_itens_nfe_view):
                    $jSON['msg'] = "O registro foi gravado(a) com sucesso!";
                    $jSON['type'] = 'ok';
                    $jSON['title'] = 'Parabéns';
                    $valor_tributo = ($read_itens_nfe_view['IvProd'] * ($Ferraments->IBPTNCM($Post['cod_ncm'], $Ferraments->GetEmpresa('empresa_estado'), $NI) / 100));
                    $jSON['valor_produto_tributo'] = number_format($valor_tributo,2,".","");
                endforeach;
            else:
                $jSON['msg'] = 'Houve algum problema!';
                $jSON['type'] = 'error';
                $jSON['title'] = 'Erro';
            endif;
            break;
        case 'icms_tot':
            // Inicializar todos os valores
            $jSON['WvBC'] = 0;
            $jSON['WvICMS'] = 0;
            $jSON['WvICMSDeson'] = 0;
            $jSON['WvFCP'] = 0;
            $jSON['WvBCST'] = 0;
            $jSON['WvST'] = 0;
            $jSON['WvFCPST'] = 0;
            $jSON['WvFCPSTRet'] = 0;
            $jSON['WvProd'] = 0;
            $jSON['WvFrete'] = 0;
            $jSON['WvSeg'] = 0;
            $jSON['WvDesc'] = 0;
            $jSON['WvII'] = 0;
            $jSON['WvIPI'] = 0;
            $jSON['WvIPIDevol'] = 0;
            $jSON['WvPIS'] = 0;
            $jSON['WvCOFINS'] = 0;
            $jSON['WvCBS'] = 0;
            $jSON['WvIBS'] = 0;
            $jSON['WvOutro'] = 0;
            $jSON['WvNF'] = 0;
            
            $read_itens_nfe = $DB->Read('itens_nfe_temp', "WHERE itens_nfe_session_type = '".$_SESSION['session_itens_nfe']."'");
            if($DB->NumQuery($read_itens_nfe) > '0'):
                foreach($read_itens_nfe as $read_itens_nfe_view):
                    $jSON['WvBC'] += $read_itens_nfe_view['NvBC'];
                    $jSON['WvICMS'] += $read_itens_nfe_view['NvICMS'];
                    $jSON['WvICMSDeson'] += $read_itens_nfe_view['NvICMSDeson'];
                    $jSON['WvFCP'] += $read_itens_nfe_view['NvFCP'];
                    $jSON['WvBCST'] += $read_itens_nfe_view['NvBCST'];
                    $jSON['WvST'] += $read_itens_nfe_view['NvICMSST'];
                    $jSON['WvFCPST'] += $read_itens_nfe_view['NvFCPST'];
                    $jSON['WvFCPSTRet'] += $read_itens_nfe_view['NvFCPSTRet'];
                    $jSON['WvProd'] += ($read_itens_nfe_view['IvUnCom'] * $read_itens_nfe_view['IqCom']);
                    $jSON['WvFrete'] += $read_itens_nfe_view['IvFrete'];
                    $jSON['WvSeg'] += $read_itens_nfe_view['IvSeg'];
                    $jSON['WvDesc'] += $read_itens_nfe_view['IvDesc'];
                    $jSON['WvII'] += '0';
                    $jSON['WvIPI'] += $read_itens_nfe_view['OvIPI'];
                    $jSON['WvIPIDevol'] += '0';
                    $jSON['WvPIS'] += ($read_itens_nfe_view['QvPIS'] != '' && $read_itens_nfe_view['QvPIS'] != null) ? $read_itens_nfe_view['QvPIS'] : 0;
                    $jSON['WvCOFINS'] += ($read_itens_nfe_view['SvCOFINS'] != '' && $read_itens_nfe_view['SvCOFINS'] != null) ? $read_itens_nfe_view['SvCOFINS'] : 0;
                    $jSON['WvCBS'] += ($read_itens_nfe_view['CvCBS'] != '' && $read_itens_nfe_view['CvCBS'] != null) ? $read_itens_nfe_view['CvCBS'] : 0;
                    $jSON['WvIBS'] += ($read_itens_nfe_view['IvIBS'] != '' && $read_itens_nfe_view['IvIBS'] != null) ? $read_itens_nfe_view['IvIBS'] : 0;
                    $jSON['WvOutro'] += ($read_itens_nfe_view['IvOutro'] != '' && $read_itens_nfe_view['IvOutro'] != null) ? $read_itens_nfe_view['IvOutro'] : 0;
                    $jSON['WvNF'] += $read_itens_nfe_view['IvProd'] + $read_itens_nfe_view['OvIPI'];
                endforeach;
            endif;
            break;
        case 'buscar_info_nfe':
            $jSON['YnFat'] = $Ferraments->NextNFe($Ferraments->GetConfigNFe('config_nfe_ambiente'), $Ferraments->GetConfigNFe('config_nfe_serie'));
            break;
        case 'verifica_status_nfe':
            $read_nfe = $DB->Read('nfe', "WHERE nfe_id = '".$Post['ide']."' LIMIT 1");
            if($DB->NumQuery($read_nfe) > '0'):
                foreach($read_nfe as $read_nfe_view):
                    $jSON['type'] = 'ok';
                    $jSON['nfe_status'] = $read_nfe_view['nfe_status'];
                endforeach;
            else:
                $jSON['type'] = 'error';
            endif;
            break;
        case 'select_cce':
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
                $order_by = "ORDER BY cce_nfe_cont DESC";
            else:
                $sort       = addslashes($_POST['sort']);
                $sort_dir   = addslashes($_POST['sort_dir']);
                $order_by   = "ORDER BY ".$sort." ".$sort_dir."";
            endif;
            //QUERY
            $read_cce_paginator = $DB->ReadComposta("SELECT cce_nfe_id FROM cce_nfe WHERE cce_nfe_id != '' AND cce_nfe_id_nfe = '".$_POST['id_nfe']."'");
            $read_cce = $DB->Read('cce_nfe', "WHERE cce_nfe_id != '' AND cce_nfe_id_nfe = '".$_POST['id_nfe']."' ".$order_by." LIMIT $inicio,$maximo");
            if($DB->NumQuery($read_cce) > '0'):
                $paginas = ceil($DB->NumQuery($read_cce_paginator) / $maximo);
                $jSON["last_page"] = $paginas;
                foreach($read_cce as $read_cce_view):
                    $jSON['data'][] = $read_cce_view;
                endforeach;
            endif;
            break;
    endswitch;
endif;
echo json_encode($jSON);