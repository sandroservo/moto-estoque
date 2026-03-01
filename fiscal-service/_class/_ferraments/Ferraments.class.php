<?php

/**
 * Classe responsável pelas ferramentas do nosso framework
 *
 * @author Marques Junior
 */

class Ferraments extends Database {
    
    public function IBPTNCM($Ncm, $UF, $NI){
        
        $DB = new Database();
        
        $transform_uf = strtolower($UF);
        
        $tabela_ipbt = 'ibpt_'.$transform_uf;
        
        
        
        $read_ibtp = $DB->Read($tabela_ipbt, "WHERE codigo = '".$Ncm."' LIMIT 1");
        if($DB->NumQuery($read_ibtp) > '0'):
            foreach($read_ibtp as $read_ibtp_view):
                if($NI == '1'):
                    $valor_tributos = $read_ibtp_view['importadosfederal'] + $read_ibtp_view['estadual'] + $read_ibtp_view['municipal'];
                else:
                    $valor_tributos = $read_ibtp_view['nacionalfederal'] + $read_ibtp_view['estadual'] + $read_ibtp_view['municipal'];
                endif;
            endforeach;
            return $valor_tributos;
        else:
            return false;
        endif;
    }
    
    public function GetEmpresa($Indice){
        $DB = new Database();
        
        $read_empresa = $DB->ReadComposta("SELECT {$Indice} FROM empresa WHERE empresa_id = '1' LIMIT 1");
        if($DB->NumQuery($read_empresa) > '0'):
            foreach($read_empresa as $read_empresa_view):
                return $read_empresa_view[$Indice];
            endforeach;
        else:
            return false;
        endif;
    }
    
    public function GetConfigNFe($Indice){
        $DB = new Database();
        
        $read_empresa = $DB->ReadComposta("SELECT {$Indice} FROM config_nfe WHERE config_nfe_id = '1' LIMIT 1");
        if($DB->NumQuery($read_empresa) > '0'):
            foreach($read_empresa as $read_empresa_view):
                return $read_empresa_view[$Indice];
            endforeach;
        else:
            return false;
        endif;
    }
    
    public function IPICalc($IDTributacao, $OvBC, $Quantidade = NULL){
        $DB = new Database();
        $OvIPI = '0';
        $read_tributacao_ipi = $DB->Read('tributacao_ipi', "WHERE tributacao_ipi_id_tributacao = '".$IDTributacao."' LIMIT 1");
        if($DB->NumQuery($read_tributacao_ipi) > '0'):
            foreach($read_tributacao_ipi as $read_tributacao_ipi_view):
                if($read_tributacao_ipi_view['OTipoCalc'] == '1'):
                    $OvIPI = $OvBC * ($read_tributacao_ipi_view['OpIPI'] / 100);
                else:
                    $OvIPI = $read_tributacao_ipi_view['OvUnid'] * $Quantidade;
                endif;
            endforeach;
            return number_format($OvIPI,2,".","");
        else:
            return number_format($OvIPI,2,".","");
        endif;
    }
    
    public function IPIBuscar($IDTributacao, $Indice){
        $DB = new Database();
        $read_tributacao_ipi = $DB->ReadComposta("SELECT $Indice FROM tributacao_ipi WHERE tributacao_ipi_id_tributacao = '".$IDTributacao."' LIMIT 1");
        if($DB->NumQuery($read_tributacao_ipi) > '0'):
            foreach($read_tributacao_ipi as $read_tributacao_ipi_view):
                return $read_tributacao_ipi_view[$Indice];
            endforeach;
        else:
            return false;
        endif;
    }
    
    public function PISCalc($IDTributacao, $RvBC, $Quantidade = NULL){
        $DB = new Database();
        $QvPIS = '0';
        $read_tributacao_pis = $DB->Read('tributacao_pis', "WHERE tributacao_pis_id_tributacao = '".$IDTributacao."' LIMIT 1");
        if($DB->NumQuery($read_tributacao_pis) > '0'):
            foreach($read_tributacao_pis as $read_tributacao_pis_view):
                if($read_tributacao_pis_view['QCST'] == '01' || $read_tributacao_pis_view['QCST'] == '02'):
                    $QvPIS = $RvBC * ($read_tributacao_pis_view['QpPIS'] / 100);
                elseif($read_tributacao_pis_view['QCST'] == '03'):
                    $QvPIS = $read_tributacao_pis_view['QvAliqProd'] * $Quantidade;
                elseif($read_tributacao_pis_view['QCST'] == '99'):
                    if($read_tributacao_pis_view['QTipoCalc'] == '1'):
                        $QvPIS = $RvBC * ($read_tributacao_pis_view['QpPIS'] / 100);
                    else:
                        $QvPIS = $read_tributacao_pis_view['QvAliqProd'] * $Quantidade;
                    endif;
                else:
                    $QvPIS = '0';
                endif;
            endforeach;
            return number_format($QvPIS,2,".","");
        else:
            return number_format($QvPIS,2,".","");
        endif;
    }
    
