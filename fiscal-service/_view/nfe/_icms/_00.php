<div class="row">
    <div class="form-group col-lg-6">
        <label>Origem</label>
        <div class="input-group">
            <select name="Norig" class="form-control carrega_origem"></select>
            <a href="#" onclick="load_icms_origem_select();" title="Carregar Registros" class="btn input-group-addon username-check-force">
                <i class="fa fa-refresh"></i>
            </a>
        </div>
    </div>
    <div class="form-group col-lg-3">
        <label>Modalidade BC</label>
        <div class="input-group">
            <select name="NmodBC" class="form-control carrega_mod_bc"></select>
            <a href="#" onclick="load_icms_mod_bc_select();" title="Carregar Registros" class="btn input-group-addon username-check-force">
                <i class="fa fa-refresh"></i>
            </a>
        </div>
    </div>
    <div class="form-group col-lg-3">
        <label>Base de cálculo (R$)</label>
        <input type="text" class="form-control mask_moeda NvBC" name="NvBC" autocomplete="off" onblur="calc_perc_trib_icms();"/>
    </div>
</div>
<div class="row">
    <div class="form-group col-lg-3">
        <label>Alíquota ICMS (%)</label>
        <input type="text" class="form-control mask_moeda NpICMS" name="NpICMS" autocomplete="off" onblur="calc_perc_trib_icms();"/>
    </div>
    <div class="form-group col-lg-3">
        <label>Valor do ICMS (R$)</label>
        <input type="text" class="form-control mask_moeda NvICMS" readonly="" name="NvICMS" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-3">
        <label>FPC (%)</label>
        <input type="text" class="form-control mask_moeda NpFCP" name="NpFCP" autocomplete="off" onblur="calc_perc_trib_icms_fcp();"/>
    </div>
    <div class="form-group col-lg-3">
        <label>Valor do FCP (R$)</label>
        <input type="text" class="form-control mask_moeda NvFCP" readonly="" name="NvFCP" autocomplete="off"/>
    </div>
</div>
<script>
    function load_icms_origem_select(){
        var acao = "action=load_icms_origem";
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
                    options += '<option value="' + data_return.data[i].codigo_icms_origem + '">' + data_return.data[i].codigo_icms_origem + ' - ' + data_return.data[i].desc_icms_origem + '</option>';
                }
                $('.carrega_origem').html(options).show();
                load_out();
            }
        });
        load_out();
    }
    function load_icms_mod_bc_select(){
        var acao = "action=load_icms_mod_bc";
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
                    options += '<option value="' + data_return.data[i].codigo_icms_modalidade_bc + '">' + data_return.data[i].codigo_icms_modalidade_bc + ' - ' + data_return.data[i].desc_icms_modalidade_bc + '</option>';
                }
                $('.carrega_mod_bc').html(options).show();
                load_out();
            }
        });
        load_out();
    }
    $(function(){
        load_icms_origem_select();
        load_icms_mod_bc_select();
    });
    function calc_perc_trib_icms(){
        var NvBC = $(".NvBC").val();
        var NpICMS = $(".NpICMS").val();
        var NvICMS = (Number(NvBC) * (Number(NpICMS) / 100));
        $(".NvICMS").val(format_moeda(NvICMS, ""));
    }
    function calc_perc_trib_icms_fcp(){
        var NvBC = $(".NvBC").val();
        var NpFCP = $(".NpFCP").val();
        var NvFCP = (Number(NvBC) * (Number(NpFCP) / 100));
        $(".NvFCP").val(format_moeda(NvFCP, ""));
    }
    $(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
</script>