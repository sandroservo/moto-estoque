<div class="row">
    <div class="form-group col-lg-3">
        <label>NCM</label>
        <input type="text" class="form-control ncm" name="INCM" autocomplete="off" onblur="carrega_ncm();"/>
    </div>
    <div class="form-group col-lg-3">
        <label>Exceção Tab. IPI</label>
        <input type="text" class="form-control" name="IEXTIPI_" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-3">
        <label>CEST</label>
        <input type="text" class="form-control" name="ICEST" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-3">
        <label>Classificação Tributária</label>
        <input type="text" class="form-control" name="eclasstrib" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-3">
        <label>Valor aprox tribut</label>
        <input type="text" class="form-control MvTotTrib" readonly="" name="MvTotTrib" autocomplete="off"/>
    </div>
</div>
<div class="row">
    <div class="form-group col-lg-12">
        <label>NVE</label>
        <input type="text" class="form-control" name="INVE" autocomplete="off"/>
    </div>
</div>
<script>
    function carrega_ncm() {
        var ncm = $(".ncm").val();
        var ide_produto_nfe_grid = $(".ide_produto_nfe_grid").val();
        var Data = "&action=load_ncm&cod_ncm="+ncm+"&ide="+ide_produto_nfe_grid;
        if(ncm){
            $.ajax({
                url: "_controller/NFe.ajax.php",
                data: Data,
                type: 'POST',
                beforeSend: load_in(),
                dataType: 'json',
                success: function (data) {
                    if(data.type === 'error'){
                        notify(data.title, data.msg);
                    }else{
                        $(".MvTotTrib").val(data.valor_produto_tributo);
                    }
                    load_out();
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    load_out();
                    notify('Erro', 'Houve uma falha de comunicação.');
                }
            });
        }
        return false;
    }
</script>