    public function PISCalcST($IDTributacao, $OQvPIS, $RvBC = NULL, $Quantidade = NULL){
        $DB = new Database();
        $RvPIS = '0';
        $read_tributacao_pis = $DB->Read('tributacao_pis', "WHERE tributacao_pis_id_tributacao = '".$IDTributacao."' LIMIT 1");
        if($DB->NumQuery($read_tributacao_pis) > '0'):
            foreach($read_tributacao_pis as $read_tributacao_pis_view):
                if($read_tributacao_pis_view['RTipoCalc'] == '0'):
                    $RvPIS = '0';
                elseif($read_tributacao_pis_view['RTipoCalc'] == '1'):
                    $valor_calculado = (($RvBC * ($read_tributacao_pis_view['RpPIS'] / 100)) - $OQvPIS);
                    if($valor_calculado <= '0'):
                        $RvPIS = '0';
                    else:
                        $RvPIS = $valor_calculado;
                    endif;
                else:
                    $valor_calculado = (($read_tributacao_pis_view['RvAliqProd'] * $Quantidade) - $OQvPIS);
                    if($valor_calculado <= '0'):
                        $RvPIS = '0';
                    else:
                        $RvPIS = $valor_calculado;
                    endif;
                endif;
            endforeach;
            return number_format($RvPIS,2,".","");
        else:
            return number_format($RvPIS,2,".","");
        endif;
    }
    
    public function PISBuscar($IDTributacao, $Indice){
        $DB = new Database();
        $read_tributacao_pis = $DB->ReadComposta("SELECT $Indice FROM tributacao_pis WHERE tributacao_pis_id_tributacao = '".$IDTributacao."' LIMIT 1");
        if($DB->NumQuery($read_tributacao_pis) > '0'):
            foreach($read_tributacao_pis as $read_tributacao_pis_view):
                return $read_tributacao_pis_view[$Indice];
            endforeach;
        else:
            return false;
        endif;
    }
    
    public function COFINSCalc($IDTributacao, $RvBC, $Quantidade = NULL){
        $DB = new Database();
        $QvPIS = '0';
        $read_tributacao_cofins = $DB->Read('tributacao_cofins', "WHERE tributacao_cofins_id_tributacao = '".$IDTributacao."' LIMIT 1");
        if($DB->NumQuery($read_tributacao_cofins) > '0'):
            foreach($read_tributacao_cofins as $read_tributacao_cofins_view):
                if($read_tributacao_cofins_view['SCST'] == '01' || $read_tributacao_cofins_view['SCST'] == '02'):
                    $QvPIS = $RvBC * ($read_tributacao_cofins_view['SpCOFINS'] / 100);
                elseif($read_tributacao_cofins_view['SCST'] == '03'):
                    $QvPIS = $read_tributacao_cofins_view['SvAliqProd'] * $Quantidade;
                elseif($read_tributacao_cofins_view['SCST'] == '99'):
                    if($read_tributacao_cofins_view['STipoCalc'] == '1'):
                        $QvPIS = $RvBC * ($read_tributacao_cofins_view['SpCOFINS'] / 100);
                    else:
                        $QvPIS = $read_tributacao_cofins_view['SvAliqProd'] * $Quantidade;
                    endif;
                else:
                    $QvPIS = '0';
                endif;
            endforeach;
            return number_format($QvPIS,2,".","");
        else:
            return number_format($QvPIS,2,".","");
        endif;
    }
    
