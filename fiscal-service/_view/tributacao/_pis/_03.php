<div class="row">
    <div class="form-group col-lg-2">
        <label>Valor unid trib PIS (R$)</label>
        <input type="text" class="form-control mask_moeda" name="QvAliqProd" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-2">
        <label>Tipo de cálculo</label>
        <select name="RTipoCalc" class="form-control tipo_calc_pis" onchange="carrega_tipo_calc_pis();">
            <option value="0">Não usar</option>
            <option value="1">Porcentagem</option>
            <option value="2">Em valor</option>
        </select>
    </div>
    <div id="load_cst_pis_tipo_calc"></div> 
</div>
<script>
    function carrega_tipo_calc_pis() {
        var tipo_calc = $(".tipo_calc_pis").val();
        if(tipo_calc === '0'){
            var arquivo = 'erro.php';
        }else if(tipo_calc === '1'){
            var arquivo = '_perc.php';
        }else{
            var arquivo = '_valor.php';
        }
        $.ajax({
            url: '_view/tributacao/_pis/_tipo_calc/' + arquivo + '',
            type: 'POST',
            beforeSend: load_in(),
            success: function (html) {
                $('#load_cst_pis_tipo_calc').html(html);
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
        carrega_tipo_calc_pis();
    });
    $(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
</script>