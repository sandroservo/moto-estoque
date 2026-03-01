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
        case 'load_produto_nfe_grid':
            $read_itens_nfe = $DB->Read('itens_nfe_temp', "WHERE itens_nfe_session_type = '".$_SESSION['session_itens_nfe']."'");
            if($DB->NumQuery($read_itens_nfe) > '0'):
                $count_produto_nfe_grid = '0';
                echo '<table class="table table-hover table-nomargin">';
                echo '<thead>
                        <tr>
                            <th>#</th>
                            <th>Produto</th>
                            <th>EAN</th>
                            <th>Unidade</th>
                            <th>Valor Unitário</th>
                            <th>Quantidade</th>
                            <th>Valor Total</th>
                            <th colspan="2">ação</th>
                        </tr>
                </thead>';
                echo '<tbody>';
                foreach($read_itens_nfe as $read_itens_nfe_view):
                    $count_produto_nfe_grid++;
                    echo '<tr>
                            <td>'.$count_produto_nfe_grid.'</td>
                            <td>'.$read_itens_nfe_view['IxProd'].'</td>
                            <td>'.$read_itens_nfe_view['IcEAN'].'</td>
                            <td>'.$read_itens_nfe_view['IuCom'].'</td>
                            <td>'.$read_itens_nfe_view['IvUnCom'].'</td>
                            <td>'.$read_itens_nfe_view['IqCom'].'</td>
                            <td>'.$read_itens_nfe_view['IvProd'].'</td>
                            <td><a href="#" onclick="open_modal_produto_nfe('.$read_itens_nfe_view['itens_nfe_id'].');">editar</a></td>
                            <td><a href="#" onclick="delete_produto_nfe_grid('.$read_itens_nfe_view['itens_nfe_id'].');">deletar</a></td>
                    </tr>';
                endforeach;
                echo '</tbody>';
                echo '<table>';
            else:
                echo '';
            endif;
            break;
        case 'load_duplicata_nfe_grid':
            $read_duplicata = $DB->Read('duplicata_nfe', "WHERE duplicata_nfe_id_nfe = '".$_SESSION['session_itens_nfe']."'");
            if($DB->NumQuery($read_duplicata) > '0'):
                $count_duplicata_nfe_grid = '0';
                echo '<table class="table table-hover table-nomargin">';
                echo '<thead>
                        <tr>
                            <th>Número</th>
                            <th>Vencimento</th>
                            <th>Valor</th>
                            <th colspan="2">ação</th>
                        </tr>
                </thead>';
                echo '<tbody>';
                foreach($read_duplicata as $read_duplicata_view):
                    $count_duplicata_nfe_grid++;
                    echo '<tr>
                            <td>'.$read_duplicata_view['YnDup'].'</td>
                            <td>'.$read_duplicata_view['YdVenc'].'</td>
                            <td>'.$read_duplicata_view['YvDup'].'</td>
                            <td><a href="#" onclick="delete_duplicata_nfe_grid('.$read_duplicata_view['duplicata_nfe_id'].');">deletar</a></td>
                    </tr>';
                endforeach;
                echo '</tbody>';
                echo '<table>';
            else:
                echo '';
            endif;
            break;
    endswitch;
endif;