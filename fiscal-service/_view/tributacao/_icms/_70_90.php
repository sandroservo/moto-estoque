<div class="row">
    <div class="form-group col-lg-2">
        <label>Origem</label>
        <div class="input-group">
            <select name="Norig" class="form-control carrega_origem"></select>
            <a href="#" onclick="load_icms_origem_select();" title="Carregar Registros" class="btn input-group-addon username-check-force">
                <i class="fa fa-refresh"></i>
            </a>
        </div>
    </div>
    <div class="form-group col-lg-2">
        <label>Modalidade BC</label>
        <div class="input-group">
            <select name="NmodBC" class="form-control carrega_mod_bc"></select>
            <a href="#" onclick="load_icms_mod_bc_select();" title="Carregar Registros" class="btn input-group-addon username-check-force">
                <i class="fa fa-refresh"></i>
            </a>
        </div>
    </div>
    <div class="form-group col-lg-2">
        <label>Redução Base Calc (%)</label>
        <input type="text" class="form-control mask_moeda" name="NpRedBC" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-2">
        <label>Alíquota ICMS (%)</label>
        <input type="text" class="form-control mask_moeda" name="NpICMS" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-2">
        <label>Alíquota FCP (%)</label>
        <input type="text" class="form-control mask_moeda" name="NpFCP" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-2">
        <label>Modalidade BC ST</label>
        <div class="input-group">
            <select name="NmodBCST" class="form-control carrega_mod_bc_st"></select>
            <a href="#" onclick="load_icms_mod_bc_st_select();" title="Carregar Registros" class="btn input-group-addon username-check-force">
                <i class="fa fa-refresh"></i>
            </a>
        </div>
    </div>
</div>
<div class="row">
    <div class="form-group col-lg-2">
        <label>Margem valor ad (%)</label>
        <input type="text" class="form-control mask_moeda" name="NpMVAST" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-2">
        <label>Redução Base Calc ST (%)</label>
        <input type="text" class="form-control mask_moeda" name="NpRedBCST" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-2">
        <label>Preço unit. Pauta ST</label>
        <input type="text" class="form-control mask_moeda" name="meuPautaST" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-2">
        <label>Alíquota do ICMS ST (%)</label>
        <input type="text" class="form-control mask_moeda" name="NpICMSST" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-2">
        <label>Alíquota do ICMS FCPST (%)</label>
        <input type="text" class="form-control mask_moeda" name="NpFCPST" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-2">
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
    $(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
</script>