    public function COFINSCalcST($IDTributacao, $OQvPIS, $RvBC = NULL, $Quantidade = NULL){
        $DB = new Database();
        $RvPIS = '0';
        $read_tributacao_cofins = $DB->Read('tributacao_cofins', "WHERE tributacao_cofins_id_tributacao = '".$IDTributacao."' LIMIT 1");
        if($DB->NumQuery($read_tributacao_cofins) > '0'):
            foreach($read_tributacao_cofins as $read_tributacao_cofins_view):
                if($read_tributacao_cofins_view['TTipoCalc'] == '0'):
                    $RvPIS = '0';
                elseif($read_tributacao_cofins_view['TTipoCalc'] == '1'):
                    $valor_calculado = (($RvBC * ($read_tributacao_cofins_view['TpCOFINS'] / 100)) - $OQvPIS);
                    if($valor_calculado <= '0'):
                        $RvPIS = '0';
                    else:
                        $RvPIS = $valor_calculado;
                    endif;
                else:
                    $valor_calculado = (($read_tributacao_cofins_view['TvAliqProd'] * $Quantidade) - $OQvPIS);
                    if($valor_calculado <= '0'):
                        $RvPIS = '0';
                    else:
                        $RvPIS = $valor_calculado;
                    endif;
                endif;
            endforeach;
            return number_format($RvPIS,2,".","");
        else:
            return number_format($RvPIS,2,".","");
        endif;
    }
    
    public function COFINSBuscar($IDTributacao, $Indice){
        $DB = new Database();
        $read_tributacao_cofins = $DB->ReadComposta("SELECT $Indice FROM tributacao_cofins WHERE tributacao_cofins_id_tributacao = '".$IDTributacao."' LIMIT 1");
        if($DB->NumQuery($read_tributacao_cofins) > '0'):
            foreach($read_tributacao_cofins as $read_tributacao_cofins_view):
                return $read_tributacao_cofins_view[$Indice];
            endforeach;
        else:
            return false;
        endif;
    }
    
