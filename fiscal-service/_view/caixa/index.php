<div class="container-fluid nav-hidden" id="content">
    <div id="">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="box">
                        <div class="box-title">
                            <h3>
                                Caixa
                                <a href="#" onclick="carrega_pagina('caixa', 'create.php');" class="btn btn-primary">CADASTRAR NOVO</a>
                            </h3>
                        </div>
                        <div class="box-content">
                            <form class="wc_form_search" action="" method="POST">
                                <fieldset>
                                    <div class="row">
                                        <div class="form-group col-lg-3">
                                            <label>ID</label>
                                            <input type="text" class="form-control" name="id" autocomplete="off"/>
                                        </div>
                                        <div class="form-group col-lg-3">
                                            <label>Descrição</label>
                                            <input type="text" class="form-control" name="descricao" autocomplete="off"/>
                                        </div>
                                        <div class="form-group col-lg-3">
                                            <label>Status</label>
                                            <select class="form-control" name="status">
                                                <option value=""></option>
                                                <option value="0">Ativo</option>
                                                <option value="1">Inativo</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-lg-3">
                                            <label>.</label><br />
                                            <input type="hidden" name="action" value="select"/>
                                            <input type="hidden" name="search" value="true"/>
                                            <button class="btn btn-primary">PESQUISAR</button>
                                        </div>
                                    </div>
                                </fieldset>
                            </form>
                            <hr />
                            <div id="load_caixa"></div>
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
    $("#load_caixa").tabulator({
        height: "350px",
        fitColumns: true,
        ajaxURL: "_controller/Caixa.ajax.php",
        ajaxParams: {action: "select"},
        pagination: "remote",
        paginationSize: 100,
        paginationDataSent: {"page": "pageNo"},
        columns: [
            {
                formatter: updateIcon, width: 40, align: "center", onClick: function (e, cell, val, data) {
                    carrega_pagina('caixa', 'update.php?id='+data.caixa_id);
                }
            },
            {
                formatter: viewIcon, width: 40, align: "center", onClick: function (e, cell, val, data) {
                    carrega_pagina('caixa', 'view.php?id='+data.caixa_id);
                }
            },
            {title: "ID", field: "caixa_id", sorter: "int", width: 200},
            {title: "Descrição", field: "caixa_descricao", sorter: "string"},
            {title: "Status", field: "caixa_status", sorter:false}
        ]
    });
    $('.wc_form_search').submit(function () {
        var Form = $(this);
        var Data = Form.serialize();

        $.ajax({
            url: "_controller/Caixa.ajax.php",
            data: Data,
            type: 'POST',
            dataType: 'json',
            beforeSend: load_in(),
            success: function (data) {
                carrega_pagina('caixa', 'index.php');
                load_out();
            }
        });
        return false;
    });
    function load_search(){
        var Data = "&action=search_load";
        $.ajax({
            url: "_controller/Caixa.ajax.php",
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