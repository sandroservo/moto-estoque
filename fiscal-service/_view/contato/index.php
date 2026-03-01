<div class="container-fluid nav-hidden" id="content">
    <div id="">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="box">
                        <div class="box-title">
                            <h3>
                                Contato
                                <a href="#" onclick="carrega_pagina('contato', 'create.php');" class="btn btn-primary">CADASTRAR NOVO</a>
                            </h3>
                        </div>
                        <div class="box-content">
                            <form class="wc_form_search" action="" method="POST">
                                <fieldset>
                                    <div class="row">
                                        <div class="form-group col-lg-2">
                                            <label>ID</label>
                                            <input type="text" class="form-control" name="id" autocomplete="off"/>
                                        </div>
                                        <div class="form-group col-lg-3">
                                            <label>Nome Razão</label>
                                            <input type="text" class="form-control" name="nome_razao" autocomplete="off"/>
                                        </div>
                                        <div class="form-group col-lg-3">
                                            <label>Nome Fantasia</label>
                                            <input type="text" class="form-control" name="nome_fantasia" autocomplete="off"/>
                                        </div>
                                        <div class="form-group col-lg-2">
                                            <label>Status</label>
                                            <select class="form-control" name="status">
                                                <option value=""></option>
                                                <option value="0">ATIVO</option>
                                                <option value="1">INATIVO</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-lg-2">
                                            <label>.</label><br />
                                            <input type="hidden" name="action" value="select"/>
                                            <input type="hidden" name="search" value="true"/>
                                            <button class="btn btn-primary">PESQUISAR</button>
                                        </div>
                                    </div>
                                </fieldset>
                            </form>
                            <hr />
                            <div id="load_contato"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    var updateIcon = function (value, data, cell, row, options) {
        return "<i class='fa fa-pencil' style='vertical-align:middle; padding:2px 0;' title='Editar'></i> ";
    };
    var viewIcon = function (value, data, cell, row, options) {
        return "<i class='fa fa-search' style='vertical-align:middle; padding:2px 0;' title='Ver'></i> ";
    };
    $("#load_contato").tabulator({
        height: "350px",
        fitColumns: true,
        ajaxURL: "_controller/Contato.ajax.php",
        ajaxParams: {action: "select"},
        pagination: "remote",
        paginationSize: 100,
        paginationDataSent: {"page": "pageNo"},
        columns: [
            {
                formatter: updateIcon, width: 40, align: "center", onClick: function (e, cell, val, data) {
                    carrega_pagina('contato', 'update.php?id='+data.contato_id);
                }
            },
            {
                formatter: viewIcon, width: 40, align: "center", onClick: function (e, cell, val, data) {
                    carrega_pagina('contato', 'view.php?id='+data.contato_id);
                }
            },
            {title: "ID", field: "contato_id", sorter: "int", width: 75},
            {title: "Nome / Razão", field: "contato_nome_razao", sorter: "string"},
            {title: "Nome Fantasia", field: "contato_nome_fantasia", sorter: "string"},
            {title: "CPF / CNPJ", field: "contato_cpf_cnpj", sorter: "string"},
            {title: "Telefone", field: "contato_telefone", sorter: "string"},
            {title: "Email", field: "contato_email", sorter: "string"},
            {title: "Status", field: "contato_status", sorter:false}
        ]
    });
    $('.wc_form_search').submit(function () {
        var Form = $(this);
        var Data = Form.serialize();

        $.ajax({
            url: "_controller/Contato.ajax.php",
            data: Data,
            type: 'POST',
            dataType: 'json',
            beforeSend: load_in(),
            success: function (data) {
                carrega_pagina('contato', 'index.php');
                load_out();
            }
        });
        return false;
    });
    function load_search(){
        var Data = "&action=search_load";
        $.ajax({
            url: "_controller/Contato.ajax.php",
            data: Data,
            type: 'POST',
            dataType: 'json',
            beforeSend: load_in(),
            success: function (data) {
                if(data.type === 'ok'){
                    var Form = $(".wc_form_search");
                    $.each(data.info, function (key, value) {
                        Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                    });
                }
                load_out();
            }
        });
        return false;
    }
    $(function(){
        load_search();
    });
</script>