    public function ICMS($IDTributacao, $NvBC, $OvIPI = '0'){
        $DB = new Database();
        
        $read_tributacao_icms = $DB->Read('tributacao_icms', "WHERE tributacao_icms_id_tributacao = '".$IDTributacao."' LIMIT 1");
        if($DB->NumQuery($read_tributacao_icms) > '0'):
            foreach($read_tributacao_icms as $read_tributacao_icms_view):
                $ret_trib_icms['NCST']      = $read_tributacao_icms_view['NCST'];
                $ret_trib_icms['Norig']     = $read_tributacao_icms_view['Norig'];
                
                if($read_tributacao_icms_view['NCST'] == '00'):
                    $ret_trib_icms['NmodBC']    = $read_tributacao_icms_view['NmodBC'];
                    $ret_trib_icms['NvBC']      = $NvBC;
                    $ret_trib_icms['NpICMS']    = $read_tributacao_icms_view['NpICMS'];
                    $ret_trib_icms['NvICMS']    = ($NvBC * ($read_tributacao_icms_view['NpICMS'] / 100));
                    $ret_trib_icms['NpFCP']     = $read_tributacao_icms_view['NpFCP'];
                    $ret_trib_icms['NvFCP']     = ($NvBC * ($read_tributacao_icms_view['NpFCP'] / 100));
                elseif($read_tributacao_icms_view['NCST'] == '10'):
                    $ret_trib_icms['NmodBC']    = $read_tributacao_icms_view['NmodBC'];
                    $ret_trib_icms['NvBC']      = $NvBC;
                    $ret_trib_icms['NpICMS']    = $read_tributacao_icms_view['NpICMS'];
                    $ret_trib_icms['NvICMS']    = ($NvBC * ($read_tributacao_icms_view['NpICMS'] / 100));
                    
                    $ret_trib_icms['NmodBCST']      = $read_tributacao_icms_view['NmodBCST'];
                    $ret_trib_icms['NpMVAST']       = $read_tributacao_icms_view['NpMVAST'];
                    $ret_trib_icms['meuPautaST']    = $read_tributacao_icms_view['meuPautaST'];
                    $ret_trib_icms['NpRedBCST']     = $read_tributacao_icms_view['NpRedBCST'];
                    $ret_trib_icms['NpICMSST']      = $read_tributacao_icms_view['NpICMSST'];
                    $ret_trib_icms['NvBCST']        = $NvBC;
                    
                    //CALC ST
                    $result_mva = ($NvBC + ($NvBC * ($read_tributacao_icms_view['NpMVAST'] / 100)));
                    $result_mva_redbc = ($result_mva - ($result_mva * ($read_tributacao_icms_view['NpRedBCST'] / 100)));
                    $result = ($result_mva_redbc * ($read_tributacao_icms_view['NpICMSST'] / 100));
                    
                    $NvICMSST = $result - $ret_trib_icms['NvICMS'];
                    if($NvICMSST <= '0'):
                        $NvICMSSTTot = '0';
                    else:
                        $NvICMSSTTot = $NvICMSST;
                    endif;
                    //FIM CALC ST
                    $ret_trib_icms['NvICMSST']      = $NvICMSSTTot;
                    $ret_trib_icms['NvBCFCPST']     = $NvBC;
                    $ret_trib_icms['NvFCPST']       = ($NvBC * ($read_tributacao_icms_view['NpFCPST'] / 100));
                    $ret_trib_icms['NpFCPST']       = $read_tributacao_icms_view['NpFCPST'];
                elseif($read_tributacao_icms_view['NCST'] == '20'):
                    $ret_trib_icms['NmodBC']        = $read_tributacao_icms_view['NmodBC'];
                    $ret_trib_icms['NpRedBC']       = $read_tributacao_icms_view['NpRedBC'];
                    $ret_trib_icms['NvBC']          = $NvBC;
                    $ret_trib_icms['NpICMS']        = $read_tributacao_icms_view['NpICMS'];
                    $ret_trib_icms['NvICMS']        = ($NvBC * ($read_tributacao_icms_view['NpICMS'] / 100));
                    $ret_trib_icms['NvBCFCP']       = $NvBC;
                    $ret_trib_icms['NpFCP']         = $read_tributacao_icms_view['NpFCP'];
                    $ret_trib_icms['NvFCP']         = ($NvBC * ($read_tributacao_icms_view['NpFCP'] / 100));
                    $ret_trib_icms['NvICMSDeson']   = '0';
                    $ret_trib_icms['NmotDesICMS']   = $read_tributacao_icms_view['NmotDesICMS'];
                elseif($read_tributacao_icms_view['NCST'] == '30'):
                    $ret_trib_icms['NmodBC']        = $read_tributacao_icms_view['NmodBC'];
                    $ret_trib_icms['NmodBCST']      = $read_tributacao_icms_view['NmodBCST'];
                    $ret_trib_icms['NpMVAST']       = $read_tributacao_icms_view['NpMVAST'];
                    $ret_trib_icms['meuPautaST']    = $read_tributacao_icms_view['meuPautaST'];
                    $ret_trib_icms['NpRedBCST']     = $read_tributacao_icms_view['NpRedBCST'];
                    $ret_trib_icms['NvBCST']        = $NvBC;
                    $ret_trib_icms['NpICMSST']      = $read_tributacao_icms_view['NpICMSST'];
                    //CALC ST
                    $result_mva = ($NvBC + ($NvBC * ($read_tributacao_icms_view['NpMVAST'] / 100)));
                    $result_mva_redbc = ($result_mva - ($result_mva * ($read_tributacao_icms_view['NpRedBCST'] / 100)));
                    $result = ($result_mva_redbc * ($read_tributacao_icms_view['NpICMSST'] / 100));
                    
                    $NvICMSST = $result;
                    if($NvICMSST <= '0'):
                        $NvICMSSTTot = '0';
                    else:
                        $NvICMSSTTot = $NvICMSST;
                    endif;
                    //FIM CALC ST
                    $ret_trib_icms['NvICMSST']      = $NvICMSSTTot;
                    $ret_trib_icms['NvBCFCPST']     = $NvBC;
                    $ret_trib_icms['NpFCPST']       = $read_tributacao_icms_view['NpFCPST'];
                    $ret_trib_icms['NvFCPST']       = ($NvBC * ($read_tributacao_icms_view['NpFCPST'] / 100));
                    $ret_trib_icms['NvICMSDeson']   = '0';
                    $ret_trib_icms['NmotDesICMS']   = $read_tributacao_icms_view['NmotDesICMS'];
                elseif($read_tributacao_icms_view['NCST'] == '40' || $read_tributacao_icms_view['NCST'] == '41' || $read_tributacao_icms_view['NCST'] == '50'):
                    $ret_trib_icms['NvICMSDeson'] = '0';
                    $ret_trib_icms['NmotDesICMS'] = $read_tributacao_icms_view['NmotDesICMS'];
                elseif($read_tributacao_icms_view['NCST'] == '51'):
                    $ret_trib_icms['NmodBC']    = $read_tributacao_icms_view['NmodBC'];
                    $ret_trib_icms['NpRedBC']   = $read_tributacao_icms_view['NpRedBC'];
                    $ret_trib_icms['NvBC']      = $NvBC;
                    $ret_trib_icms['NpICMS']    = $read_tributacao_icms_view['NpICMS'];
                    $ret_trib_icms['NvICMS']    = ($NvBC * ($read_tributacao_icms_view['NpICMS'] / 100));
                    $ret_trib_icms['NvICMSOp']  = $ret_trib_icms['NvICMS'];
                    $ret_trib_icms['NpDif']     = '0';
                    $ret_trib_icms['NvICMSDif'] = '0';
                    $ret_trib_icms['NvBCFCP']   = $NvBC;
                    $ret_trib_icms['NpFCP']     = $read_tributacao_icms_view['NpFCP'];
                    $ret_trib_icms['NvFCP']     = ($NvBC * ($read_tributacao_icms_view['NpFCP'] / 100));
                elseif($read_tributacao_icms_view['NCST'] == '70' || $read_tributacao_icms_view['NCST'] == '90'):
                    $ret_trib_icms['NmodBC']        = $read_tributacao_icms_view['NmodBC'];
                    $ret_trib_icms['NpRedBC']       = $read_tributacao_icms_view['NpRedBC'];
                    $ret_trib_icms['NvBC']          = $NvBC;
                    $ret_trib_icms['NpICMS']        = $read_tributacao_icms_view['NpICMS'];
                    $ret_trib_icms['NvICMS']        = ($NvBC * ($read_tributacao_icms_view['NpICMS'] / 100));
                    $ret_trib_icms['NvBCFCP']       = $NvBC;
                    $ret_trib_icms['NpFCP']         = $read_tributacao_icms_view['NpFCP'];
                    $ret_trib_icms['NvFCP']         = ($NvBC * ($read_tributacao_icms_view['NpFCP'] / 100));
                    $ret_trib_icms['NmodBCST']      = $read_tributacao_icms_view['NmodBCST'];
                    $ret_trib_icms['NpMVAST']       = $read_tributacao_icms_view['NpMVAST'];
                    $ret_trib_icms['NpRedBCST']     = $read_tributacao_icms_view['NpRedBCST'];
                    $ret_trib_icms['NvBCST']        = $NvBC;
                    $ret_trib_icms['meuPautaST']    = $read_tributacao_icms_view['meuPautaST'];
                    $ret_trib_icms['NpICMSST']      = $read_tributacao_icms_view['NpICMSST'];
                    //CALC ST
                    $result_mva = ($NvBC + ($NvBC * ($read_tributacao_icms_view['NpMVAST'] / 100)));
                    $result_mva_redbc = ($result_mva - ($result_mva * ($read_tributacao_icms_view['NpRedBCST'] / 100)));
                    $result = ($result_mva_redbc * ($read_tributacao_icms_view['NpICMSST'] / 100));
                    
                    $NvICMSST = $result - $ret_trib_icms['NvICMS'];
                    if($NvICMSST <= '0'):
                        $NvICMSSTTot = '0';
                    else:
                        $NvICMSSTTot = $NvICMSST;
                    endif;
                    //FIM CALC ST
                    $ret_trib_icms['NvICMSST']      = $NvICMSSTTot;
                    $ret_trib_icms['NvICMSDeson']   = '0';
                    $ret_trib_icms['NmotDesICMS']   = $read_tributacao_icms_view['NmotDesICMS'];
                    $ret_trib_icms['NvBCFCPST']     = $NvBC;
                    $ret_trib_icms['NpFCPST']       = $read_tributacao_icms_view['NpFCPST'];
                    $ret_trib_icms['NvFCPST']       = ($NvBC * ($read_tributacao_icms_view['NpFCPST'] / 100));
                elseif($read_tributacao_icms_view['NCST'] == '101'):
                    $ret_trib_icms['NpCredSN'] = $read_tributacao_icms_view['NpCredSN'];
                    $ret_trib_icms['NvCredICMSSN'] = ($NvBC * ($read_tributacao_icms_view['NpCredSN'] / 100));
                elseif($read_tributacao_icms_view['NCST'] == '201'):
                    $ret_trib_icms['NpCredSN']      = $read_tributacao_icms_view['NpCredSN'];
                    $ret_trib_icms['NvCredICMSSN']  = ($NvBC * ($read_tributacao_icms_view['NpCredSN'] / 100));
                    $ret_trib_icms['NmodBCST']      = $read_tributacao_icms_view['NmodBCST'];
                    $ret_trib_icms['NpMVAST']       = $read_tributacao_icms_view['NpMVAST'];
                    $ret_trib_icms['NpRedBCST']     = $read_tributacao_icms_view['NpRedBCST'];
                    $ret_trib_icms['meuPautaST']    = $read_tributacao_icms_view['meuPautaST'];
                    $ret_trib_icms['NvBCST']        = $NvBC;
                    //CALC ST
                    $result_mva = ($NvBC + ($NvBC * ($read_tributacao_icms_view['NpMVAST'] / 100)));
                    $result_mva_redbc = ($result_mva - ($result_mva * ($read_tributacao_icms_view['NpRedBCST'] / 100)));
                    $result = ($result_mva_redbc * ($read_tributacao_icms_view['NpICMSST'] / 100)) + $OvIPI;
                    
                    $NvICMSST = $result - $ret_trib_icms['NvICMS'];
                    if($NvICMSST <= '0'):
                        $NvICMSSTTot = '0';
                    else:
                        $NvICMSSTTot = $NvICMSST;
                    endif;
                    //FIM CALC ST
                    $ret_trib_icms['NvICMSST']      = $NvICMSSTTot;
                    $ret_trib_icms['NvBCFCPST']     = $NvBC;
                    $ret_trib_icms['NpFCPST']       = $read_tributacao_icms_view['NpFCPST'];
                    $ret_trib_icms['NvFCPST']       = ($NvBC * ($read_tributacao_icms_view['NpFCPST'] / 100));
                elseif($read_tributacao_icms_view['NCST'] == '202' || $read_tributacao_icms_view['NCST'] == '203'):
                    $ret_trib_icms['NmodBCST']      = $read_tributacao_icms_view['NmodBCST'];
                    $ret_trib_icms['NpMVAST']       = $read_tributacao_icms_view['NpMVAST'];
                    $ret_trib_icms['NpRedBCST']     = $read_tributacao_icms_view['NpRedBCST'];
                    $ret_trib_icms['meuPautaST']    = $read_tributacao_icms_view['meuPautaST'];
                    $ret_trib_icms['NvBCST']        = $NvBC;
                    $ret_trib_icms['NpICMSST']      = $read_tributacao_icms_view['NpICMSST'];
                    //CALC ST
                    $result_mva = ($NvBC + ($NvBC * ($read_tributacao_icms_view['NpMVAST'] / 100)));
                    $result_mva_redbc = ($result_mva - ($result_mva * ($read_tributacao_icms_view['NpRedBCST'] / 100)));
                    $result = ($result_mva_redbc * ($read_tributacao_icms_view['NpICMSST'] / 100));
                    
                    $NvICMSST = $result;
                    if($NvICMSST <= '0'):
                        $NvICMSSTTot = '0';
                    else:
                        $NvICMSSTTot = $NvICMSST;
                    endif;
                    //FIM CALC ST
                    $ret_trib_icms['NvICMSST']      = $NvICMSSTTot;
                    $ret_trib_icms['NvBCFCPST']     = $NvBC;
                    $ret_trib_icms['NpFCPST']       = $read_tributacao_icms_view['NpFCPST'];
                    $ret_trib_icms['NvFCPST']       = ($NvBC * ($read_tributacao_icms_view['NpFCPST'] / 100));
                elseif($read_tributacao_icms_view['NCST'] == '900'):
                    $ret_trib_icms['NmodBC']        = $read_tributacao_icms_view['NmodBC'];
                    $ret_trib_icms['NpRedBC']       = $read_tributacao_icms_view['NpRedBC'];
                    $ret_trib_icms['NvBC']          = $NvBC;
                    $ret_trib_icms['NpICMS']        = $read_tributacao_icms_view['NpICMS'];
                    $ret_trib_icms['NvICMS']        = ($NvBC * ($read_tributacao_icms_view['NpICMS'] / 100));
                    $ret_trib_icms['NpCredSN']      = $read_tributacao_icms_view['NpCredSN'];
                    $ret_trib_icms['NvCredICMSSN']  = ($NvBC * ($read_tributacao_icms_view['NpCredSN'] / 100));
                    $ret_trib_icms['NmodBCST']      = $read_tributacao_icms_view['NmodBCST'];
                    $ret_trib_icms['NpMVAST']       = $read_tributacao_icms_view['NpMVAST'];
                    $ret_trib_icms['NpRedBCST']     = $read_tributacao_icms_view['NpRedBCST'];
                    $ret_trib_icms['NvBCST']        = $NvBC;
                    $ret_trib_icms['meuPautaST']    = $read_tributacao_icms_view['meuPautaST'];
                    $ret_trib_icms['NpICMSST']      = $read_tributacao_icms_view['NpICMSST'];
                    //CALC ST
                    $result_mva = ($NvBC + ($NvBC * ($read_tributacao_icms_view['NpMVAST'] / 100)));
                    $result_mva_redbc = ($result_mva - ($result_mva * ($read_tributacao_icms_view['NpRedBCST'] / 100)));
                    $result = ($result_mva_redbc * ($read_tributacao_icms_view['NpICMSST'] / 100));
                    
                    $NvICMSST = $result - $ret_trib_icms['NvICMS'];
                    if($NvICMSST <= '0'):
                        $NvICMSSTTot = '0';
                    else:
                        $NvICMSSTTot = $NvICMSST;
                    endif;
                    //FIM CALC ST
                    $ret_trib_icms['NvICMSST']      = $NvICMSSTTot;
                    $ret_trib_icms['NvBCFCPST']     = $NvBC;
                    $ret_trib_icms['NpFCPST']       = $read_tributacao_icms_view['NpFCPST'];
                    $ret_trib_icms['NvFCPST']       = ($NvBC * ($read_tributacao_icms_view['NpFCPST'] / 100));
                elseif($read_tributacao_icms_view['NCST'] == '10Part' || $read_tributacao_icms_view['NCST'] == '90Part'):
                    $ret_trib_icms['NmodBC']        = $read_tributacao_icms_view['NmodBC'];
                    $ret_trib_icms['NpRedBC']       = $read_tributacao_icms_view['NpRedBC'];
                    $ret_trib_icms['NvBC']          = $NvBC;
                    $ret_trib_icms['NpICMS']        = $read_tributacao_icms_view['NpICMS'];
                    $ret_trib_icms['NvICMS']        = ($NvBC * ($read_tributacao_icms_view['NpICMS'] / 100));
                    $ret_trib_icms['NmodBCST']      = $read_tributacao_icms_view['NmodBCST'];
                    $ret_trib_icms['NpMVAST']       = $read_tributacao_icms_view['NpMVAST'];
                    $ret_trib_icms['NpRedBCST']     = $read_tributacao_icms_view['NpRedBCST'];
                    $ret_trib_icms['NvBCST']        = $NvBC;
                    $ret_trib_icms['meuPautaST']    = $read_tributacao_icms_view['meuPautaST'];
                    $ret_trib_icms['NpICMSST']      = $read_tributacao_icms_view['NpICMSST'];
                    //CALC ST
                    $result_mva = ($NvBC + ($NvBC * ($read_tributacao_icms_view['NpMVAST'] / 100)));
                    $result_mva_redbc = ($result_mva - ($result_mva * ($read_tributacao_icms_view['NpRedBCST'] / 100)));
                    $result = ($result_mva_redbc * ($read_tributacao_icms_view['NpICMSST'] / 100));
                    
                    $NvICMSST = $result - $ret_trib_icms['NvICMS'];
                    if($NvICMSST <= '0'):
                        $NvICMSSTTot = '0';
                    else:
                        $NvICMSSTTot = $NvICMSST;
                    endif;
                    //FIM CALC ST
                    $ret_trib_icms['NvICMSST']      = $NvICMSSTTot;
                    $ret_trib_icms['NpBCOp']        = $read_tributacao_icms_view['NpBCOp'];
                    $ret_trib_icms['NUFST']         = $read_tributacao_icms_view['NUFST'];
                endif;
                return $ret_trib_icms;
            endforeach;
        endif;
    }
    
    
    public function NextNFe($Ambiente, $Serie){
        $DB = new Database();
        
        
        $read_next_nfe = $DB->Read('nfe', "WHERE nfe_ambiente = '".$Ambiente."' AND serie = '".$Serie."' ORDER BY BnNF DESC LIMIT 1");
        if($DB->NumQuery($read_next_nfe) > '0'):
            foreach($read_next_nfe as $read_next_nfe_view):
                $UltNFe = $read_next_nfe_view['BnNF'] + 1;
            endforeach;
        else:
            $UltNFe = '1';
        endif;
        return $UltNFe;
    }
    
