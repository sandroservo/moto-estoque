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
        <label>Alíq. cálc. crédito (%)</label>
        <input type="text" class="form-control mask_moeda NpCredSN" name="NpCredSN" autocomplete="off" onblur="calc_perc_trib_icms();"/>
    </div>
    <div class="form-group col-lg-3">
        <label>Valor créd. ICMS (R$)</label>
        <input type="text" class="form-control mask_moeda NvCredICMSSN" name="NvCredICMSSN" autocomplete="off"/>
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
        <label>Margem valor ad (%)</label>
        <input type="text" class="form-control mask_moeda NpMVAST" name="NpMVAST" autocomplete="off" onblur="calc_perc_trib_icms_st();"/>
    </div>
    <div class="form-group col-lg-3">
        <label>Redução Base Calc ST (%)</label>
        <input type="text" class="form-control mask_moeda NpRedBCST" name="NpRedBCST" autocomplete="off" onblur="calc_perc_trib_icms_st();"/>
    </div>
    <div class="form-group col-lg-3">
        <label>Preço unit. Pauta ST</label>
        <input type="text" class="form-control mask_moeda" name="meuPautaST" autocomplete="off"/>
    </div>
</div>
<div class="row">
    <div class="form-group col-lg-3">
        <label>Base de cálculo ST(R$)</label>
        <input type="text" class="form-control mask_moeda NvBCST" name="NvBCST" autocomplete="off" onblur="calc_perc_trib_icms_st();"/>
    </div>
    <div class="form-group col-lg-3">
        <label>Alíquota do ICMS ST (%)</label>
        <input type="text" class="form-control mask_moeda NpICMSST" name="NpICMSST" autocomplete="off" onblur="calc_perc_trib_icms_st();"/>
    </div>
    <div class="form-group col-lg-3">
        <label>Valor do ICMS ST (R$)</label>
        <input type="text" class="form-control mask_moeda NvICMSST" readonly="" name="NvICMSST" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-3">
        <label>Base de cálculo FCPST(R$)</label>
        <input type="text" class="form-control mask_moeda NvBCFCPST" name="NvBCFCPST" autocomplete="off" onblur="calc_perc_trib_icms_fcp_st();"/>
    </div>
</div>
<div class="row">
    <div class="form-group col-lg-3">
        <label>Alíquota do ICMS FCPST (%)</label>
        <input type="text" class="form-control mask_moeda NpFCPST" name="NpFCPST" autocomplete="off"  onblur="calc_perc_trib_icms_fcp_st();"/>
    </div>
    <div class="form-group col-lg-3">
        <label>Valor do FCPST (R$)</label>
        <input type="text" class="form-control mask_moeda NvFCPST" readonly="" name="NvFCPST" autocomplete="off"/>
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
    $(function(){
        load_icms_origem_select();
        load_icms_mod_bc_st_select();
    });
    function calc_perc_trib_icms(){
        var valor_produto_nfe_grid = $(".valor_total_produto_nfe_grid").val();
        var NpCredSN = $(".NpCredSN").val();
        var NvCredICMSSN = (Number(valor_produto_nfe_grid) * (Number(NpCredSN) / 100));
        $(".NvCredICMSSN").val(format_moeda(NvCredICMSSN, ""));
    }
    function calc_perc_trib_icms_st(){
        var NpMVAST = $(".NpMVAST").val();
        var NpRedBCST = $(".NpRedBCST").val();
        var NvBCST = $(".NvBCST").val();
        var NpICMSST = $(".NpICMSST").val();
        var NvCredICMSSN = $(".NvCredICMSSN").val();
        var val_ipi = $(".valor_total_produto_ipi_nfe_grid").val();
        
        var result_base_calc_mva = (Number(NvBCST) + (Number(NvBCST) * (Number(NpMVAST) / 100)));
        var result_base_calc_red = (Number(result_base_calc_mva) - (result_base_calc_mva * (Number(NpRedBCST) / 100)));
        var result_ipi = Number(result_base_calc_red) + Number(val_ipi);
        
        var result = (result_ipi * (Number(NpICMSST) / 100));
       
        var NvICMSST = Number(result) - Number(NvCredICMSSN);
        if(NvICMSST < '0'){
            var total_zerado = 0;
            $(".NvICMSST").val(format_moeda(total_zerado, ""));
        }else{
            $(".NvICMSST").val(format_moeda(NvICMSST, ""));
        }
    }
    function calc_perc_trib_icms_fcp(){
        var NvBCFCP = $(".NvBCFCP").val();
        var NpFCP = $(".NpFCP").val();
        var NvFCP = (Number(NvBCFCP) * (Number(NpFCP) / 100));
        $(".NvFCP").val(format_moeda(NvFCP, ""));
    }
    $(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
</script>