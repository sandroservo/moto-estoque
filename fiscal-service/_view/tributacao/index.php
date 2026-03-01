<div class="container-fluid nav-hidden" id="content">
    <div id="">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="box">
                        <div class="box-title">
                            <h3>
                                Tributação
                                <a href="#" onclick="carrega_pagina('tributacao', 'create.php');" class="btn btn-primary">CADASTRAR NOVO</a>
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
                                            <label>Descrição</label>
                                            <input type="text" class="form-control" name="descricao" autocomplete="off"/>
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
                            <div id="load_tributacao"></div>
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
    $("#load_tributacao").tabulator({
        height: "350px",
        fitColumns: true,
        ajaxURL: "_controller/Tributacao.ajax.php",
        ajaxParams: {action: "select"},
        pagination: "remote",
        paginationSize: 100,
        paginationDataSent: {"page": "pageNo"},
        columns: [
            {
                formatter: updateIcon, width: 40, align: "center", onClick: function (e, cell, val, data) {
                    carrega_pagina('tributacao', 'update.php?id='+data.tributacao_id);
                }
            },
            {
                formatter: viewIcon, width: 40, align: "center", onClick: function (e, cell, val, data) {
                    carrega_pagina('tributacao', 'view.php?id='+data.tributacao_id);
                }
            },
            {title: "ID", field: "tributacao_id", sorter: "int", width: 75},
            {title: "Descrição", field: "tributacao_descricao", sorter: "string"}
        ]
    });
    $('.wc_form_search').submit(function () {
        var Form = $(this);
        var Data = Form.serialize();

        $.ajax({
            url: "_controller/Tributacao.ajax.php",
            data: Data,
            type: 'POST',
            dataType: 'json',
            beforeSend: load_in(),
            success: function (data) {
                carrega_pagina('tributacao', 'index.php');
                load_out();
            }
        });
        return false;
    });
    function load_search(){
        var Data = "&action=search_load";
        $.ajax({
            url: "_controller/Tributacao.ajax.php",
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