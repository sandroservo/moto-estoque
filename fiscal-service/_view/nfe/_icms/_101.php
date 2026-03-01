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
        <input type="text" class="form-control mask_moeda NvCredICMSSN" readonly="" name="NvCredICMSSN" autocomplete="off"/>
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
    $(function(){
        load_icms_origem_select();
    });
    
    function calc_perc_trib_icms(){
        var valor_produto_nfe_grid = $(".valor_total_produto_nfe_grid").val();
        var NpCredSN = $(".NpCredSN").val();
        var NvCredICMSSN = (Number(valor_produto_nfe_grid) * (Number(NpCredSN) / 100));
        $(".NvCredICMSSN").val(format_moeda(NvCredICMSSN, ""));
    }
    $(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
</script>