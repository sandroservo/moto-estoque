<div class="container-fluid nav-hidden" id="content">
    <div id="">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="box">
                        <div class="box-title">
                            <h3>
                                Produto
                                <a href="javascript::" onclick="carrega_pagina('produto', 'index.php');" class="btn btn-primary">VOLTAR</a>
                            </h3>
                        </div>
                        <div class="box-content">
                            <form class="wc_form" action="" method="POST">
                                <fieldset>
                                    <div class="row">
                                        <div class="form-group col-lg-4">
                                            <label>Descrição</label>
                                            <input type="text" class="form-control" name="produto_descricao" autocomplete="off"/>
                                            <input type="hidden" name="action" value="update"/>
                                            <input type="hidden" name="ide" value="<?php echo $_GET['id'];?>"/>
                                        </div>
                                        <div class="form-group col-lg-2">
                                            <label>Código Personalizado</label>
                                            <input type="text" class="form-control" name="produto_cod_personalizado" autocomplete="off"/>
                                        </div>
                                        <div class="form-group col-lg-2">
                                            <label>EAN</label>
                                            <input type="text" class="form-control" name="produto_ean" autocomplete="off"/>
                                        </div>
                                        <div class="form-group col-lg-2">
                                            <label>Unidade</label>
                                            <div class="input-group">
                                                <select name="produto_id_unidade_tributaria" class="form-control carrega_unidade_tributaria"></select>
                                                <a href="#" onclick="load_unidade_tributaria_select();" title="Carregar Registros" class="btn input-group-addon username-check-force">
                                                    <i class="fa fa-refresh"></i>
                                                </a>
                                                <a href="#" onclick="open_new_unidade_tributaria();" title="Cadastrar Novo" class="btn input-group-addon username-check-force">
                                                    <i class="fa fa-plus"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="form-group col-lg-2">
                                            <label>Valor</label>
                                            <input type="text" class="form-control mask_moeda" name="produto_valor_unitario" autocomplete="off"/>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-lg-2">
                                            <label>NCM</label>
                                            <input type="text" class="form-control" name="produto_ncm" autocomplete="off"/>
                                        </div>
                                        <div class="form-group col-lg-2">
                                            <label>Excessão Tabela IPI</label>
                                            <input type="text" class="form-control" name="produto_excecao_table_ipi" autocomplete="off"/>
                                        </div>
                                        <div class="form-group col-lg-2">
                                            <label>CEST</label>
                                            <input type="text" class="form-control" name="produto_cest" autocomplete="off"/>
                                        </div>
                                        <div class="form-group col-lg-6">
                                            <label>Tributação</label>
                                            <div class="input-group">
                                                <select name="produto_id_tributacao" class="form-control carrega_tributacao"></select>
                                                <a href="#" onclick="load_unidade_tributaria_select();" title="Carregar Registros" class="btn input-group-addon username-check-force">
                                                    <i class="fa fa-refresh"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-lg-12">
                                            <label>Obs</label>
                                            <textarea name="produto_obs" class="form-control" rows="" cols=""></textarea>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-lg-12" align="right">
                                            <button class="btn btn-primary">GRAVAR</button>
                                            <a href="javascript::" onclick="carrega_pagina('unidade', 'index.php');" class="btn btn-danger">VOLTAR</a>
                                        </div>
                                    </div>
                                </fieldset>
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
            url: "_controller/Produto.ajax.php",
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
    function load_produto(){
        var Data = "&action=select_id&ide=<?php echo $_GET['id'];?>";
        $.ajax({
            url: "_controller/Produto.ajax.php",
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
                }else{
                    notify(data.title, data.msg);
                }
                load_out();
            }
        });
        return false;
    }
    $(function(){
        load_tributacao_select();
        load_unidade_tributaria_select();
        load_produto();
    });
</script>