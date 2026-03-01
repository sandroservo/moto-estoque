<div class="row">
    <div class="form-group col-lg-4">
        <label>Origem</label>
        <div class="input-group">
            <select name="Norig" class="form-control carrega_origem"></select>
            <a href="#" onclick="load_icms_origem_select();" title="Carregar Registros" class="btn input-group-addon username-check-force">
                <i class="fa fa-refresh"></i>
            </a>
        </div>
    </div>
    <div class="form-group col-lg-4">
        <label>BC ST UF origem (R$)</label>
        <input type="text" class="form-control mask_moeda" name="NvBCSTRet" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-4">
        <label>ICMS retido antes (R$)</label>
        <input type="text" class="form-control mask_moeda" name="NvICMSSTRet" autocomplete="off"/>
    </div>
</div>
<div class="row">
    <div class="form-group col-lg-4">
        <label>Base de cálculo FCPST(R$)</label>
        <input type="text" class="form-control mask_moeda NvBCFCPST" name="NvBCFCPST" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-4">
        <label>FCP Ret. (%)</label>
        <input type="text" class="form-control mask_moeda NpFCPSTRet" name="NpFCPSTRet" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-4">
        <label>Valor FCP Ret. (R$)</label>
        <input type="text" class="form-control mask_moeda NvFCPSTRet" name="NvFCPSTRet" autocomplete="off"/>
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
    $(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
</script>