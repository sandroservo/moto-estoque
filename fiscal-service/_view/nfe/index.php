<div class="container-fluid nav-hidden" id="content">
    <div id="">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="box">
                        <div class="box-title">
                            <h3>
                                NFe
                                <a href="#" onclick="carrega_pagina('nfe', 'create.php');" class="btn btn-primary">CADASTRAR NOVO</a>
                                <a href="#" onclick="link_update();" class="btn btn-primary">EDITAR</a>
                                <a href="#" onclick="link_gerar_xml();" class="btn btn-primary">GERAR XML</a>
                                <a href="#" onclick="link_danfe();" class="btn btn-primary">DANFE</a>
                                <a href="#" onclick="link_cancelamento();" class="btn btn-primary">CANCELAMENTO</a>
                                <a href="#" onclick="link_cce();" class="btn btn-primary">CARTA DE CORREÇÃO</a>
                                <a href="#" onclick="carrega_pagina('nfe', 'inutiliza.php');" class="btn btn-primary">INUTILIZAR</a>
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
                                        <div class="form-group col-lg-2">
                                            <label>Data Inicial</label>
                                            <input type="date" class="form-control" name="data_inicial" autocomplete="off"/>
                                        </div>
                                        <div class="form-group col-lg-2">
                                            <label>Data Final</label>
                                            <input type="date" class="form-control" name="data_final" autocomplete="off"/>
                                        </div>
                                        <div class="form-group col-lg-2">
                                            <label>CFOP</label>
                                            <input type="text" class="form-control" name="cfop" autocomplete="off"/>
                                        </div>
                                        <div class="form-group col-lg-2">
                                            <label>Status</label>
                                            <select class="form-control" name="status">
                                                <option value=""></option>
                                                <option value="0">EM DIGITAÇÃO</option>
                                                <option value="1">ASSINADA</option>
                                                <option value="2">VALIDADA</option>
                                                <option value="3">AUTORIZADA</option>
                                                <option value="4">CANCELADA</option>
                                                <option value="5">AUTORIZADA(CCE)</option>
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
                            <div id="load_erro_ok"></div>
                            <div id="load_nfe"></div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="box box-color blue box-condensed box-bordered">
                                        <div class="box-title" align="center">
                                            <h3>
                                                NFs
                                            </h3>
                                        </div>
                                        <div class="box-content">
                                            <div id="nfe_qtd" align="center"><h4></h4></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="box box-color blue box-condensed box-bordered">
                                        <div class="box-title" align="center">
                                            <h3>
                                                Valor total
                                            </h3>
                                        </div>
                                        <div class="box-content">
                                            <div id="nfe_valor" align="center"><h4></h4></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    var selectionFormatter = function(value, data, cell, row, options, formatterParams){
        var rowSelect = $("<input type='checkbox' class='row-select' value='"+data.nfe_id+"'>");
        
        rowSelect.on("change", function(){
            if($(this).is(":checked")){
                $(this).closest(".tabulator-row").addClass("selected");
            }else{
                $(this).closest(".tabulator-row").removeClass("selected");
            }
        });
        return rowSelect;
    }
    $("#load_nfe").tabulator({
        height: "250px",
        fitColumns: true,
        ajaxURL: "_controller/NFe.ajax.php",
        ajaxParams: {action: "select", OP: "<?php echo $_GET['OP'];?>"},
        pagination: "remote",
        paginationSize: 100,
        paginationDataSent: {"page": "pageNo"},
        columns: [
            {title:"<input type='checkbox' class='select-all'>", formatter:selectionFormatter, width: 35},
            {title: "ID", field: "BnNF", sorter: "int", width: 100},
            {title: "Destinatário", field: "ExNome", sorter: "string"},
            {title: "Série", field: "serie", sorter: "string"},
            {title: "CFOP", field: "BnatOp", sorter: "string"},
            {title: "Emissão", field: "meuDataEmi", sorter: "string"},
            {title: "Total", field: "WvNF", sorter: "string"},
            {title: "Situação", field: "nfe_status", sorter: "string"}
        ],
        ajaxResponse:function(url, params, response){
            $("#nfe_qtd").html('<h4>'+response.nfe_qtd+'</h4>');
            $("#nfe_valor").html('<h4>'+response.nfe_valor+'</h4>');
            return response;
        }
    });
    $("#load_nfe .select-all").on("change", function(){
        if($(this).is(":checked")){
            $("#load_nfe .row-select").prop("checked", true).closest(".tabulator-row").addClass("selected");
        }else{
            $("#load_nfe .row-select").prop("checked", false).closest(".tabulator-row").removeClass("selected");
        }
    });
    $('.wc_form_search').submit(function () {
        var Form = $(this);
        var Data = Form.serialize();

        $.ajax({
            url: "_controller/NFe.ajax.php",
            data: Data,
            type: 'POST',
            dataType: 'json',
            beforeSend: load_in(),
            success: function (data) {
                carrega_pagina('nfe', 'index.php');
                load_out();
            }
        });
        return false;
    });
    function link_update(){
        var objCheckBox = $("#load_nfe .row-select");
        var sel = 0;
        var selecionadas = "";
        for (i=0; i < objCheckBox.length; i++) {
            if (objCheckBox[i].checked) {
                sel++;
                selecionadas += objCheckBox[i].value+",";
            }
	}
        if(Number(sel) === 0){
            $("#_modal_new").modal('show');
            $("#title_modal").html('Erro');
            $("#content_modal").html('Ops, é preciso selecionar contas');
        }else if(sel > 1){
            $("#_modal_new").modal('show');
            $("#title_modal").html('Erro');
            $("#content_modal").html('Ops, é preciso selecionar apenas uma conta');
        }else{
            var url = selecionadas.substr(0,(selecionadas.length - 1));
            carrega_pagina('nfe', 'update.php?&id='+url);
        }
    }
    function link_gerar_xml(){
        var objCheckBox = $("#load_nfe .row-select");
        var sel = 0;
        var selecionadas = "";
        for (i=0; i < objCheckBox.length; i++) {
            if (objCheckBox[i].checked) {
                sel++;
                selecionadas += objCheckBox[i].value+",";
            }
	}
        if(Number(sel) === 0){
            $("#_modal_new").modal('show');
            $("#title_modal").html('Erro');
            $("#content_modal").html('Ops, é preciso selecionar contas');
        }else if(sel > 1){
            $("#_modal_new").modal('show');
            $("#title_modal").html('Erro');
            $("#content_modal").html('Ops, é preciso selecionar apenas uma conta');
        }else{
            var url = selecionadas.substr(0,(selecionadas.length - 1));
            gerar_xml(url);
        }
    }
    function link_danfe(){
        var objCheckBox = $("#load_nfe .row-select");
        var sel = 0;
        var selecionadas = "";
        for (i=0; i < objCheckBox.length; i++) {
            if (objCheckBox[i].checked) {
                sel++;
                selecionadas += objCheckBox[i].value+",";
            }
	}
        if(Number(sel) === 0){
            $("#_modal_new").modal('show');
            $("#title_modal").html('Erro');
            $("#content_modal").html('Ops, é preciso selecionar contas');
        }else if(sel > 1){
            $("#_modal_new").modal('show');
            $("#title_modal").html('Erro');
            $("#content_modal").html('Ops, é preciso selecionar apenas uma conta');
        }else{
            var url = selecionadas.substr(0,(selecionadas.length - 1));
            window.open('sped-da-master/geracao/DanfeNFe.php?id='+url, '_blank');
        }
    }
    function link_cancelamento(){
        var objCheckBox = $("#load_nfe .row-select");
        var sel = 0;
        var selecionadas = "";
        for (i=0; i < objCheckBox.length; i++) {
            if (objCheckBox[i].checked) {
                sel++;
                selecionadas += objCheckBox[i].value+",";
            }
	}
        if(Number(sel) === 0){
            $("#_modal_new").modal('show');
            $("#title_modal").html('Erro');
            $("#content_modal").html('Ops, é preciso selecionar contas');
        }else if(sel > 1){
            $("#_modal_new").modal('show');
            $("#title_modal").html('Erro');
            $("#content_modal").html('Ops, é preciso selecionar apenas uma conta');
        }else{
            var url = selecionadas.substr(0,(selecionadas.length - 1));
            carrega_pagina('nfe', 'cancel.php?&id='+url);
        }
    }
    function link_cce(){
        var objCheckBox = $("#load_nfe .row-select");
        var sel = 0;
        var selecionadas = "";
        for (i=0; i < objCheckBox.length; i++) {
            if (objCheckBox[i].checked) {
                sel++;
                selecionadas += objCheckBox[i].value+",";
            }
	}
        if(Number(sel) === 0){
            $("#_modal_new").modal('show');
            $("#title_modal").html('Erro');
            $("#content_modal").html('Ops, é preciso selecionar contas');
        }else if(sel > 1){
            $("#_modal_new").modal('show');
            $("#title_modal").html('Erro');
            $("#content_modal").html('Ops, é preciso selecionar apenas uma conta');
        }else{
            var url = selecionadas.substr(0,(selecionadas.length - 1));
            carrega_pagina('nfe', 'cce.php?&id='+url);
        }
    }
    function load_search(){
        var Data = "&action=search_load";
        $.ajax({
            url: "_controller/NFe.ajax.php",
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
    function gerar_xml(id_nfe) {
        var Data = "&id="+id_nfe;
        $.ajax({
            url: "sped-nfe-master/geracao/GeraNFe.php",
            data: Data,
            type: 'GET',
            beforeSend: load_in(),
            dataType: 'json',
            success: function (data) {
                if(data.type === 'error'){
                    notify(data.title, data.msg);
                }else{
                    notify(data.title, data.msg);
                    assina_xml(id_nfe);
                }
                load_out();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                load_out();
                notify('Erro', 'Houve uma falha de comunicação.');
            }
        });
        return false;
    }
    function assina_xml(id_nfe) {
        $("#load_erro_ok").html('');
        var Data = "&id="+id_nfe;
        $.ajax({
            url: "sped-nfe-master/geracao/AssinaNFe.php",
            data: Data,
            type: 'GET',
            beforeSend: load_in(),
            dataType: 'json',
            success: function (data) {
                if(data.type === 'error'){
                    notify(data.title, data.msg);
                    $("#load_erro_ok").html(data.error);
                }else{
                    notify(data.title, data.msg);
                    envia_xml(id_nfe);
                }
                load_out();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                load_out();
                notify('Erro', 'Houve uma falha de comunicação.');
            }
        });
        return false;
    }
    function envia_xml(id_nfe) {
        $("#load_erro_ok").html('');
        var Data = "&id="+id_nfe;
        $.ajax({
            url: "sped-nfe-master/geracao/EnvioNFe.php",
            data: Data,
            type: 'GET',
            beforeSend: load_in(),
            dataType: 'json',
            success: function (data) {
                if(data.type === 'error'){
                    notify(data.title, data.msg);
                    $("#load_erro_ok").html(data.error);
                }else{
                    notify(data.title, data.msg);
                    setTimeout(function(){
                        consulta_xml(id_nfe);
                    }, 3000);
                }
                load_out();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                load_out();
                notify('Erro', 'Houve uma falha de comunicação.');
            }
        });
        return false;
    }
    function consulta_xml(id_nfe) {
        $("#load_erro_ok").html('');
        var Data = "&id="+id_nfe;
        $.ajax({
            url: "sped-nfe-master/geracao/ConsultaNFe.php",
            data: Data,
            type: 'GET',
            beforeSend: load_in(),
            dataType: 'json',
            success: function (data) {
                if(data.type === 'error'){
                    notify(data.title, data.msg);
                }else{
                    notify(data.title, data.msg);
                    carrega_pagina('nfe', 'index.php');
                }
                load_out();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                load_out();
                notify('Erro', 'Houve uma falha de comunicação.');
            }
        });
        return false;
    }
    $(function(){
        load_search();
    });
</script>