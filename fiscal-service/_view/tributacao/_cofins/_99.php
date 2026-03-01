<div class="row">
    <div class="form-group col-lg-2">
        <label>Tipo de cálculo</label>
        <select name="STipoCalc" class="form-control tipo_calc_cofins" onchange="carrega_tipo_calc_cofins();">
            <option value="1">Porcentagem</option>
            <option value="2">Em valor</option>
        </select>
    </div>
    <div id="load_cst_cofins_tipo_calc"></div> 
    <div class="form-group col-lg-2">
        <label>Tipo de cálculo Subst. Trib.</label>
        <select name="TTipoCalc" class="form-control tipo_calc_cofins_st" onchange="carrega_tipo_calc_cofins_st();">
            <option value="0">Não usar</option>
            <option value="1">Porcentagem</option>
            <option value="2">Em valor</option>
        </select>
    </div>
    <div id="load_cst_cofins_tipo_calc_st"></div> 
</div>
<script>
    function carrega_tipo_calc_cofins_st() {
        var tipo_calc = $(".tipo_calc_cofins_st").val();
        if(tipo_calc === '0'){
            var arquivo = 'erro.php';
        }else if(tipo_calc === '1'){
            var arquivo = '_perc.php';
        }else{
            var arquivo = '_valor.php';
        }
        $.ajax({
            url: '_view/tributacao/_cofins/_tipo_calc/' + arquivo + '',
            type: 'POST',
            beforeSend: load_in(),
            success: function (html) {
                $('#load_cst_cofins_tipo_calc_st').html(html);
                load_out();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                load_out();
                notify('Erro', 'Houve uma falha de comunicação.');
            }
        });
        return false;
    }
    function carrega_tipo_calc_cofins() {
        var tipo_calc = $(".tipo_calc_cofins").val();
        if(tipo_calc === '1'){
            var arquivo = '_perc.php';
        }else{
            var arquivo = '_valor.php';
        }
        $.ajax({
            url: '_view/tributacao/_cofins/_tipo_calc_st/' + arquivo + '',
            type: 'POST',
            beforeSend: load_in(),
            success: function (html) {
                $('#load_cst_cofins_tipo_calc').html(html);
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
        carrega_tipo_calc_cofins();
        carrega_tipo_calc_cofins_st();
    });
    $(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
</script>