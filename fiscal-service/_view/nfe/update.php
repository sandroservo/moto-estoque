<?php
    session_start();
    unset($_SESSION['session_itens_nfe']);
    $_SESSION['session_itens_nfe'] = addslashes($_GET['id']);
?>
<div class="container-fluid nav-hidden" id="content">
    <div id="">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="box">
                        <div class="box-title">
                            <h3>
                                NFe
                                <a href="javascript::" onclick="carrega_pagina('nfe', 'index.php');" class="btn btn-primary">VOLTAR</a>
                            </h3>
                        </div>
                        <div class="box-content">
                            <ul class="tabs tabs-inline tabs-top">
                                <li class='active'>
                                    <a href="#tab1" data-toggle='tab'>
                                        Dados Gerais
                                    </a>
                                </li>
                                <li>
                                    <a href="#tab2" data-toggle='tab'>
                                        Dados Destinatário
                                    </a>
                                </li>
                                <li>
                                    <a href="#tab3" data-toggle='tab'>
                                        Produtos
                                    </a>
                                </li>
                                <li>
                                    <a href="#tab4" data-toggle='tab'>
                                        Totalizadores
                                    </a>
                                </li>
                                <li>
                                    <a href="#tab5" data-toggle='tab'>
                                        Transporte
                                    </a>
                                </li>
                                <li>
                                    <a href="#tab6" data-toggle='tab'>
                                        Volumes / Faturas
                                    </a>
                                </li>
                                <li>
                                    <a href="#tab7" data-toggle='tab'>
                                        Duplicatas
                                    </a>
                                </li>
                                <li>
                                    <a href="#tab8" data-toggle='tab'>
                                        Informações Adicionais
                                    </a>
                                </li>
                                
                            </ul>
                            <form class="wc_form" action="" method="POST">
                                <div class="tab-content padding tab-content-inline tab-content-bottom">
                                    <div class="tab-pane active" id="tab1">
                                        <div class="row">
                                            <div class="form-group col-lg-2">
                                                <label>Num NFe (<a href="#" onclick="open_modal_mudar_num_nfe();">mudar</a>)</label>
                                                <input type="text" class="form-control BnNF" name="BnNF" readonly="" autocomplete="off"/>
                                                <input type="hidden" name="action" value="update"/>
                                                <input type="hidden" name="ide" value="<?php echo $_GET['id'];?>"/>
                                            </div>
                                            <div class="form-group col-lg-6">
                                                <label>CFOP</label>
                                                <div class="input-group">
                                                    <select name="BnatOp" class="form-control carrega_cfop"></select>
                                                    <a href="#" onclick="load_cfop();" title="Carregar Registros" class="btn input-group-addon username-check-force">
                                                        <i class="fa fa-refresh"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="form-group col-lg-4">
                                                <label>Destinado a consumidor final</label>
                                                <select class="form-control" name="BindFinal">
                                                    <option value="0">NÃO</option>
                                                    <option value="1">SIM</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-lg-2">
                                                <label>Tipo de operação</label>
                                                <select class="form-control" name="BtpNF">
                                                    <option value="0">ENTRADA</option>
                                                    <option value="1" selected="">SAÍDA</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Finalidade da emissão</label>
                                                <select class="form-control" name="BfinNFe">
                                                    <option value="1">NORMAL</option>
                                                    <option value="2">COMPLEMENTAR</option>
                                                    <option value="3">DE AJUSTE</option>
                                                    <option value="4">DEVOLUÇÃO DE MERCADORIA</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Destino da operação</label>
                                                <select class="form-control" name="BidDest">
                                                    <option value="0">AUTOMÁTICO</option>
                                                    <option value="1">OPERAÇÃO INTERNA</option>
                                                    <option value="2">OPERAÇÃO INTERESTADUAL</option>
                                                    <option value="3">OPERAÇÃO COM EXTERIOR</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Possui NF referenciada</label>
                                                <select class="form-control possui_ref" name="meuRefNF" onchange="carrega_nota_referenciada();">
                                                    <option value="0">NÃO</option>
                                                    <option value="1">SIM</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Data Emissão NF</label>
                                                <input type="date" class="form-control" name="meuDataEmi" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Hora emissão NF</label>
                                                <input type="time" class="form-control" name="meuHoraEmi" autocomplete="off"/>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-lg-2">
                                                <label>Data saída/entrada</label>
                                                <input type="date" class="form-control" name="meuDataSai" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Hora saída/entrada</label>
                                                <input type="time" class="form-control" name="meuHoraSai" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Presença do comprador</label>
                                                <select class="form-control" name="BindPres">
                                                    <option value="0">NÃO SE APLICA</option>
                                                    <option value="1">OPERAÇÃO PRESENCIAL</option>
                                                    <option value="2">OPERAÇÃO NÃO PRESENCIAL, PELA INTERNET</option>
                                                    <option value="3">OPERAÇÃO NÃO PRESENCIAL, TELEATENDIMENTO</option>
                                                    <option value="4">NFC-e EM OPERAÇÃO COM ENTREGA A DOMICÍLIO</option>
                                                    <option value="5">OPERAÇÃO PRESENCIAL, FORA DO ESTABELECIMENTO</option>
                                                    <option value="9">OPERAÇÃO NÃO PRESENCIAL, OUTROS</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Ins. Est. Subst. Trib.</label>
                                                <input type="text" class="form-control" name="CIEST" autocomplete="off"/>
                                            </div>
                                            <div id="nf_referenciada"></div>
                                        </div>
                                        <div id="nf_referenciada_itens"></div>
                                    </div>
                                    <div class="tab-pane" id="tab2">
                                        <div class="row">
                                            <div class="form-group col-lg-2">
                                                <label>ID Contato</label>
                                                <input type="text" class="form-control autocomplete_id_contato" autocomplete="off" onblur="carrega_contato();"/>
                                            </div>
                                            <div class="form-group col-lg-10">
                                                <label>Contato (Nome / Razão Social, Fantasia e CPF / CNPJ)</label>
                                                <input type="text" class="form-control autocomplete_contato" autocomplete="off"/>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-lg-4">
                                                <label>Razão/Nome dest.</label>
                                                <input type="text" class="form-control ExNome" name="ExNome" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>CNPJ/CPF destinatário</label>
                                                <input type="text" class="form-control ECNPJ" name="ECNPJ" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Telefone</label>
                                                <input type="text" class="form-control telefone Efone" name="Efone" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-4">
                                                <label>E-mail</label>
                                                <input type="text" class="form-control Eemail" name="Eemail" autocomplete="off"/>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-lg-2">
                                                <label>CEP ( <a href="#" onclick="load_cep();">buscar</a>)</label>
                                                <input type="text" class="form-control cep ECEP" name="ECEP" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-4">
                                                <label>Endereço</label>
                                                <input type="text" class="form-control cep_endereco ExLgr" name="ExLgr" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Número</label>
                                                <input type="text" class="form-control Enro" name="Enro" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-4">
                                                <label>Complemento</label>
                                                <input type="text" class="form-control cep_complemento ExCpl" name="ExCpl" autocomplete="off"/>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-lg-4">
                                                <label>Bairro</label>
                                                <input type="text" class="form-control cep_bairro ExBairro" name="ExBairro" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-4">
                                                <label>Cidade</label>
                                                <input type="text" class="form-control cep_cidade ExMun" name="ExMun" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Código IBGE</label>
                                                <input type="text" class="form-control cep_cidade_ibge EcMun" name="EcMun" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>UF</label>
                                                <input type="text" class="form-control cep_uf EUF" name="EUF" autocomplete="off"/>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-lg-2">
                                                <label>Inscr. Suframa</label>
                                                <input type="text" class="form-control EISUF" name="EISUF" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Indicador de IE</label>
                                                <select name="EindIEDest" class="form-control EindIEDest">
                                                    <option value="1">CONTRIBUINTE ICMS</option>
                                                    <option value="2">ISENTO DE CADASTRO</option>
                                                    <option value="9">NÃO CONTRIBUINTE</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Inscr. Estadual</label>
                                                <input type="text" class="form-control EIE" name="EIE" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Inscr. Municipal</label>
                                                <input type="text" class="form-control EIM" name="EIM" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Endereço Entrega</label>
                                                <select class="form-control type_end_diff" name="meuEndEntrega" onchange="carrega_endereco_diff();">
                                                    <option value="0">NÃO SE APLICA</option>
                                                    <option value="1">DIFERENTE DO DESTINATÁRIO</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Retirada</label>
                                                <select class="form-control type_end_retirada" name="meuEndRetirada" onchange="carrega_endereco_retirada();">
                                                    <option value="0">NÃO SE APLICA</option>
                                                    <option value="1">DIFERENTE DO DESTINATÁRIO</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div id="dest_endereco_dif"></div>
                                        <div id="dest_endereco_retirada"></div>
                                    </div>
                                    <div class="tab-pane" id="tab3">
                                        <div class="row">
                                            <div class="form-group col-lg-2">
                                                <label>ID Produto</label>
                                                <input type="text" class="form-control autocomplete_id_produto" autocomplete="off" onblur="carrega_produto();"/>
                                            </div>
                                            <div class="form-group col-lg-4">
                                                <label>Produto (Descrição)</label>
                                                <input type="text" class="form-control autocomplete_produto" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Valor Unitário</label>
                                                <input type="text" class="form-control itens_nfe_valor_unitario mask_moeda" autocomplete="off" onblur="somar_valor_insert_produto();"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Quantidade</label>
                                                <input type="text" class="form-control itens_nfe_quantidade mask_peso" autocomplete="off" value="1.000" onblur="somar_valor_insert_produto();"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Valor Total</label>
                                                <input type="text" class="form-control itens_nfe_valor_total mask_moeda" readonly="" autocomplete="off"/>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-lg-2">
                                                <label>Frete</label>
                                                <input type="text" class="form-control itens_nfe_frete mask_moeda" autocomplete="off" onblur="somar_valor_insert_produto();"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Seguro</label>
                                                <input type="text" class="form-control itens_nfe_seguro mask_moeda" autocomplete="off" onblur="somar_valor_insert_produto();"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Desconto</label>
                                                <input type="text" class="form-control itens_nfe_desconto mask_moeda" autocomplete="off" onblur="somar_valor_insert_produto();"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Despesas</label>
                                                <input type="text" class="form-control itens_nfe_despesas mask_moeda" autocomplete="off" onblur="somar_valor_insert_produto();"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>CFOP</label>
                                                <input type="text" class="form-control itens_nfe_cfop" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-1">
                                                <label>.</label><br />
                                                <button class="btn btn-blue" type="button" onclick="insert_produto_nfe();">OK</button>
                                            </div>
                                        </div>
                                        <div id="load_produto_nfe_grid"></div>
                                    </div>
                                    <div class="tab-pane" id="tab4">
                                        <div class="row">
                                            <div class="form-group col-lg-2">
                                                <label>Total BC ICMS</label>
                                                <input type="text" name="WvBC" class="form-control" readonly=""/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Total ICMS</label>
                                                <input type="text" name="WvICMS" class="form-control" readonly=""/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Total ICMS desonerado</label>
                                                <input type="text" name="WvICMSDeson" class="form-control" readonly=""/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Total do FCP</label>
                                                <input type="text" name="WvFCP" class="form-control" readonly=""/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Total BC ICMS ST</label>
                                                <input type="text" name="WvBCST" class="form-control" readonly=""/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Total ICMS ST</label>
                                                <input type="text" name="WvST" class="form-control" readonly=""/>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-lg-2">
                                                <label>Total do FCPST</label>
                                                <input type="text" name="WvFCPST" class="form-control" readonly=""/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Total do FCPST Ret.</label>
                                                <input type="text" name="WvFCPSTRet" class="form-control" readonly=""/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Total bruto dos produtos</label>
                                                <input type="text" name="WvProd" class="form-control WvProd" readonly=""/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Total de frete</label>
                                                <input type="text" name="WvFrete" class="form-control" readonly=""/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Total de seguro</label>
                                                <input type="text" name="WvSeg" class="form-control" readonly=""/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Total de desconto</label>
                                                <input type="text" name="WvDesc" class="form-control WvDesc" readonly=""/>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-lg-2">
                                                <label>Total de II</label>
                                                <input type="text" name="WvII" class="form-control" readonly=""/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Total de IPI</label>
                                                <input type="text" name="WvIPI" class="form-control" readonly=""/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Total de IPI Devolução</label>
                                                <input type="text" name="WvIPIDevol" class="form-control" readonly=""/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Total de PIS</label>
                                                <input type="text" name="WvPIS" class="form-control" readonly=""/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Total de COFINS</label>
                                                <input type="text" name="WvCOFINS" class="form-control" readonly=""/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Total de CBS</label>
                                                <input type="text" name="WvCBS" class="form-control" readonly=""/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Total de IBS</label>
                                                <input type="text" name="WvIBS" class="form-control" readonly=""/>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-lg-2">
                                                <label>Total Outras Despesas</label>
                                                <input type="text" name="WvOutro" class="form-control" readonly=""/>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-lg-2">
                                                <label>TOTAL DA NF</label>
                                                <input type="text" name="WvNF" class="form-control" readonly=""/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Informar retenções</label>
                                                <select class="form-control type_retencoes" name="meuRetencoes" onchange="carrega_retencoes();">
                                                    <option value="0">NÃO</option>
                                                    <option value="1">SIM</option>
                                                </select>
                                            </div>
                                            <div id="tot_retencao"></div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="tab5">
                                        <div class="row">
                                            <div class="form-group col-lg-4">
                                                <label>Modalidade frete</label>
                                                <select name="XmodFrete" class="form-control">
                                                    <option value="0">0 - Contratação do Frete por conta do Remetente (CIF)</option>
                                                    <option value="1">1 - Contratação do Frete por conta do Destinatário (FOB)</option>
                                                    <option value="2">2 - Contratação do Frete por conta de Terceiros</option>
                                                    <option value="3">3 - Transporte Próprio por conta do Remetente</option>
                                                    <option value="4">4 - Transporte Próprio por conta do Destinatário</option>
                                                    <option value="9">9 - Sem Ocorrência de Transporte</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-lg-4">
                                                <label>Nome transportador</label>
                                                <input type="text" name="XxNome" class="form-control" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>CPF/CNPJ transportador</label>
                                                <input type="text" name="XCNPJ" class="form-control" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>IE transportador</label>
                                                <input type="text" name="XIE" class="form-control" autocomplete="off"/>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-lg-4">
                                                <label>Endereço transportador</label>
                                                <input type="text" name="XxEnder" class="form-control" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>UF transportador</label>
                                                <div class="input-group">
                                                    <select name="XUF" class="form-control carrega_estado_uf"></select>
                                                    <a href="#" onclick="load_estado_uf_select();" title="Carregar Registros" class="btn input-group-addon username-check-force">
                                                        <i class="fa fa-refresh"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Município transportador</label>
                                                <input type="text" name="XxMun" class="form-control" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-4">
                                                <label>Informar retenções</label>
                                                <select class="form-control type_retencoes_transporte" name="meuRetTrans" onchange="carrega_retencoes_transporte();">
                                                    <option value="0">NÃO</option>
                                                    <option value="1">SIM</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-lg-2">
                                                <label>Placa veículo</label>
                                                <input type="text" name="Xplaca" class="form-control" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>UF veículo</label>
                                                <div class="input-group">
                                                    <select name="XvUF" class="form-control carrega_estado_uf"></select>
                                                    <a href="#" onclick="load_estado_uf_select();" title="Carregar Registros" class="btn input-group-addon username-check-force">
                                                        <i class="fa fa-refresh"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>RNTC</label>
                                                <input type="text" name="XRNTC" class="form-control" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Identificação vagão</label>
                                                <input type="text" name="Xvagao" class="form-control" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Identificação balsa</label>
                                                <input type="text" name="Xbalsa" class="form-control" autocomplete="off"/>
                                            </div>
                                        </div>
                                        <div id="tot_retencao_transporte"></div>
                                    </div>
                                    <div class="tab-pane" id="tab6">
                                        <div class="row">
                                            <div class="form-group col-lg-2">
                                                <label>Quantidade de vol.</label>
                                                <input type="text" name="XqVol" class="form-control" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Espécie dos vol.</label>
                                                <input type="text" name="Xesp" class="form-control" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Marca dos vol.</label>
                                                <input type="text" name="Xmarca" class="form-control" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Numeração dos vol.</label>
                                                <input type="text" name="XnVol" class="form-control" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Peso líquido</label>
                                                <input type="text" name="XpesoL" class="form-control" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Peso bruto</label>
                                                <input type="text" name="XpesoB" class="form-control" autocomplete="off"/>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-lg-2">
                                                <label>Númeração dos lacres</label>
                                                <input type="text" name="Xlacres" class="form-control" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Número da fatura <a href="#" onclick="buscar_info_nfe();"><i class="fa fa-search"></i></a></label>
                                                <input type="text" name="YnFat" class="form-control YnFat" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Valor original fat.</label>
                                                <input type="text" name="YvOrig" class="form-control mask_moeda YvOrig" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Valor desconto</label>
                                                <input type="text" name="YvDesc" class="form-control mask_moeda YvDesc" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Valor líquido fat.</label>
                                                <input type="text" name="YvLiq" class="form-control mask_moeda YvLiq" autocomplete="off"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="tab7">
                                        <div class="row">
                                            <div class="form-group col-lg-3">
                                                <label>Número</label>
                                                <input type="text" class="form-control YnDup" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-3">
                                                <label>Vencimento</label>
                                                <input type="date" class="form-control YdVenc" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-3">
                                                <label>Valor</label>
                                                <input type="text" class="form-control mask_moeda YvDup" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-1">
                                                <label>.</label><br />
                                                <button class="btn btn-blue" type="button" onclick="insert_duplicata_nfe();">OK</button>
                                            </div>
                                        </div>
                                        <div id="load_duplicada_nfe_grid"></div>
                                    </div>
                                    <div class="tab-pane" id="tab8">
                                        <div class="row">
                                            <div class="form-group col-lg-6">
                                                <label>Informações complementares</label>
                                                <textarea name="ZinfCpl" class="form-control" rows="5" cols=""></textarea>
                                            </div>
                                            <div class="form-group col-lg-6">
                                                <label>Informações para o fisco</label>
                                                <textarea name="ZinfAdFisco" class="form-control" rows="5" cols=""></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-lg-12" align="right">
                                        <button class="btn btn-primary">GRAVAR</button>
                                        <a href="javascript::" onclick="carrega_pagina('nfe', 'index.php');" class="btn btn-danger">VOLTAR</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="_modal_new_num_nfe" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel">Mudar Número NFe</h4>
            </div>
            <!-- /.modal-header -->
            <div class="modal-body">
                <div class="row">
                    <div class="form-group col-lg-12">
                        <label>Número escolhido</label>
                        <input type="number" class="form-control mudar_num_nfe_codigo" autocomplete="off"/>
                    </div>
                </div>
            </div>
            <!-- /.modal-body -->
            <div class="modal-footer">
                <a href="javascript::" onclick="update_modal_mudar_num_nfe();" class="btn btn-success" data-dismiss="modal">MUDAR</a>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<div id="_modal_prod_nfe" class="modal" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel">Produto NFe</h4>
            </div>
            <!-- /.modal-header -->
            <div class="modal-body">
                <form class="wc_form_produto_nfe" action="" method="POST">
                    <fieldset>
                        <input type="hidden" name="ide" class="ide_produto_nfe_grid" value=""/>
                        <input type="hidden" class="quantidade_produto_nfe_grid" value=""/>
                        <input type="hidden" class="valor_total_produto_nfe_grid" value=""/>
                        <input type="hidden" class="valor_total_produto_ipi_nfe_grid" value=""/>
                        <input type="hidden" name="action" value="update_produto_nfe"/>
                        <div id="dados_produto_principal"></div>
                        <hr />
                        <div id="dados_produto_ncm"></div>
                        <hr />
                        <ul class="tabs tabs-inline tabs-top">
                            <li class="active">
                                <a href="#tab10" data-toggle='tab'>
                                    IPI
                                </a>
                            </li>
                            <li>
                                <a href="#tab11" data-toggle='tab'>
                                    PIS
                                </a>
                            </li>
                            <li>
                                <a href="#tab12" data-toggle='tab'>
                                    COFINS
                                </a>
                            </li>
                            <li>
                                <a href="#tab13" data-toggle='tab'>
                                    ICMS
                                </a>
                            </li>
                            <li>
                                <a href="#tab14" data-toggle='tab'>
                                    CBS
                                </a>
                            </li>
                            <li>
                                <a href="#tab15" data-toggle='tab'>
                                    IBS
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content padding tab-content-inline tab-content-bottom">
                            <div class="tab-pane active" id="tab10">
                                <div class="row">
                                    <div class="form-group col-lg-12">
                                        <label>Situação Tributária</label>
                                        <div class="input-group">
                                            <select name="OCST" class="form-control carrega_ipi" onchange="carrega_ipist();"></select>
                                            <a href="#" onclick="load_ipi_select();" title="Carregar Registros" class="btn input-group-addon username-check-force">
                                                <i class="fa fa-refresh"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div id="load_cst_ipi"></div>
                            </div>
                            <div class="tab-pane" id="tab11">
                                <div class="row">
                                    <div class="form-group col-lg-12">
                                        <label>Situação Tributária</label>
                                        <div class="input-group">
                                            <select name="QCST" class="form-control carrega_pis" onchange="carrega_pisst();"></select>
                                            <a href="#" onclick="load_pis_select();" title="Carregar Registros" class="btn input-group-addon username-check-force">
                                                <i class="fa fa-refresh"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div id="load_cst_pis"></div>
                            </div>
                            <div class="tab-pane" id="tab12">
                                <div class="row">
                                    <div class="form-group col-lg-12">
                                        <label>Situação Tributária</label>
                                        <div class="input-group">
                                            <select name="SCST" class="form-control carrega_cofins" onchange="carrega_cofinsst();"></select>
                                            <a href="#" onclick="load_cofins_select();" title="Carregar Registros" class="btn input-group-addon username-check-force">
                                                <i class="fa fa-refresh"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div id="load_cst_cofins"></div>
                            </div>
                            <div class="tab-pane" id="tab13">
                                <div class="row">
                                    <div class="form-group col-lg-12">
                                        <label>Situação Tributária</label>
                                        <div class="input-group">
                                            <select name="NCST" class="form-control carrega_icms" onchange="carrega_icmsst();"></select>
                                            <a href="#" onclick="load_icms_select();" title="Carregar Registros" class="btn input-group-addon username-check-force">
                                                <i class="fa fa-refresh"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div id="load_cst_icms"></div>
                            </div>
                            <div class="tab-pane" id="tab14">
                                <div class="row">
                                    <div class="form-group col-lg-12">
                                        <label>Situação Tributária</label>
                                        <div class="input-group">
                                            <select name="CCST" class="form-control carrega_cbs" onchange="carrega_cbsst();"></select>
                                            <a href="#" onclick="load_cbs_select();" title="Carregar Registros" class="btn input-group-addon username-check-force">
                                                <i class="fa fa-refresh"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div id="load_cst_cbs"></div>
                            </div>
                            <div class="tab-pane" id="tab15">
                                <div class="row">
                                    <div class="form-group col-lg-12">
                                        <label>Situação Tributária</label>
                                        <div class="input-group">
                                            <select name="ICST" class="form-control carrega_ibs" onchange="carrega_ibsst();"></select>
                                            <a href="#" onclick="load_ibs_select();" title="Carregar Registros" class="btn input-group-addon username-check-force">
                                                <i class="fa fa-refresh"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div id="load_cst_ibs"></div>
                            </div>
                        </div>
                        <hr />
                        <div class="row">
                            <div class="form-group col-lg-12">
                                <label>Produto Específico</label>
                                <select name="meuUsarProdEspec" class="form-control carrega_prod_esp" onchange="carrega_prod_esp();">
                                    <option value="0">Não desejo usar</option>
                                    <option value="1">Veículos novos</option>
                                    <option value="2">Combustíveis</option>
                                    <option value="3">Medicamentos</option>
                                    <option value="4">Armamentos</option>
                                    <option value="5">Papel imune</option>
                                </select>
                            </div>
                        </div>
                        <div id="load_produto_especifico"></div>
                        <div class="row">
                            <div class="form-group col-lg-12" align="right">
                                <button class="btn btn-primary">GRAVAR</button>
                            </div>
                        </div>
                    </fieldset>
                </form>
            </div>
            <!-- /.modal-body -->
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<script>
    $('.wc_form').submit(function () {
        var Form = $(this);
        var Data = Form.serialize();

        $.ajax({
            url: "_controller/NFe.ajax.php",
            data: Data,
            type: 'POST',
            dataType: 'json',
            beforeSend: load_in(),
            success: function (data) {
                if(data.type === 'error'){
                    notify(data.title, data.msg);
                }else{
                    notify(data.title, data.msg);
                    $('.wc_form')[0].reset();
                    carrega_pagina('nfe', 'index.php');
                }
                load_out();
            }
        });
        return false;
    });
    function open_modal_mudar_num_nfe(){
        $("#_modal_new_num_nfe").modal('show');
    }
    function update_modal_mudar_num_nfe(){
        var num_escolhido = $(".mudar_num_nfe_codigo").val();
        $(".BnNF").val(num_escolhido);
    }
    $(function(){
        load_cfop();
        load_estado_uf_select();
    });
    function carrega_nota_referenciada() {
        var type_ref = $(".possui_ref").val();
        if(type_ref === '1'){
            var arquivo = '_type.php';
        }else{
            var arquivo = 'erro.php';
        }
        $.ajax({
            url: '_view/nfe/_ref/' + arquivo + '',
            type: 'POST',
            beforeSend: load_in(),
            success: function (html) {
                $('#nf_referenciada').html(html);
                $('#nf_referenciada_itens').html('');
                load_out();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                load_out();
                notify('Erro', 'Houve uma falha de comunicação.');
            }
        });
        return false;
    }
    function carrega_endereco_diff() {
        var type_end_diff = $(".type_end_diff").val();
        if(type_end_diff === '1'){
            var arquivo = '_entrega.php';
        }else{
            var arquivo = 'erro.php';
        }
        $.ajax({
            url: '_view/nfe/_dest/' + arquivo + '',
            type: 'POST',
            beforeSend: load_in(),
            success: function (html) {
                $('#dest_endereco_dif').html(html);
                load_out();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                load_out();
                notify('Erro', 'Houve uma falha de comunicação.');
            }
        });
        return false;
    }
    function carrega_endereco_retirada() {
        var type_end_retirada = $(".type_end_retirada").val();
        if(type_end_retirada === '1'){
            var arquivo = '_retirada.php';
        }else{
            var arquivo = 'erro.php';
        }
        $.ajax({
            url: '_view/nfe/_dest/' + arquivo + '',
            type: 'POST',
            beforeSend: load_in(),
            success: function (html) {
                $('#dest_endereco_retirada').html(html);
                load_out();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                load_out();
                notify('Erro', 'Houve uma falha de comunicação.');
            }
        });
        return false;
    }
    function carrega_retencoes() {
        var type_retencoes = $(".type_retencoes").val();
        if(type_retencoes === '1'){
            var arquivo = '_ret.php';
        }else{
            var arquivo = 'erro.php';
        }
        $.ajax({
            url: '_view/nfe/_ret/' + arquivo + '',
            type: 'POST',
            beforeSend: load_in(),
            success: function (html) {
                $('#tot_retencao').html(html);
                load_out();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                load_out();
                notify('Erro', 'Houve uma falha de comunicação.');
            }
        });
        return false;
    }
    function carrega_retencoes_transporte() {
        var type_retencoes = $(".type_retencoes_transporte").val();
        if(type_retencoes === '1'){
            var arquivo = '_ret.php';
        }else{
            var arquivo = 'erro.php';
        }
        $.ajax({
            url: '_view/nfe/_ret_transporte/' + arquivo + '',
            type: 'POST',
            beforeSend: load_in(),
            success: function (html) {
                $('#tot_retencao_transporte').html(html);
                load_out();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                load_out();
                notify('Erro', 'Houve uma falha de comunicação.');
            }
        });
        return false;
    }
    function load_cep(){
        $(".cep_bairro").val("");
        $(".cep_cidade").val("");
        $(".cep_cidade_ibge").val("");
        $(".cep_endereco").val("");
        $(".cep_uf").val("");
        
        var cep = $(".cep").val().replace(/\D/g, '');
        if (cep !== "") {
            var validacep = /^[0-9]{8}$/;
            
            if(validacep.test(cep)) {
                $(".cep_bairro").val("...");
                $(".cep_cidade").val("...");
                $(".cep_cidade_ibge").val("...");
                $(".cep_endereco").val("...");
                $(".cep_uf").val("...");
                
                $.getJSON("https://viacep.com.br/ws/"+ cep +"/json/?callback=?", function(dados) {
                    if (!("erro" in dados)) {
                        //Atualiza os campos com os valores da consulta.
                        $(".cep_endereco").val(dados.logradouro);
                        $(".cep_bairro").val(dados.bairro);
                        $(".cep_cidade").val(dados.localidade);
                        $(".cep_uf").val(dados.uf);
                        $(".cep_cidade_ibge").val(dados.ibge);
                    }else {
                        notify('Opps', 'Cep não encontrado!');
                    }
                });
            }else{
                notify('Opps', 'Cep incorreto!');
            }
        }else{
            notify('Opps', 'Cep não pode ser vazio!');
        }
    }
    $(function(){
        $( ".autocomplete_contato" ).autocomplete({
            source: "_controller/AutoComplete.ajax.php?action=load_contato",
            minLength: 2,
            focus: function(event, ui) {
                event.preventDefault();
            },
            select: function( event, ui ) {
                $(".autocomplete_id_contato").val(ui.item.value);
                $(".autocomplete_contato").val(ui.item.label);
                
                carrega_contato();
                event.preventDefault();
            }
        });
        $( ".autocomplete_produto" ).autocomplete({
            source: "_controller/AutoComplete.ajax.php?action=load_produto",
            minLength: 2,
            focus: function(event, ui) {
                event.preventDefault();
            },
            select: function( event, ui ) {
                $(".autocomplete_id_produto").val(ui.item.value);
                $(".autocomplete_produto").val(ui.item.label);
                
                $(".itens_nfe_valor_unitario").val(ui.item.valor_produto);
                event.preventDefault();
            }
        });
        load_ipi_select();
        load_pis_select();
        load_cofins_select();
        load_icms_select();
        load_cbs_select();
        load_ibs_select();
        
        load_nfe();
    });
    function somar_valor_insert_produto(){
        var valor_unitario = $(".itens_nfe_valor_unitario").val();
        var quantidade = $(".itens_nfe_quantidade").val();
        var frete = $(".itens_nfe_frete").val();
        var seguro = $(".itens_nfe_seguro").val();
        var desconto = $(".itens_nfe_desconto").val();
        var despesa = $(".itens_nfe_despesas").val();
        var valor_total = Number(valor_unitario) * Number(quantidade) + Number(frete) + Number(seguro) + Number(despesa) - Number(desconto);
        $(".itens_nfe_valor_total").val(format_moeda(valor_total, ""));
    }
    function insert_produto_nfe() {
        var id_produto = $(".autocomplete_id_produto").val();
        var descricao_produto = $(".autocomplete_produto").val();
        var valor_unitario_produto = $(".itens_nfe_valor_unitario").val();
        var quantidade_produto = $(".itens_nfe_quantidade").val();
        var valor_total_produto = $(".itens_nfe_valor_total").val();
        var frete_produto = $(".itens_nfe_frete").val();
        var seguro_produto = $(".itens_nfe_seguro").val();
        var desconto_produto = $(".itens_nfe_desconto").val();
        var despesa_produto = $(".itens_nfe_despesas").val();
        var cfop_produto = $(".itens_nfe_cfop").val();
        var Data = "&action=insert_produto&id_produto="+id_produto+"&descricao="+descricao_produto+"&valor_unitario="+valor_unitario_produto+"&quantidade="+quantidade_produto+"&valor_total="+valor_total_produto+"&frete="+frete_produto+"&seguro="+seguro_produto+"&desconto="+desconto_produto+"&despesa="+despesa_produto+"&cfop="+cfop_produto;
        if(id_produto){
            $.ajax({
                url: "_controller/NFe.ajax.php",
                data: Data,
                type: 'POST',
                beforeSend: load_in(),
                dataType: 'json',
                success: function (data) {
                    if(data.type === 'error'){
                        notify(data.title, data.msg);
                    }else{
                        notify(data.title, data.msg);
                        load_produto_grid();
                        limpar_campos_produto_nfe();
                    }
                    load_out();
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    load_out();
                    notify('Erro', 'Houve uma falha de comunicação.');
                }
            });
        }
        return false;
    }
    function load_produto_grid() {
        var Data = "&action=load_produto_nfe_grid";
        $.ajax({
            url: "_controller/Load.ajax.php",
            data: Data,
            type: 'POST',
            beforeSend: load_in(),
            success: function (data) {
                $("#load_produto_nfe_grid").html(data);
                icms_tot();
                load_out();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                load_out();
                notify('Erro', 'Houve uma falha de comunicação.');
            }
        });
        return false;
    }
    function delete_produto_nfe_grid(id_produto_nfe_grid) {
        var Data = "&action=delete_produto_nfe_grid&id_produto="+id_produto_nfe_grid;
        if(id_produto_nfe_grid){
            $.ajax({
                url: "_controller/NFe.ajax.php",
                data: Data,
                type: 'POST',
                beforeSend: load_in(),
                dataType: 'json',
                success: function (data) {
                    if(data.type === 'error'){
                        notify(data.title, data.msg);
                    }else{
                        notify(data.title, data.msg);
                        load_produto_grid();
                    }
                    load_out();
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    load_out();
                    notify('Erro', 'Houve uma falha de comunicação.');
                }
            });
        }
        return false;
    }
    function insert_duplicata_nfe() {
        var YnDup = $(".YnDup").val();
        var YdVenc = $(".YdVenc").val();
        var YvDup = $(".YvDup").val();
        var Data = "&action=insert_duplicata&YnDup="+YnDup+"&YdVenc="+YdVenc+"&YvDup="+YvDup;
        if(YnDup){
            $.ajax({
                url: "_controller/NFe.ajax.php",
                data: Data,
                type: 'POST',
                beforeSend: load_in(),
                dataType: 'json',
                success: function (data) {
                    if(data.type === 'error'){
                        notify(data.title, data.msg);
                    }else{
                        notify(data.title, data.msg);
                        load_duplicata_grid();
                    }
                    load_out();
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    load_out();
                    notify('Erro', 'Houve uma falha de comunicação.');
                }
            });
        }
        return false;
    }
    function load_duplicata_grid() {
        var Data = "&action=load_duplicata_nfe_grid";
        $.ajax({
            url: "_controller/Load.ajax.php",
            data: Data,
            type: 'POST',
            beforeSend: load_in(),
            success: function (data) {
                $("#load_duplicada_nfe_grid").html(data);
                load_out();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                load_out();
                notify('Erro', 'Houve uma falha de comunicação.');
            }
        });
        return false;
    }
    function delete_duplicata_nfe_grid(id_duplicata_nfe_grid) {
        var Data = "&action=delete_duplicata_nfe_grid&id_duplicata="+id_duplicata_nfe_grid;
        if(id_duplicata_nfe_grid){
            $.ajax({
                url: "_controller/NFe.ajax.php",
                data: Data,
                type: 'POST',
                beforeSend: load_in(),
                dataType: 'json',
                success: function (data) {
                    if(data.type === 'error'){
                        notify(data.title, data.msg);
                    }else{
                        notify(data.title, data.msg);
                        load_duplicata_grid();
                    }
                    load_out();
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    load_out();
                    notify('Erro', 'Houve uma falha de comunicação.');
                }
            });
        }
        return false;
    }
    function limpar_campos_produto_nfe(){
        $(".autocomplete_id_produto").val('');
         $(".autocomplete_produto").val('');
        $(".itens_nfe_valor_unitario").val('');
        $(".itens_nfe_quantidade").val('1.000');
        $(".itens_nfe_valor_total").val('');
        $(".itens_nfe_frete").val('');
        $(".itens_nfe_seguro").val('');
        $(".itens_nfe_desconto").val('');
        $(".itens_nfe_despesas").val('');
        $(".itens_nfe_cfop").val('');
    }
    function load_produto_nfe_grid_id(id_produto){
        var Data = "&action=select_produto_nfe_id&ide="+id_produto;
        $.ajax({
            url: "_controller/NFe.ajax.php",
            data: Data,
            type: 'POST',
            dataType: 'json',
            beforeSend: load_in(),
            success: function (data) {
                if(data.type === 'ok'){
                    var Form = $(".wc_form_produto_nfe");
                    
                    $.each(data.info, function (key, value) {
                        Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                    });
                    
                    //CARREGA PRINCIPAL
                    var arquivo = '_principal.php';
                    $.ajax({
                        url: '_view/nfe/_produto/' + arquivo + '',
                        type: 'POST',
                        beforeSend: load_in(),
                        success: function (html) {
                            $('#dados_produto_principal').html(html);
                            $.each(data.info, function (key, value) {
                                Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                                if(key === 'IqCom'){
                                    $(".quantidade_produto_nfe_grid").val(value);
                                }
                                if(key === 'IvProd'){
                                    $(".valor_total_produto_nfe_grid").val(value);
                                }
                                if(key === 'OvIPI'){
                                    $(".valor_total_produto_ipi_nfe_grid").val(value);
                                }
                            });
                            load_out();
                        },
                        error: function (jqXHR, textStatus, errorThrown) {
                            load_out();
                            notify('Erro', 'Houve uma falha de comunicação.');
                        }
                    });
                    
                    //FIM CARREGA PRINCIPAL
                    
                    //CARREGA NCM
                    
                    var arquivo = '_ncm.php';
                    $.ajax({
                        url: '_view/nfe/_produto/' + arquivo + '',
                        type: 'POST',
                        beforeSend: load_in(),
                        success: function (html) {
                            $('#dados_produto_ncm').html(html);
                            $.each(data.info, function (key, value) {
                                Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                            });
                            load_out();
                        },
                        error: function (jqXHR, textStatus, errorThrown) {
                            load_out();
                            notify('Erro', 'Houve uma falha de comunicação.');
                        }
                    });
                    
                    //FIM CARREGA NCM
                    
                    //CARREGA IPI
                    var st_ipi = $(".carrega_ipi").val();
                    if(st_ipi === '00' || st_ipi === '49' || st_ipi === '50' || st_ipi === '99'){
                        var arquivo = '_00_49_50_99.php';
                    }else if(st_ipi === '01' || st_ipi === '02' || st_ipi === '03' || st_ipi === '04' || st_ipi === '05' || st_ipi === '51' || st_ipi === '52' || st_ipi === '53' || st_ipi === '54' || st_ipi === '55'){
                        var arquivo = '_01_02_03_04_05_51_52_53_54_55.php';
                    }else{
                        var arquivo = 'erro.php';
                    }
                    $.ajax({
                        url: '_view/nfe/_ipi/' + arquivo + '',
                        type: 'POST',
                        beforeSend: load_in(),
                        success: function (html) {
                            $('#load_cst_ipi').html(html);
                            if(data.info.OTipoCalc === '1'){
                                var arquivo_tipo_calc = '_perc.php';
                            }else if(data.info.OTipoCalc === '2'){
                                var arquivo_tipo_calc = '_valor.php';
                            }
                            $.post('_view/nfe/_ipi/_tipo_calc/'+arquivo_tipo_calc+'', function (html) {
                                $('#load_cst_ipi_tipo_calc').html(html);
                                $.each(data.info, function (key, value) {
                                    Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                                });
                            });
                            load_out();
                        },
                        error: function (jqXHR, textStatus, errorThrown) {
                            load_out();
                            notify('Erro', 'Houve uma falha de comunicação.');
                        }
                    });
                    //FIM CARREGA IPI
                    
                    //CARREGA PIS
                    
                    var st_pis = $(".carrega_pis").val();
                    if(st_pis === '01' || st_pis === '02'){
                        var arquivo_pis = '_01_02.php';
                    }else if(st_pis === '03'){
                        var arquivo_pis = '_03.php';
                    }else if(st_pis === '99'){
                        var arquivo_pis = '_99.php';
                    }else if(st_pis === ''){
                        var arquivo_pis = 'erro.php';
                    }else{
                        var arquivo_pis = '_04_06_ 07_08_09_49_50_51_52_53_54_55_56_60_61_62_63_64_65_66_67_70_71_72_73_74_75_98.php';
                    }
                    $.post('_view/nfe/_pis/'+arquivo_pis+'', function (html) {
                        $('#load_cst_pis').html(html);
                        var tipo_calc_pis_st = data.info.RTipoCalc;
                        if(tipo_calc_pis_st === '0'){
                            var arquivo_tipo_calc_st = 'erro.php';
                        }else if(tipo_calc_pis_st === '1'){
                            var arquivo_tipo_calc_st = '_perc.php';
                        }else{
                            var arquivo_tipo_calc_st = '_valor.php';
                        }
                        $.post('_view/nfe/_pis/_tipo_calc/'+arquivo_tipo_calc_st+'', function (html) {
                            $('#load_cst_pis_tipo_calc').html(html);
                            $.each(data.info, function (key, value) {
                                Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                            });
                        });
                        
                        var tipo_calc_pis = data.info.QTipoCalc;
                        if(tipo_calc_pis === '1'){
                            var arquivo_tipo_calc = '_perc.php';
                        }else if(tipo_calc_pis === '2'){
                            var arquivo_tipo_calc = '_valor.php';
                        }
                        $.post('_view/nfe/_pis/_tipo_calc_st/'+arquivo_tipo_calc+'', function (html) {
                            $('#load_cst_pis_tipo_calc_st').html(html);
                            $.each(data.info, function (key, value) {
                                Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                            });
                        });
                        $.each(data.info, function (key, value) {
                            Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                        });
                    });
                    
                    //FIM CARREGA PIS
                    
                    //CARREGA COFINS
                    
                    $(".carrega_cofins").val(data.info.SCST);
                    var st_cofins = $(".carrega_cofins").val();
                    if(st_cofins === '01' || st_cofins === '02'){
                        var arquivo_cofins = '_01_02.php';
                    }else if(st_cofins === '03'){
                        var arquivo_cofins = '_03.php';
                    }else if(st_cofins === '99'){
                        var arquivo_cofins = '_99.php';
                    }else if(st_cofins === ''){
                        var arquivo_cofins = 'erro.php';
                    }else{
                        var arquivo_cofins = '_04_06_ 07_08_09_49_50_51_52_53_54_55_56_60_61_62_63_64_65_66_67_70_71_72_73_74_75_98.php';
                    }
                    $.post('_view/nfe/_cofins/'+arquivo_cofins+'', function (html) {
                        $('#load_cst_cofins').html(html);
                        var tipo_calc_cofins_st = data.info.TTipoCalc;
                        if(tipo_calc_cofins_st === '0'){
                            var arquivo_tipo_calc_st = 'erro.php';
                        }else if(tipo_calc_cofins_st === '1'){
                            var arquivo_tipo_calc_st = '_perc.php';
                        }else{
                            var arquivo_tipo_calc_st = '_valor.php';
                        }
                        $.post('_view/nfe/_cofins/_tipo_calc/'+arquivo_tipo_calc_st+'', function (html) {
                            $('#load_cst_cofins_tipo_calc').html(html);
                            $.each(data.info, function (key, value) {
                                Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                            });
                        });
                        
                        var tipo_calc_cofins = data.info.STipoCalc;
                        if(tipo_calc_cofins === '1'){
                            var arquivo_tipo_calc = '_perc.php';
                        }else if(tipo_calc_cofins === '2'){
                            var arquivo_tipo_calc = '_valor.php';
                        }
                        $.post('_view/nfe/_cofins/_tipo_calc_st/'+arquivo_tipo_calc+'', function (html) {
                            $('#load_cst_cofins_tipo_calc_st').html(html);
                            $.each(data.info, function (key, value) {
                                Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                            });
                        });
                        $.each(data.info, function (key, value) {
                            Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                        });
                    });
                    
                    //FIM CARREGA COFINS
                    //
                    //CARREGA ICMS
                    var st_icms= $(".carrega_icms").val();
                    if(st_icms === '00'){
                        var arquivo = '_00.php';
                    }else if(st_icms === '10'){
                        var arquivo = '_10.php';
                    }else if(st_icms === '20'){
                        var arquivo = '_20.php';
                    }else if(st_icms === '30'){
                        var arquivo = '_30.php';
                    }else if(st_icms === '40' || st_icms === '41' || st_icms === '50'){
                        var arquivo = '_40_41_50.php';
                    }else if(st_icms === '51'){
                        var arquivo = '_51.php';
                    }else if(st_icms === '60' || st_icms === '500' || st_icms === '41ST'){
                        var arquivo = '_60_41ST_500.php';
                    }else if(st_icms === '102' || st_icms === '103' || st_icms === '300' || st_icms === '400'){
                        var arquivo = '_102_103_300_400.php';
                    }else if(st_icms === '70'){
                        var arquivo = '_70.php';
                    }else if(st_icms === '90'){
                        var arquivo = '_90.php';
                    }else if(st_icms === '10Part' || st_icms === '90Part'){
                        var arquivo = '_10Part_90Part.php';
                    }else if(st_icms === '101'){
                        var arquivo = '_101.php';
                    }else if(st_icms === '201'){
                        var arquivo = '_201.php';
                    }else if(st_icms === '202' || st_icms === '203'){
                        var arquivo = '_202_203.php';
                    }else if(st_icms === '900'){
                        var arquivo = '_900.php';
                    }else{
                        var arquivo = 'erro.php';
                    }
                    $.ajax({
                        url: '_view/nfe/_icms/' + arquivo + '',
                        type: 'POST',
                        beforeSend: load_in(),
                        success: function (html) {
                            $('#load_cst_icms').html(html);
                            $.each(data.info, function (key, value) {
                                Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                            });
                            load_out();
                        },
                        error: function (jqXHR, textStatus, errorThrown) {
                            load_out();
                            notify('Erro', 'Houve uma falha de comunicação.');
                        }
                    });
                    //FIM ICMS
                    
                    //CARREGA CBS
                    $(".carrega_cbs").val(data.info.CCST);
                    var st_cbs = $(".carrega_cbs").val();
                    if(st_cbs === '01' || st_cbs === '02'){
                        var arquivo_cbs = '_01_02.php';
                    }else if(st_cbs === '03'){
                        var arquivo_cbs = '_03.php';
                    }else if(st_cbs === '99'){
                        var arquivo_cbs = '_99.php';
                    }else if(st_cbs === ''){
                        var arquivo_cbs = 'erro.php';
                    }else{
                        var arquivo_cbs = '_04_06_ 07_08_09_49_50_51_52_53_54_55_56_60_61_62_63_64_65_66_67_70_71_72_73_74_75_98.php';
                    }
                    $.post('_view/nfe/_cbs/'+arquivo_cbs+'', function (html) {
                        $('#load_cst_cbs').html(html);
                        var tipo_calc_cbs = data.info.CTipoCalc;
                        if(tipo_calc_cbs === '1'){
                            var arquivo_tipo_calc = '_perc.php';
                        }else if(tipo_calc_cbs === '2'){
                            var arquivo_tipo_calc = '_valor.php';
                        }
                        if(tipo_calc_cbs){
                            $.post('_view/nfe/_cbs/_tipo_calc/'+arquivo_tipo_calc+'', function (html) {
                                $('#load_cst_cbs_tipo_calc').html(html);
                                $.each(data.info, function (key, value) {
                                    Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                                });
                            });
                        }
                        $.each(data.info, function (key, value) {
                            Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                        });
                    });
                    //FIM CARREGA CBS
                    
                    //CARREGA IBS
                    $(".carrega_ibs").val(data.info.ICST);
                    var st_ibs = $(".carrega_ibs").val();
                    if(st_ibs === '01' || st_ibs === '02'){
                        var arquivo_ibs = '_01_02.php';
                    }else if(st_ibs === '03'){
                        var arquivo_ibs = '_03.php';
                    }else if(st_ibs === '99'){
                        var arquivo_ibs = '_99.php';
                    }else if(st_ibs === ''){
                        var arquivo_ibs = 'erro.php';
                    }else{
                        var arquivo_ibs = '_04_06_ 07_08_09_49_50_51_52_53_54_55_56_60_61_62_63_64_65_66_67_70_71_72_73_74_75_98.php';
                    }
                    $.post('_view/nfe/_ibs/'+arquivo_ibs+'', function (html) {
                        $('#load_cst_ibs').html(html);
                        var tipo_calc_ibs = data.info.ITipoCalc;
                        if(tipo_calc_ibs === '1'){
                            var arquivo_tipo_calc = '_perc.php';
                        }else if(tipo_calc_ibs === '2'){
                            var arquivo_tipo_calc = '_valor.php';
                        }
                        if(tipo_calc_ibs){
                            $.post('_view/nfe/_ibs/_tipo_calc/'+arquivo_tipo_calc+'', function (html) {
                                $('#load_cst_ibs_tipo_calc').html(html);
                                $.each(data.info, function (key, value) {
                                    Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                                });
                            });
                        }
                        $.each(data.info, function (key, value) {
                            Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                        });
                    });
                    //FIM CARREGA IBS
                    
                    //CARREGA PRODUTO ESPECIFICO
                    
                    var tag_prod_esp = $(".carrega_prod_esp").val();
                    if(tag_prod_esp === '1'){
                        var arquivo = '_veiculo.php';
                    }else if(tag_prod_esp === '2'){
                        var arquivo = '_combustivel.php';
                    }else if(tag_prod_esp === '3'){
                        var arquivo = '_medicamento.php';
                    }else if(tag_prod_esp === '4'){
                        var arquivo = '_armamento.php';
                    }else if(tag_prod_esp === '5'){
                        var arquivo = '_recopi.php';
                    }else{
                        var arquivo = 'erro.php';
                    }
                    $.ajax({
                        url: '_view/nfe/prod_esp/' + arquivo + '',
                        type: 'POST',
                        beforeSend: load_in(),
                        success: function (html) {
                            $('#load_produto_especifico').html(html);
                            $.each(data.info, function (key, value) {
                                Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                            });
                            load_out();
                        },
                        error: function (jqXHR, textStatus, errorThrown) {
                            load_out();
                            notify('Erro', 'Houve uma falha de comunicação.');
                        }
                    });
                    
                    //FIM PRODUTO ESPECIFICO
                }else{
                    notify(data.title, data.msg);
                }
                load_out();
            }
        });
        return false;
    }
    function open_modal_produto_nfe(id_produto){
        $("#_modal_prod_nfe").modal('show');
        load_produto_nfe_grid_id(id_produto);
        $(".ide_produto_nfe_grid").val(id_produto);
    }
    $('.wc_form_produto_nfe').submit(function () {
        var Form = $(this);
        var Data = Form.serialize();

        $.ajax({
            url: "_controller/NFe.ajax.php",
            data: Data,
            type: 'POST',
            dataType: 'json',
            beforeSend: load_in(),
            success: function (data) {
                if(data.type === 'error'){
                    notify(data.title, data.msg);
                }else{
                    notify(data.title, data.msg);
                    $("#_modal_prod_nfe").modal('hide');
                    load_produto_grid();
                }
                load_out();
            }
        });
        return false;
    });
    function carrega_ipist() {
        var st_ipi = $(".carrega_ipi").val();
        if(st_ipi === '00' || st_ipi === '49' || st_ipi === '50' || st_ipi === '99'){
            var arquivo = '_00_49_50_99.php';
        }else if(st_ipi === '01' || st_ipi === '02' || st_ipi === '03' || st_ipi === '04' || st_ipi === '05' || st_ipi === '51' || st_ipi === '52' || st_ipi === '53' || st_ipi === '54' || st_ipi === '55'){
            var arquivo = '_01_02_03_04_05_51_52_53_54_55.php';
        }else{
            var arquivo = 'erro.php';
        }
        $.ajax({
            url: '_view/nfe/_ipi/' + arquivo + '',
            type: 'POST',
            beforeSend: load_in(),
            success: function (html) {
                $('#load_cst_ipi').html(html);
                load_out();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                load_out();
                notify('Erro', 'Houve uma falha de comunicação.');
            }
        });
        return false;
    }
    function carrega_pisst() {
        var st_pis = $(".carrega_pis").val();
        if(st_pis === '01' || st_pis === '02'){
            var arquivo = '_01_02.php';
        }else if(st_pis === '03'){
            var arquivo = '_03.php';
        }else if(st_pis === '99'){
            var arquivo = '_99.php';
        }else if(st_pis === ''){
            var arquivo = 'erro.php';
        }else{
            var arquivo = '_04_06_ 07_08_09_49_50_51_52_53_54_55_56_60_61_62_63_64_65_66_67_70_71_72_73_74_75_98.php';
        }
        $.ajax({
            url: '_view/nfe/_pis/' + arquivo + '',
            type: 'POST',
            beforeSend: load_in(),
            success: function (html) {
                $('#load_cst_pis').html(html);
                load_out();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                load_out();
                notify('Erro', 'Houve uma falha de comunicação.');
            }
        });
        return false;
    }
    function carrega_cofinsst() {
        var st_cofins = $(".carrega_cofins").val();
        if(st_cofins === '01' || st_cofins === '02'){
            var arquivo = '_01_02.php';
        }else if(st_cofins === '03'){
            var arquivo = '_03.php';
        }else if(st_cofins === '99'){
            var arquivo = '_99.php';
        }else if(st_cofins === ''){
            var arquivo = 'erro.php';
        }else{
            var arquivo = '_04_06_ 07_08_09_49_50_51_52_53_54_55_56_60_61_62_63_64_65_66_67_70_71_72_73_74_75_98.php';
        }
        $.ajax({
            url: '_view/nfe/_cofins/' + arquivo + '',
            type: 'POST',
            beforeSend: load_in(),
            success: function (html) {
                $('#load_cst_cofins').html(html);
                load_out();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                load_out();
                notify('Erro', 'Houve uma falha de comunicação.');
            }
        });
        return false;
    }
    function carrega_icmsst() {
        var st_icms= $(".carrega_icms").val();
        if(st_icms === '00'){
            var arquivo = '_00.php';
        }else if(st_icms === '10'){
            var arquivo = '_10.php';
        }else if(st_icms === '20'){
            var arquivo = '_20.php';
        }else if(st_icms === '30'){
            var arquivo = '_30.php';
        }else if(st_icms === '40' || st_icms === '41' || st_icms === '50'){
            var arquivo = '_40_41_50.php';
        }else if(st_icms === '51'){
            var arquivo = '_51.php';
        }else if(st_icms === '60' || st_icms === '500' || st_icms === '41ST'){
            var arquivo = '_60_41ST_500.php';
        }else if(st_icms === '102' || st_icms === '103' || st_icms === '300' || st_icms === '400'){
            var arquivo = '_102_103_300_400.php';
        }else if(st_icms === '70'){
            var arquivo = '_70.php';
        }else if(st_icms === '90'){
            var arquivo = '_90.php';
        }else if(st_icms === '10Part' || st_icms === '90Part'){
            var arquivo = '_10Part_90Part.php';
        }else if(st_icms === '101'){
            var arquivo = '_101.php';
        }else if(st_icms === '201'){
            var arquivo = '_201.php';
        }else if(st_icms === '202' || st_icms === '203'){
            var arquivo = '_202_203.php';
        }else if(st_icms === '900'){
            var arquivo = '_900.php';
        }else{
            var arquivo = 'erro.php';
        }
        $.ajax({
            url: '_view/nfe/_icms/' + arquivo + '',
            type: 'POST',
            beforeSend: load_in(),
            success: function (html) {
                $('#load_cst_icms').html(html);
                load_out();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                load_out();
                notify('Erro', 'Houve uma falha de comunicação.');
            }
        });
        return false;
    }
    function carrega_cbsst() {
        var st_cbs = $(".carrega_cbs").val();
        if(st_cbs === '01' || st_cbs === '02'){
            var arquivo = '_01_02.php';
        }else if(st_cbs === '03'){
            var arquivo = '_03.php';
        }else if(st_cbs === '99'){
            var arquivo = '_99.php';
        }else if(st_cbs === ''){
            var arquivo = 'erro.php';
        }else{
            var arquivo = '_04_06_ 07_08_09_49_50_51_52_53_54_55_56_60_61_62_63_64_65_66_67_70_71_72_73_74_75_98.php';
        }
        $.ajax({
            url: '_view/nfe/_cbs/' + arquivo + '',
            type: 'POST',
            beforeSend: load_in(),
            success: function (html) {
                $('#load_cst_cbs').html(html);
                load_out();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                load_out();
                notify('Erro', 'Houve uma falha de comunicação.');
            }
        });
        return false;
    }
    function carrega_ibsst() {
        var st_ibs = $(".carrega_ibs").val();
        if(st_ibs === '01' || st_ibs === '02'){
            var arquivo = '_01_02.php';
        }else if(st_ibs === '03'){
            var arquivo = '_03.php';
        }else if(st_ibs === '99'){
            var arquivo = '_99.php';
        }else if(st_ibs === ''){
            var arquivo = 'erro.php';
        }else{
            var arquivo = '_04_06_ 07_08_09_49_50_51_52_53_54_55_56_60_61_62_63_64_65_66_67_70_71_72_73_74_75_98.php';
        }
        $.ajax({
            url: '_view/nfe/_ibs/' + arquivo + '',
            type: 'POST',
            beforeSend: load_in(),
            success: function (html) {
                $('#load_cst_ibs').html(html);
                load_out();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                load_out();
                notify('Erro', 'Houve uma falha de comunicação.');
            }
        });
        return false;
    }
    function carrega_prod_esp() {
        var tag_prod_esp = $(".carrega_prod_esp").val();
        if(tag_prod_esp === '1'){
            var arquivo = '_veiculo.php';
        }else if(tag_prod_esp === '2'){
            var arquivo = '_combustivel.php';
        }else if(tag_prod_esp === '3'){
            var arquivo = '_medicamento.php';
        }else if(tag_prod_esp === '4'){
            var arquivo = '_armamento.php';
        }else if(tag_prod_esp === '5'){
            var arquivo = '_recopi.php';
        }else{
            var arquivo = 'erro.php';
        }
        $.ajax({
            url: '_view/nfe/prod_esp/' + arquivo + '',
            type: 'POST',
            beforeSend: load_in(),
            success: function (html) {
                $('#load_produto_especifico').html(html);
                load_out();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                load_out();
                notify('Erro', 'Houve uma falha de comunicação.');
            }
        });
        return false;
    }
    function format_moeda(n, currency) {
        return currency + "" + n.toFixed(2).replace(/./g, function(c, i, a) {
            return i > 0 && c !== "." && (a.length - i) % 3 === 0 ? "" + c : c;
        });
    }
    function icms_tot() {
        var Data = "&action=icms_tot";
        $.ajax({
            url: "_controller/NFe.ajax.php",
            data: Data,
            type: 'POST',
            beforeSend: load_in(),
            dataType: 'json',
            success: function (data) {
                var Form = $(".wc_form");
                $.each(data, function (key, value) {
                    Form.find("input[name='" + key + "']").val(format_moeda(value, ""));
                });
                load_out();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                load_out();
                notify('Erro', 'Houve uma falha de comunicação.');
            }
        });
        return false;
    }
    function buscar_info_nfe() {
        var Data = "&action=buscar_info_nfe";
        $.ajax({
            url: "_controller/NFe.ajax.php",
            data: Data,
            type: 'POST',
            beforeSend: load_in(),
            dataType: 'json',
            success: function (data) {
                var BnNF = $(".BnNF").val();
                if(BnNF === ''){
                    $(".YnFat").val(data.YnFat);
                }else{
                    $(".YnFat").val(BnNF);
                }
                var total_produtos = $(".WvProd").val();
                var total_desconto = $(".WvDesc").val();
                var total_calc = Number(total_produtos) - Number(total_desconto);
                $(".YvOrig").val(total_produtos);
                $(".YvDesc").val(total_desconto);
                $(".YvLiq").val(format_moeda(total_calc, ""));
                load_out();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                load_out();
                notify('Erro', 'Houve uma falha de comunicação.');
            }
        });
        return false;
    }
    function load_nfe(){
        var Data = "&action=select_id&ide=<?php echo $_GET['id'];?>";
        $.ajax({
            url: "_controller/NFe.ajax.php",
            data: Data,
            type: 'POST',
            dataType: 'json',
            beforeSend: load_in(),
            success: function (data) {
                if(data.type === 'ok'){
                    var Form = $(".wc_form");
                    $.each(data.info, function (key, value) {
                        Form.find("input[name='" + key + "'], select[name='" + key + "'], textarea[name='" + key + "']").val(value);
                    });
                    //INICIA ENTREGA
                    var type_end_diff = data.info.meuEndEntrega;
                    if(type_end_diff === '1'){
                        var arquivo = '_entrega.php';
                    }else{
                        var arquivo = 'erro.php';
                    }
                    $.ajax({
                        url: '_view/nfe/_dest/' + arquivo + '',
                        type: 'POST',
                        beforeSend: load_in(),
                        success: function (html) {
                            $('#dest_endereco_dif').html(html);
                            $.each(data.info, function (key, value) {
                                Form.find("input[name='" + key + "'], select[name='" + key + "'], textarea[name='" + key + "']").val(value);
                            });
                            load_out();
                        },
                        error: function (jqXHR, textStatus, errorThrown) {
                            load_out();
                            notify('Erro', 'Houve uma falha de comunicação.');
                        }
                    });
                    //FIM ENTREGA
                    
                    
                    //INICIA RETIRADA
                    
                    var type_end_retirada = data.info.meuEndRetirada;
                    if(type_end_retirada === '1'){
                        var arquivo = '_retirada.php';
                    }else{
                        var arquivo = 'erro.php';
                    }
                    $.ajax({
                        url: '_view/nfe/_dest/' + arquivo + '',
                        type: 'POST',
                        beforeSend: load_in(),
                        success: function (html) {
                            $('#dest_endereco_retirada').html(html);
                            $.each(data.info, function (key, value) {
                                Form.find("input[name='" + key + "'], select[name='" + key + "'], textarea[name='" + key + "']").val(value);
                            });
                            load_out();
                        },
                        error: function (jqXHR, textStatus, errorThrown) {
                            load_out();
                            notify('Erro', 'Houve uma falha de comunicação.');
                        }
                    });
                    
                    //FIM RETIRADA
                    
                    
                    //INICIA TYPE REFERENCIA
                    var type_ref = data.info.meuRefNF;
                    if(type_ref === '1'){
                        var arquivo = '_type.php';
                    }else{
                        var arquivo = 'erro.php';
                    }
                    $.ajax({
                        url: '_view/nfe/_ref/' + arquivo + '',
                        type: 'POST',
                        beforeSend: load_in(),
                        success: function (html) {
                            $('#nf_referenciada').html(html);
                            $.each(data.info, function (key, value) {
                                Form.find("input[name='" + key + "'], select[name='" + key + "'], textarea[name='" + key + "']").val(value);
                            });
                            //INICIA REFERENCIA
                            
                            var type_ref = data.info.meuTipoNotaRef;
                            if(type_ref === '1'){
                                var arquivo = '_nfe.php';
                            }else if(type_ref === '2'){
                                var arquivo = '_nf_im.php';
                            }else if(type_ref === '3'){
                                var arquivo = '_nf_pr.php';
                            }else if(type_ref === '4'){
                                var arquivo = '_cte.php';
                            }else if(type_ref === '5'){
                                var arquivo = '_cf.php';
                            }else{
                                var arquivo = 'erro.php';
                            }
                            $.ajax({
                                url: '_view/nfe/_ref/' + arquivo + '',
                                type: 'POST',
                                beforeSend: load_in(),
                                success: function (html) {
                                    $('#nf_referenciada_itens').html(html);
                                    $.each(data.info, function (key, value) {
                                        Form.find("input[name='" + key + "'], select[name='" + key + "'], textarea[name='" + key + "']").val(value);
                                    });
                                    load_out();
                                },
                                error: function (jqXHR, textStatus, errorThrown) {
                                    load_out();
                                    notify('Erro', 'Houve uma falha de comunicação.');
                                }
                            });
                            //FIM RETENCOES
                            load_out();
                        },
                        error: function (jqXHR, textStatus, errorThrown) {
                            load_out();
                            notify('Erro', 'Houve uma falha de comunicação.');
                        }
                    });
                    //FIM TYPE REFERENCIA
                    
                    //INICIA RETENÇÕES
                    
                    var type_retencoes = data.info.meuRetencoes;
                    if(type_retencoes === '1'){
                        var arquivo = '_ret.php';
                    }else{
                        var arquivo = 'erro.php';
                    }
                    $.ajax({
                        url: '_view/nfe/_ret/' + arquivo + '',
                        type: 'POST',
                        beforeSend: load_in(),
                        success: function (html) {
                            $('#tot_retencao').html(html);
                            load_out();
                        },
                        error: function (jqXHR, textStatus, errorThrown) {
                            load_out();
                            notify('Erro', 'Houve uma falha de comunicação.');
                        }
                    });
                    
                    //FIM RETENCOES
                    
                    //INICIA RETENÇÕES TRANSPORTE
                    
                    var type_retencoes = data.info.meuRetTrans;
                    if(type_retencoes === '1'){
                        var arquivo = '_ret.php';
                    }else{
                        var arquivo = 'erro.php';
                    }
                    $.ajax({
                        url: '_view/nfe/_ret_transporte/' + arquivo + '',
                        type: 'POST',
                        beforeSend: load_in(),
                        success: function (html) {
                            $('#tot_retencao_transporte').html(html);
                            load_out();
                        },
                        error: function (jqXHR, textStatus, errorThrown) {
                            load_out();
                            notify('Erro', 'Houve uma falha de comunicação.');
                        }
                    });
                    
                    //FIM RETENÇÕES TRANSPORTE
                    
                    
                    
                    
                    load_produto_grid();
                    load_duplicata_grid();
                }else{
                    notify(data.title, data.msg);
                }
                load_out();
            }
        });
        return false;
    }
    $(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
    $('.mask_peso').priceFormat({prefix: '', centsSeparator: '.', thousandsSeparator: '',centsLimit: 3});
</script>