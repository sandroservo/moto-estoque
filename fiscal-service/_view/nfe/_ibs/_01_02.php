<div class="row">
    <div class="form-group col-lg-3">
        <label>Base Calc IBS (R$)</label>
        <input type="text" class="form-control mask_moeda IvBC" name="IvBC" autocomplete="off" onblur="calc_perc_trib_ibs();"/>
    </div>
    <div class="form-group col-lg-3">
        <label>Alíquota IBS (%)</label>
        <input type="text" class="form-control mask_moeda IpIBS" name="IpIBS" autocomplete="off" onblur="calc_perc_trib_ibs();"/>
    </div>
    <div class="form-group col-lg-3">
        <label>Valor do IBS (R$)</label>
        <input type="text" class="form-control mask_moeda IvIBS" readonly="" name="IvIBS" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-3">
        <label>Tipo de cálculo</label>
        <select name="ITipoCalc" class="form-control tipo_calc_ibs" onchange="carrega_tipo_calc_ibs();">
            <option value="1">Porcentagem</option>
            <option value="2">Em valor</option>
        </select>
    </div>
    <div id="load_cst_ibs_tipo_calc"></div> 
</div>
<script>
    function carrega_tipo_calc_ibs() {
        var tipo_calc = $(".tipo_calc_ibs").val();
        if(tipo_calc === '1'){
            var arquivo = '_perc.php';
        }else{
            var arquivo = '_valor.php';
        }
        $.ajax({
            url: '_view/nfe/_ibs/_tipo_calc/' + arquivo + '',
            type: 'POST',
            beforeSend: load_in(),
            success: function (html) {
                $('#load_cst_ibs_tipo_calc').html(html);
                load_out();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                load_out();
                notify('Erro', 'Houve uma falha de comunicação.');
            }
        });
        return false;
    }
    function calc_perc_trib_ibs(){
        var IvBC = $(".IvBC").val();
        var IpIBS = $(".IpIBS").val();
        var IvIBS = (Number(IvBC) * (Number(IpIBS) / 100));
        $(".IvIBS").val(format_moeda(IvIBS, ""));
    }
    $(function(){
        carrega_tipo_calc_ibs();
    });
    $(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
</script>

