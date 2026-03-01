<div class="row">
    <div class="form-group col-lg-3">
        <label>Classe enquadramento</label>
        <input type="text" class="form-control" name="OclEnq" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-2">
        <label>CNPJ produtor</label>
        <input type="text" class="form-control" name="OCNPJProd" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-3">
        <label>Cód selo controle IPI</label>
        <input type="text" class="form-control" name="OcSelo" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-2">
        <label>Quant selo IPI</label>
        <input type="text" class="form-control" name="OqSelo" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-2">
        <label>Cód. enquad.</label>
        <input type="text" class="form-control" name="OcEnq" autocomplete="off"/>
    </div>
</div>
<div class="row">
    <div class="form-group col-lg-3">
        <label>Tipo de cálculo</label>
        <select name="OTipoCalc" class="form-control tipo_calc" onchange="carrega_tipo_calc();">
            <option value="1">Porcentagem</option>
            <option value="2">Em valor</option>
        </select>
    </div>
    <div id="load_cst_ipi_tipo_calc"></div>
</div>
<script>
    function carrega_tipo_calc() {
        var tipo_calc = $(".tipo_calc").val();
        if(tipo_calc === '1'){
            var arquivo = '_perc.php';
        }else if(tipo_calc === '2'){
            var arquivo = '_valor.php';
        }
        $.ajax({
            url: '_view/nfe/_ipi/_tipo_calc/' + arquivo + '',
            type: 'POST',
            beforeSend: load_in(),
            success: function (html) {
                $('#load_cst_ipi_tipo_calc').html(html);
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
        carrega_tipo_calc();
    });
</script>