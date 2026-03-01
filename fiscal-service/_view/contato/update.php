<div class="container-fluid nav-hidden" id="content">
    <div id="">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="box">
                        <div class="box-title">
                            <h3>
                                Contato
                                <a href="javascript::" onclick="carrega_pagina('contato', 'index.php');" class="btn btn-primary">VOLTAR</a>
                            </h3>
                        </div>
                        <div class="box-content">
                            <ul class="tabs tabs-inline tabs-top">
                                <li class='active'>
                                    <a href="#tab1" data-toggle='tab'>
                                        Principal
                                    </a>
                                </li>
                                <li>
                                    <a href="#tab2" data-toggle='tab'>
                                        Endereço
                                    </a>
                                </li>
                                <li>
                                    <a href="#tab3" data-toggle='tab'>
                                        Contatos
                                    </a>
                                </li>
                            </ul>
                            <form class="wc_form" action="" method="POST">
                                <div class="tab-content padding tab-content-inline tab-content-bottom">
                                    <div class="tab-pane active" id="tab1">
                                        <div class="row">
                                            <div class="form-group col-lg-2">
                                                <label>Cliente</label>
                                                <select class="form-control" name="contato_cliente">
                                                    <option value="0">SIM</option>
                                                    <option value="1">NÃO</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Fornecedor</label>
                                                <select class="form-control" name="contato_fornecedor">
                                                    <option value="0">SIM</option>
                                                    <option value="1">NÃO</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Transportador</label>
                                                <select class="form-control" name="contato_transportador">
                                                    <option value="0">SIM</option>
                                                    <option value="1">NÃO</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-lg-3">
                                                <label>Nome / Razão</label>
                                                <input type="text" class="form-control" name="contato_nome_razao" autocomplete="off"/>
                                                <input type="hidden" name="action" value="update"/>
                                                <input type="hidden" name="ide" value="<?php echo $_GET['id'];?>"/>
                                            </div>
                                            <div class="form-group col-lg-3">
                                                <label>Nome Fantasia</label>
                                                <input type="text" class="form-control" name="contato_nome_fantasia" autocomplete="off"/>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-lg-2">
                                                <label>CPF / CNPJ</label>
                                                <input type="text" class="form-control" name="contato_cpf_cnpj" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>IE ST</label>
                                                <input type="text" class="form-control" name="contato_ie_st" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Indicador IE</label>
                                                <select class="form-control" name="contato_ind_ie">
                                                    <option value="1">CONTRIBUINTE ICMS</option>
                                                    <option value="2">ISENTO DE CADASTRO</option>
                                                    <option value="9">NÃO CONTRIBUINTE</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>IE</label>
                                                <input type="text" class="form-control" name="contato_ie" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>IM</label>
                                                <input type="text" class="form-control" name="contato_im" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Inscrição SUFRAMA</label>
                                                <input type="text" class="form-control" name="contato_suframa" autocomplete="off"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="tab2">
                                        <div class="row">
                                            <div class="form-group col-lg-2">
                                                <label>CEP ( <a href="#" onclick="load_cep();">buscar</a>)</label>
                                                <input type="text" class="form-control cep" name="contato_cep" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-4">
                                                <label>Endereço</label>
                                                <input type="text" class="form-control cep_endereco" name="contato_endereco" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Número</label>
                                                <input type="text" class="form-control" name="contato_numero" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-4">
                                                <label>Complemento</label>
                                                <input type="text" class="form-control cep_complemento" name="contato_complemento" autocomplete="off"/>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-lg-4">
                                                <label>Bairro</label>
                                                <input type="text" class="form-control cep_bairro" name="contato_bairro" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-4">
                                                <label>Cidade</label>
                                                <input type="text" class="form-control cep_cidade" name="contato_cidade" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Código IBGE</label>
                                                <input type="text" class="form-control cep_cidade_ibge" name="contato_cidade_ibge" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>UF</label>
                                                <input type="text" class="form-control cep_uf" name="contato_estado" autocomplete="off"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="tab3">
                                        <div class="row">
                                            <div class="form-group col-lg-2">
                                                <label>Telefone</label>
                                                <input type="text" class="form-control telefone" name="contato_telefone" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-2">
                                                <label>Status</label>
                                                <select class="form-control" name="contato_status">
                                                    <option value="0">ATIVO</option>
                                                    <option value="1">INATIVO</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-lg-4">
                                                <label>Email</label>
                                                <input type="text" class="form-control" name="contato_email" autocomplete="off"/>
                                            </div>
                                            <div class="form-group col-lg-4">
                                                <label>Email Secundário</label>
                                                <input type="text" class="form-control" name="contato_email_secundario" autocomplete="off"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-lg-12" align="right">
                                        <button class="btn btn-primary">GRAVAR</button>
                                        <a href="javascript::" onclick="carrega_pagina('caixa', 'index.php');" class="btn btn-danger">VOLTAR</a>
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
<script>
    $('.wc_form').submit(function () {
        var Form = $(this);
        var Data = Form.serialize();

        $.ajax({
            url: "_controller/Contato.ajax.php",
            data: Data,
            type: 'POST',
            dataType: 'json',
            beforeSend: load_in(),
            success: function (data) {
                if(data.type === 'error'){
                    notify(data.title, data.msg);
                }else{
                    notify(data.title, data.msg);
                }
                load_out();
            }
        });
        return false;
    });
    function load_contato(){
        var Data = "&action=select_id&ide=<?php echo $_GET['id'];?>";
        $.ajax({
            url: "_controller/Contato.ajax.php",
            data: Data,
            type: 'POST',
            dataType: 'json',
            beforeSend: load_in(),
            success: function (data) {
                if(data.type === 'ok'){
                    var Form = $(".wc_form");
                    $.each(data.info, function (key, value) {
                        Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                    });
                }else{
                    notify(data.title, data.msg);
                }
                load_out();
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
        load_contato();
    });
</script>