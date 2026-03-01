<div class="container-fluid nav-hidden" id="content">
    <div id="">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="box">
                        <div class="box-title">
                            <h3>
                                Tributação
                                <a href="javascript::" onclick="carrega_pagina('tributacao', 'index.php');" class="btn btn-primary">VOLTAR</a>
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
                                        IPI
                                    </a>
                                </li>
                                <li>
                                    <a href="#tab3" data-toggle='tab'>
                                        PIS
                                    </a>
                                </li>
                                <li>
                                    <a href="#tab4" data-toggle='tab'>
                                        COFINS
                                    </a>
                                </li>
                                <li>
                                    <a href="#tab5" data-toggle='tab'>
                                        ICMS
                                    </a>
                                </li>
                                <li>
                                    <a href="#tab6" data-toggle='tab'>
                                        CBS
                                    </a>
                                </li>
                                <li>
                                    <a href="#tab7" data-toggle='tab'>
                                        IBS
                                    </a>
                                </li>
                            </ul>
                            <form class="wc_form" action="" method="POST">
                                <div class="tab-content padding tab-content-inline tab-content-bottom">
                                    <div class="tab-pane active" id="tab1">
                                        <div class="row">
                                            <div class="form-group col-lg-12">
                                                <label>Descrição</label>
                                                <input type="text" class="form-control" name="tributacao_descricao" autocomplete="off"/>
                                                <input type="hidden" name="action" value="update"/>
                                                <input type="hidden" name="ide" value="<?php echo $_GET['id'];?>"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="tab2">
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
                                    <div class="tab-pane" id="tab3">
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
                                    <div class="tab-pane" id="tab4">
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
                                    <div class="tab-pane" id="tab5">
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
                                    <div class="tab-pane" id="tab6">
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
                                    <div class="tab-pane" id="tab7">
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
            url: "_controller/Tributacao.ajax.php",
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
            url: '_view/tributacao/_ipi/' + arquivo + '',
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
            url: '_view/tributacao/_pis/' + arquivo + '',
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
        }else if(st_icms === '60' || st_icms === '102' || st_icms === '103' || st_icms === '300' || st_icms === '400' || st_icms === '500' || st_icms === '41ST'){
            var arquivo = '_60_41ST_102_103_300_400_500.php';
        }else if(st_icms === '70' || st_icms === '90'){
            var arquivo = '_70_90.php';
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
            url: '_view/tributacao/_icms/' + arquivo + '',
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
            url: '_view/tributacao/_cofins/' + arquivo + '',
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
    function load_tributacao(){
        var Data = "&action=select_id&ide=<?php echo $_GET['id'];?>";
        $.ajax({
            url: "_controller/Tributacao.ajax.php",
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
                    load_tributacao_ipi();
                    load_tributacao_pis();
                    load_tributacao_cofins();
                    load_tributacao_icms();
                    load_tributacao_cbs();
                    load_tributacao_ibs();
                }else{
                    notify(data.title, data.msg);
                }
                load_out();
            }
        });
        return false;
    }
    function load_tributacao_ipi(){
        var Data = "&action=select_id_ipi&ide=<?php echo $_GET['id'];?>";
        $.ajax({
            url: "_controller/Tributacao.ajax.php",
            data: Data,
            type: 'POST',
            dataType: 'json',
            beforeSend: load_in(),
            success: function (data) {
                if(data.type === 'ok'){
                    var Form = $(".wc_form");
                    $(".carrega_ipi").val(data.info.OCST);
                    var st_ipi = $(".carrega_ipi").val();
                    if(st_ipi === '00' || st_ipi === '49' || st_ipi === '50' || st_ipi === '99'){
                        var arquivo_ipi = '_00_49_50_99.php';
                    }else if(st_ipi === '01' || st_ipi === '02' || st_ipi === '03' || st_ipi === '04' || st_ipi === '05' || st_ipi === '51' || st_ipi === '52' || st_ipi === '53' || st_ipi === '54' || st_ipi === '55'){
                        var arquivo_ipi = '_01_02_03_04_05_51_52_53_54_55.php';
                    }else{
                        var arquivo_ipi = 'erro.php';
                    }
                    $.post('_view/tributacao/_ipi/'+arquivo_ipi+'', function (html) {
                        $('#load_cst_ipi').html(html);
                        if(data.info.OTipoCalc === '1'){
                            var arquivo_tipo_calc = '_perc.php';
                        }else if(data.info.OTipoCalc === '2'){
                            var arquivo_tipo_calc = '_valor.php';
                        }
                        $.post('_view/tributacao/_ipi/_tipo_calc/'+arquivo_tipo_calc+'', function (html) {
                            $('#load_cst_ipi_tipo_calc').html(html);
                            $.each(data.info, function (key, value) {
                                Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                            });
                        });
                        $.each(data.info, function (key, value) {
                            Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                        });
                    });
                }
                load_out();
            }
        });
        return false;
    }
    function load_tributacao_pis(){
        var Data = "&action=select_id_pis&ide=<?php echo $_GET['id'];?>";
        $.ajax({
            url: "_controller/Tributacao.ajax.php",
            data: Data,
            type: 'POST',
            dataType: 'json',
            beforeSend: load_in(),
            success: function (data) {
                if(data.type === 'ok'){
                    var Form = $(".wc_form");
                    $(".carrega_pis").val(data.info.QCST);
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
                    $.post('_view/tributacao/_pis/'+arquivo_pis+'', function (html) {
                        $('#load_cst_pis').html(html);
                        var tipo_calc_pis_st = data.info.RTipoCalc;
                        if(tipo_calc_pis_st === '0'){
                            var arquivo_tipo_calc_st = 'erro.php';
                        }else if(tipo_calc_pis_st === '1'){
                            var arquivo_tipo_calc_st = '_perc.php';
                        }else{
                            var arquivo_tipo_calc_st = '_valor.php';
                        }
                        $.post('_view/tributacao/_pis/_tipo_calc/'+arquivo_tipo_calc_st+'', function (html) {
                            $('#load_cst_pis_tipo_calc_st').html(html);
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
                        $.post('_view/tributacao/_pis/_tipo_calc_st/'+arquivo_tipo_calc+'', function (html) {
                            $('#load_cst_pis_tipo_calc').html(html);
                            $.each(data.info, function (key, value) {
                                Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                            });
                        });
                        $.each(data.info, function (key, value) {
                            Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                        });
                    });
                }
                load_out();
            }
        });
        return false;
    }
    function load_tributacao_cofins(){
        var Data = "&action=select_id_cofins&ide=<?php echo $_GET['id'];?>";
        $.ajax({
            url: "_controller/Tributacao.ajax.php",
            data: Data,
            type: 'POST',
            dataType: 'json',
            beforeSend: load_in(),
            success: function (data) {
                if(data.type === 'ok'){
                    var Form = $(".wc_form");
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
                    $.post('_view/tributacao/_cofins/'+arquivo_cofins+'', function (html) {
                        $('#load_cst_cofins').html(html);
                        var tipo_calc_cofins_st = data.info.TTipoCalc;
                        if(tipo_calc_cofins_st === '0'){
                            var arquivo_tipo_calc_st = 'erro.php';
                        }else if(tipo_calc_cofins_st === '1'){
                            var arquivo_tipo_calc_st = '_perc.php';
                        }else{
                            var arquivo_tipo_calc_st = '_valor.php';
                        }
                        $.post('_view/tributacao/_cofins/_tipo_calc/'+arquivo_tipo_calc_st+'', function (html) {
                            $('#load_cst_cofins_tipo_calc_st').html(html);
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
                        $.post('_view/tributacao/_cofins/_tipo_calc_st/'+arquivo_tipo_calc+'', function (html) {
                            $('#load_cst_cofins_tipo_calc').html(html);
                            $.each(data.info, function (key, value) {
                                Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                            });
                        });
                        $.each(data.info, function (key, value) {
                            Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                        });
                    });
                }
                load_out();
            }
        });
        return false;
    }
    function load_tributacao_icms(){
        var Data = "&action=select_id_icms&ide=<?php echo $_GET['id'];?>";
        $.ajax({
            url: "_controller/Tributacao.ajax.php",
            data: Data,
            type: 'POST',
            dataType: 'json',
            beforeSend: load_in(),
            success: function (data) {
                if(data.type === 'ok'){
                    var Form = $(".wc_form");
                    $(".carrega_icms").val(data.info.NCST);
                    var st_icms= $(".carrega_icms").val();
                    if(st_icms === '00'){
                        var arquivo_icms = '_00.php';
                    }else if(st_icms === '10'){
                        var arquivo_icms = '_10.php';
                    }else if(st_icms === '20'){
                        var arquivo_icms = '_20.php';
                    }else if(st_icms === '30'){
                        var arquivo_icms = '_30.php';
                    }else if(st_icms === '40' || st_icms === '41' || st_icms === '50'){
                        var arquivo_icms = '_40_41_50.php';
                    }else if(st_icms === '51'){
                        var arquivo_icms = '_51.php';
                    }else if(st_icms === '60' || st_icms === '102' || st_icms === '103' || st_icms === '300' || st_icms === '400' || st_icms === '500' || st_icms === '41ST'){
                        var arquivo_icms = '_60_41ST_102_103_300_400_500.php';
                    }else if(st_icms === '70' || st_icms === '90'){
                        var arquivo_icms = '_70_90.php';
                    }else if(st_icms === '10Part' || st_icms === '90Part'){
                        var arquivo_icms = '_10Part_90Part.php';
                    }else if(st_icms === '101'){
                        var arquivo_icms = '_101.php';
                    }else if(st_icms === '201'){
                        var arquivo_icms = '_201.php';
                    }else if(st_icms === '202' || st_icms === '203'){
                        var arquivo_icms = '_202_203.php';
                    }else if(st_icms === '900'){
                        var arquivo_icms = '_900.php';
                    }else{
                        var arquivo_icms = 'erro.php';
                    }
                    $.post('_view/tributacao/_icms/'+arquivo_icms+'', function (html) {
                        $('#load_cst_icms').html(html);
                        $.each(data.info, function (key, value) {
                            Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                        });
                    });
                }
                load_out();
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
            url: '_view/tributacao/_cbs/' + arquivo + '',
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
            url: '_view/tributacao/_ibs/' + arquivo + '',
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
    function load_tributacao_cbs(){
        var Data = "&action=select_id_cbs&ide=<?php echo $_GET['id'];?>";
        $.ajax({
            url: "_controller/Tributacao.ajax.php",
            data: Data,
            type: 'POST',
            dataType: 'json',
            beforeSend: load_in(),
            success: function (data) {
                if(data.type === 'ok'){
                    var Form = $(".wc_form");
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
                    $.post('_view/tributacao/_cbs/'+arquivo_cbs+'', function (html) {
                        $('#load_cst_cbs').html(html);
                        var tipo_calc_cbs = data.info.CTipoCalc;
                        if(tipo_calc_cbs === '1'){
                            var arquivo_tipo_calc = '_perc.php';
                        }else if(tipo_calc_cbs === '2'){
                            var arquivo_tipo_calc = '_valor.php';
                        }
                        if(tipo_calc_cbs){
                            $.post('_view/tributacao/_cbs/_tipo_calc/'+arquivo_tipo_calc+'', function (html) {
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
                }
                load_out();
            }
        });
        return false;
    }
    function load_tributacao_ibs(){
        var Data = "&action=select_id_ibs&ide=<?php echo $_GET['id'];?>";
        $.ajax({
            url: "_controller/Tributacao.ajax.php",
            data: Data,
            type: 'POST',
            dataType: 'json',
            beforeSend: load_in(),
            success: function (data) {
                if(data.type === 'ok'){
                    var Form = $(".wc_form");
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
                    $.post('_view/tributacao/_ibs/'+arquivo_ibs+'', function (html) {
                        $('#load_cst_ibs').html(html);
                        var tipo_calc_ibs = data.info.ITipoCalc;
                        if(tipo_calc_ibs === '1'){
                            var arquivo_tipo_calc = '_perc.php';
                        }else if(tipo_calc_ibs === '2'){
                            var arquivo_tipo_calc = '_valor.php';
                        }
                        if(tipo_calc_ibs){
                            $.post('_view/tributacao/_ibs/_tipo_calc/'+arquivo_tipo_calc+'', function (html) {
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
                }
                load_out();
            }
        });
        return false;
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
    $(function(){
        load_ipi_select();
        load_pis_select();
        load_cofins_select();
        load_icms_select();
        load_cbs_select();
        load_ibs_select();
        load_tributacao();
    });
</script>