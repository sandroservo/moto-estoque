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
    <div class="form-group col-lg-6">
        <label>Modalidade BC</label>
        <div class="input-group">
            <select name="NmodBC" class="form-control carrega_mod_bc"></select>
            <a href="#" onclick="load_icms_mod_bc_select();" title="Carregar Registros" class="btn input-group-addon username-check-force">
                <i class="fa fa-refresh"></i>
            </a>
        </div>
    </div>
</div>
<div class="row">
    <div class="form-group col-lg-3">
        <label>Modalidade BC ST</label>
        <div class="input-group">
            <select name="NmodBCST" class="form-control carrega_mod_bc_st"></select>
            <a href="#" onclick="load_icms_mod_bc_st_select();" title="Carregar Registros" class="btn input-group-addon username-check-force">
                <i class="fa fa-refresh"></i>
            </a>
        </div>
    </div>
    <div class="form-group col-lg-3">
        <label>Margem valor adicionado (%)</label>
        <input type="text" class="form-control mask_moeda NpMVAST" name="NpMVAST" autocomplete="off" onblur="calc_perc_trib_icms_st();"/>
    </div>
    <div class="form-group col-lg-3">
        <label>Preço unit. Pauta ST</label>
        <input type="text" class="form-control mask_moeda" name="meuPautaST" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-3">
        <label>Redução Base Calc ST (%)</label>
        <input type="text" class="form-control mask_moeda NpRedBCST" name="NpRedBCST" autocomplete="off" onblur="calc_perc_trib_icms_st();"/>
    </div>
</div>
<div class="row">
    <div class="form-group col-lg-3">
        <label>Base de cálculo ST(R$)</label>
        <input type="text" class="form-control mask_moeda NvBCST" name="NvBCST" autocomplete="off" onblur="calc_perc_trib_icms_st();"/>
    </div>
    <div class="form-group col-lg-3">
        <label>Alíquota do ICMS ST (%)</label>
        <input type="text" class="form-control mask_moeda NpICMSST" name="NpICMSST" autocomplete="off"  onblur="calc_perc_trib_icms_st();"/>
    </div>
    <div class="form-group col-lg-3">
        <label>Valor do ICMS ST (R$)</label>
        <input type="text" class="form-control mask_moeda NvICMSST" readonly="" name="NvICMSST" autocomplete="off"/>
    </div>
     <div class="form-group col-lg-3">
        <label>Base de cálculo FCPST (R$)</label>
        <input type="text" class="form-control mask_moeda NvBCFCPST" name="NvBCFCPST" autocomplete="off" onblur="calc_perc_trib_icms_fcp_st();"/>
    </div>
</div>
<div class="row">
    <div class="form-group col-lg-3">
        <label>Alíquota do ICMS FCPST (%)</label>
        <input type="text" class="form-control mask_moeda NpFCPST" name="NpFCPST" autocomplete="off" onblur="calc_perc_trib_icms_fcp_st();"/>
    </div>
    <div class="form-group col-lg-3">
        <label>Valor do FCPST (R$)</label>
        <input type="text" class="form-control mask_moeda NvFCPST" readonly="" name="NvFCPST" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-6">
        <label>ICMS desonerado</label>
        <input type="text" class="form-control mask_moeda" name="NvICMSDeson" autocomplete="off"/>
    </div>
</div>
<div class="row">
    <div class="form-group col-lg-12">
        <label>Motivo Desoneração</label>
        <div class="input-group">
            <select name="NmotDesICMS" class="form-control carrega_motivo_desoneracao"></select>
            <a href="#" onclick="load_icms_motivo_desoneracao_select();" title="Carregar Registros" class="btn input-group-addon username-check-force">
                <i class="fa fa-refresh"></i>
            </a>
        </div>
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
    function load_icms_mod_bc_st_select(){
        var acao = "action=load_icms_mod_bc_st";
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
                    options += '<option value="' + data_return.data[i].codigo_icms_modalidade_st + '">' + data_return.data[i].codigo_icms_modalidade_st + ' - ' + data_return.data[i].desc_icms_modalidade_st + '</option>';
                }
                $('.carrega_mod_bc_st').html(options).show();
                load_out();
            }
        });
        load_out();
    }
    function load_icms_motivo_desoneracao_select(){
        var acao = "action=load_icms_motivo_desoneracao";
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
                    options += '<option value="' + data_return.data[i].codigo_icms_desoneracao + '">' + data_return.data[i].codigo_icms_desoneracao + ' - ' + data_return.data[i].desc_icms_desoneracao + '</option>';
                }
                $('.carrega_motivo_desoneracao').html(options).show();
                load_out();
            }
        });
        load_out();
    }
    $(function(){
        load_icms_origem_select();
        load_icms_mod_bc_select();
        load_icms_mod_bc_st_select();
        load_icms_motivo_desoneracao_select();
    });
    function calc_perc_trib_icms_st(){
        var NpMVAST = $(".NpMVAST").val();
        var NpRedBCST = $(".NpRedBCST").val();
        var NvBCST = $(".NvBCST").val();
        var NpICMSST = $(".NpICMSST").val();
        
        var result_base_calc_mva = (Number(NvBCST) + (Number(NvBCST) * (Number(NpMVAST) / 100)));
        var result_base_calc_red = (Number(result_base_calc_mva) - (result_base_calc_mva * (Number(NpRedBCST) / 100)));
        
        var result = (result_base_calc_red * (Number(NpICMSST) / 100));
       
        var NvICMSST = Number(result);
        if(NvICMSST < '0'){
            var total_zerado = 0;
            $(".NvICMSST").val(format_moeda(total_zerado, ""));
        }else{
            $(".NvICMSST").val(format_moeda(NvICMSST, ""));
        }
    }
    function calc_perc_trib_icms_fcp_st(){
        var NvBCFCPST = $(".NvBCFCPST").val();
        var NpFCPST = $(".NpFCPST").val();
        var NvFCPST = (Number(NvBCFCPST) * (Number(NpFCPST) / 100));
        $(".NvFCPST").val(format_moeda(NvFCPST, ""));
    }
    $(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
</script>