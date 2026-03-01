function load_rota_select(){
    var acao = "action=load_rota";
    $.ajax({
        type: 'POST',
        url: "_controller/Select.ajax.php",
        data: acao,
        beforeSend: load_in(),
        async: false,
        success: function (data) {
            var data_return = jQuery.parseJSON(data);
            var options = '<option value=""></option>';
            for (var i = 0; i < data_return.data.length; i++) {
                options += '<option value="' + data_return.data[i].rota_id + '">' + data_return.data[i].rota_descricao + '</option>';
            }
            $('.carrega_rota').html(options).show();
            load_out();
        }
    });
    load_out();
}
function open_new_rota(){
    $("#_modal_new").modal("show");
    $("#title_modal").html('Rota');
    carrega_pagina_new('rota', 'create.php');
}
function load_ipi_select(){
    var acao = "action=load_ipi";
    $.ajax({
        type: 'POST',
        url: "_controller/Select.ajax.php",
        data: acao,
        beforeSend: load_in(),
        async: false,
        success: function (data) {
            var data_return = jQuery.parseJSON(data);
            var options = '<option value=""></option>';
            for (var i = 0; i < data_return.data.length; i++) {
                options += '<option value="' + data_return.data[i].codigo_ipi + '">' + data_return.data[i].desc_ipi + '</option>';
            }
            $('.carrega_ipi').html(options).show();
            load_out();
        }
    });
    load_out();
}
function load_pis_select(){
    var acao = "action=load_pis";
    $.ajax({
        type: 'POST',
        url: "_controller/Select.ajax.php",
        data: acao,
        beforeSend: load_in(),
        async: false,
        success: function (data) {
            var data_return = jQuery.parseJSON(data);
            var options = '<option value=""></option>';
            for (var i = 0; i < data_return.data.length; i++) {
                options += '<option value="' + data_return.data[i].codigo_pis + '">' + data_return.data[i].desc_pis + '</option>';
            }
            $('.carrega_pis').html(options).show();
            load_out();
        }
    });
    load_out();
}
function load_cofins_select(){
    var acao = "action=load_cofins";
    $.ajax({
        type: 'POST',
        url: "_controller/Select.ajax.php",
        data: acao,
        beforeSend: load_in(),
        async: false,
        success: function (data) {
            var data_return = jQuery.parseJSON(data);
            var options = '<option value=""></option>';
            for (var i = 0; i < data_return.data.length; i++) {
                options += '<option value="' + data_return.data[i].codigo_cofins + '">' + data_return.data[i].desc_cofins + '</option>';
            }
            $('.carrega_cofins').html(options).show();
            load_out();
        }
    });
    load_out();
}
function load_icms_select(){
    var acao = "action=load_icms";
    $.ajax({
        type: 'POST',
        url: "_controller/Select.ajax.php",
        data: acao,
        beforeSend: load_in(),
        async: false,
        success: function (data) {
            var data_return = jQuery.parseJSON(data);
            var options = '<option value=""></option>';
            for (var i = 0; i < data_return.data.length; i++) {
                options += '<option value="' + data_return.data[i].codigo_icms + '">' + data_return.data[i].desc_icms + '</option>';
            }
            $('.carrega_icms').html(options).show();
            load_out();
        }
    });
    load_out();
}
function load_cbs_select(){
    var acao = "action=load_cbs_select";
    $.ajax({
        type: 'POST',
        url: "_controller/Select.ajax.php",
        data: acao,
        beforeSend: load_in(),
        async: false,
        success: function (data) {
            var data_return = jQuery.parseJSON(data);
            var options = '<option value=""></option>';
            for (var i = 0; i < data_return.data.length; i++) {
                options += '<option value="' + data_return.data[i].codigo_pis + '">' + data_return.data[i].codigo_pis + ' - ' + data_return.data[i].desc_pis + '</option>';
            }
            $('.carrega_cbs').html(options).show();
            load_out();
        }
    });
    load_out();
}
function load_ibs_select(){
    var acao = "action=load_ibs_select";
    $.ajax({
        type: 'POST',
        url: "_controller/Select.ajax.php",
        data: acao,
        beforeSend: load_in(),
        async: false,
        success: function (data) {
            var data_return = jQuery.parseJSON(data);
            var options = '<option value=""></option>';
            for (var i = 0; i < data_return.data.length; i++) {
                options += '<option value="' + data_return.data[i].codigo_pis + '">' + data_return.data[i].codigo_pis + ' - ' + data_return.data[i].desc_pis + '</option>';
            }
            $('.carrega_ibs').html(options).show();
            load_out();
        }
    });
    load_out();
}
function load_unidade_tributaria_select(){
    var acao = "action=load_unidade_tributaria";
    $.ajax({
        type: 'POST',
        url: "_controller/Select.ajax.php",
        data: acao,
        beforeSend: load_in(),
        async: false,
        success: function (data) {
            var data_return = jQuery.parseJSON(data);
            var options = '<option value=""></option>';
            for (var i = 0; i < data_return.data.length; i++) {
                options += '<option value="' + data_return.data[i].unidade_id + '">' + data_return.data[i].unidade_descricao + '</option>';
            }
            $('.carrega_unidade_tributaria').html(options).show();
            load_out();
        }
    });
    load_out();
}
function open_new_unidade_tributaria(){
    $("#_modal_new").modal("show");
    $("#title_modal").html('Unidade Tributária');
    carrega_pagina_new('unidade', 'create.php');
}
function load_tributacao_select(){
    var acao = "action=load_tributacao";
    $.ajax({
        type: 'POST',
        url: "_controller/Select.ajax.php",
        data: acao,
        beforeSend: load_in(),
        async: false,
        success: function (data) {
            var data_return = jQuery.parseJSON(data);
            var options = '<option value=""></option>';
            for (var i = 0; i < data_return.data.length; i++) {
                options += '<option value="' + data_return.data[i].tributacao_id + '">' + data_return.data[i].tributacao_descricao + '</option>';
            }
            $('.carrega_tributacao').html(options).show();
            load_out();
        }
    });
    load_out();
}
function load_cfop(){
    var acao = "action=load_cfop";
    $.ajax({
        type: 'POST',
        url: "_controller/Select.ajax.php",
        data: acao,
        beforeSend: load_in(),
        async: false,
        success: function (data) {
            var data_return = jQuery.parseJSON(data);
            var options = '<option value=""></option>';
            for (var i = 0; i < data_return.data.length; i++) {
                options += '<option value="' + data_return.data[i].codigo_cfop + '">' + data_return.data[i].codigo_cfop + ' - ' + data_return.data[i].desc_cfop + '</option>';
            }
            $('.carrega_cfop').html(options).show();
            load_out();
        }
    });
    load_out();
}
function load_estado_select(){
    var acao = "action=load_estado";
    $.ajax({
        type: 'POST',
        url: "_controller/Select.ajax.php",
        data: acao,
        beforeSend: load_in(),
        async: false,
        success: function (data) {
            var data_return = jQuery.parseJSON(data);
            var options = '<option value=""></option>';
            for (var i = 0; i < data_return.data.length; i++) {
                options += '<option value="' + data_return.data[i].codigo_estado + '">' + data_return.data[i].uf_estado + '</option>';
            }
            $('.carrega_estado').html(options).show();
            load_out();
        }
    });
    load_out();
}
function load_estado_id_select(){
    var acao = "action=load_estado_id";
    $.ajax({
        type: 'POST',
        url: "_controller/Select.ajax.php",
        data: acao,
        beforeSend: load_in(),
        async: false,
        success: function (data) {
            var data_return = jQuery.parseJSON(data);
            var options = '<option value=""></option>';
            for (var i = 0; i < data_return.data.length; i++) {
                options += '<option value="' + data_return.data[i].id_estado + '">' + data_return.data[i].uf_estado + '</option>';
            }
            $('.carrega_estado_id').html(options).show();
            load_out();
        }
    });
    load_out();
}
function load_estado_uf_select(){
    var acao = "action=load_estado_uf";
    $.ajax({
        type: 'POST',
        url: "_controller/Select.ajax.php",
        data: acao,
        beforeSend: load_in(),
        async: false,
        success: function (data) {
            var data_return = jQuery.parseJSON(data);
            var options = '<option value=""></option>';
            for (var i = 0; i < data_return.data.length; i++) {
                options += '<option value="' + data_return.data[i].uf_estado + '">' + data_return.data[i].uf_estado + '</option>';
            }
            $('.carrega_estado_uf').html(options).show();
            load_out();
        }
    });
    load_out();
}
function load_cidade_id_select(id_estado){
    var acao = "action=load_cidade_id&id_estado="+id_estado;
    $.ajax({
        type: 'POST',
        url: "_controller/Select.ajax.php",
        data: acao,
        beforeSend: load_in(),
        async: false,
        success: function (data) {
            var data_return = jQuery.parseJSON(data);
            var options = '<option value=""></option>';
            for (var i = 0; i < data_return.data.length; i++) {
                options += '<option value="' + data_return.data[i].id_cidade + '">' + data_return.data[i].nome_cidade + '</option>';
            }
            $('.carrega_cidade_id').html(options).show();
            load_out();
        }
    });
    load_out();
}