    public function GetDados($Table, $Indice, $IndicePrimario, $Value){
        $DB = new Database();
        
        $read_getdados = $DB->ReadComposta("SELECT {$Indice} FROM {$Table} WHERE {$IndicePrimario} = '".$Value."' LIMIT 1");
        if($DB->NumQuery($read_getdados) > '0'):
            foreach($read_getdados as $read_getdados_view):
                return $read_getdados_view[$Indice];
            endforeach;
        endif;
    }
    
    // ============================================
    // MÉTODOS CBS (Contribuição sobre Bens e Serviços)
    // ============================================
    
    public function CBSBuscar($IDTributacao, $Indice){
        $DB = new Database();
        $read_tributacao_cbs = $DB->ReadComposta("SELECT $Indice FROM tributacao_cbs WHERE tributacao_cbs_id_tributacao = '".$IDTributacao."' LIMIT 1");
        if($DB->NumQuery($read_tributacao_cbs) > '0'):
            foreach($read_tributacao_cbs as $read_tributacao_cbs_view):
                return $read_tributacao_cbs_view[$Indice];
            endforeach;
        else:
            return false;
        endif;
    }
    
    public function CBSCalc($IDTributacao, $CvBC, $Quantidade = NULL){
        $DB = new Database();
        $CvCBS = '0';
        $read_tributacao_cbs = $DB->Read('tributacao_cbs', "WHERE tributacao_cbs_id_tributacao = '".$IDTributacao."' LIMIT 1");
        if($DB->NumQuery($read_tributacao_cbs) > '0'):
            foreach($read_tributacao_cbs as $read_tributacao_cbs_view):
                if($read_tributacao_cbs_view['CCST'] == '01' || $read_tributacao_cbs_view['CCST'] == '02'):
                    $CvCBS = $CvBC * ($read_tributacao_cbs_view['CpCBS'] / 100);
                elseif($read_tributacao_cbs_view['CCST'] == '03'):
                    // Para CBS, se houver cálculo por quantidade, implementar aqui
                    $CvCBS = '0';
                elseif($read_tributacao_cbs_view['CCST'] == '99'):
                    if($read_tributacao_cbs_view['CTipoCalc'] == '1'):
                        $CvCBS = $CvBC * ($read_tributacao_cbs_view['CpCBS'] / 100);
                    else:
                        $CvCBS = '0';
                    endif;
                else:
                    $CvCBS = '0';
                endif;
            endforeach;
            return number_format($CvCBS,2,".","");
        else:
            return number_format($CvCBS,2,".","");
        endif;
    }
    
    // ============================================
    // MÉTODOS IBS (Imposto sobre Bens e Serviços)
    // ============================================
    
    public function IBSBuscar($IDTributacao, $Indice){
        $DB = new Database();
        $read_tributacao_ibs = $DB->ReadComposta("SELECT $Indice FROM tributacao_ibs WHERE tributacao_ibs_id_tributacao = '".$IDTributacao."' LIMIT 1");
        if($DB->NumQuery($read_tributacao_ibs) > '0'):
            foreach($read_tributacao_ibs as $read_tributacao_ibs_view):
                return $read_tributacao_ibs_view[$Indice];
            endforeach;
        else:
            return false;
        endif;
    }
    
    public function IBSCalc($IDTributacao, $IvBC, $Quantidade = NULL){
        $DB = new Database();
        $IvIBS = '0';
        $read_tributacao_ibs = $DB->Read('tributacao_ibs', "WHERE tributacao_ibs_id_tributacao = '".$IDTributacao."' LIMIT 1");
        if($DB->NumQuery($read_tributacao_ibs) > '0'):
            foreach($read_tributacao_ibs as $read_tributacao_ibs_view):
                if($read_tributacao_ibs_view['ICST'] == '01' || $read_tributacao_ibs_view['ICST'] == '02'):
                    $IvIBS = $IvBC * ($read_tributacao_ibs_view['IpIBS'] / 100);
                elseif($read_tributacao_ibs_view['ICST'] == '03'):
                    // Para IBS, se houver cálculo por quantidade, implementar aqui
                    $IvIBS = '0';
                elseif($read_tributacao_ibs_view['ICST'] == '99'):
                    if($read_tributacao_ibs_view['ITipoCalc'] == '1'):
                        $IvIBS = $IvBC * ($read_tributacao_ibs_view['IpIBS'] / 100);
                    else:
                        $IvIBS = '0';
                    endif;
                else:
                    $IvIBS = '0';
                endif;
            endforeach;
            return number_format($IvIBS,2,".","");
        else:
            return number_format($IvIBS,2,".","");
        endif;
    }
    
}