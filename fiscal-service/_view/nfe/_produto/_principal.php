<div class="row">
    <div class="form-group col-lg-2">
        <label>Valor Unitário</label>
        <input type="text" class="form-control itens_nfe_update_valor_unitario mask_moeda" name="IvUnCom" autocomplete="off" onblur="somar_valor_update_produto();"/>
    </div>
    <div class="form-group col-lg-2">
        <label>Quantidade</label>
        <input type="text" class="form-control itens_nfe_update_quantidade mask_peso" name="IqCom" autocomplete="off" value="1.000" onblur="somar_valor_update_produto();"/>
    </div>
    <div class="form-group col-lg-2">
        <label>Frete</label>
        <input type="text" class="form-control itens_nfe_update_frete mask_moeda" name="IvFrete" autocomplete="off" onblur="somar_valor_update_produto();"/>
    </div>
    <div class="form-group col-lg-2">
        <label>Seguro</label>
        <input type="text" class="form-control itens_nfe_update_seguro mask_moeda" name="IvSeg" autocomplete="off" onblur="somar_valor_update_produto();"/>
    </div>
    <div class="form-group col-lg-2">
        <label>Desconto</label>
        <input type="text" class="form-control itens_nfe_update_desconto mask_moeda" name="IvDesc" autocomplete="off" onblur="somar_valor_update_produto();"/>
    </div>
    <div class="form-group col-lg-2">
        <label>Despesas</label>
        <input type="text" class="form-control itens_nfe_update_despesas mask_moeda" name="IvOutro" autocomplete="off" onblur="somar_valor_update_produto();"/>
    </div>
</div>
<div class="row">
    <div class="form-group col-lg-2">
        <label>Valor Total</label>
        <input type="text" class="form-control itens_nfe_update_valor_total mask_moeda" name="IvProd" readonly="" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-2">
        <label>CFOP</label>
        <input type="text" class="form-control" name="ICFOP" autocomplete="off"/>
    </div>
</div>
<script>
    $(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
    $('.mask_peso').priceFormat({prefix: '', centsSeparator: '.', thousandsSeparator: '',centsLimit: 3});
    function somar_valor_update_produto(){
        var valor_unitario = $(".itens_nfe_update_valor_unitario").val();
        var quantidade = $(".itens_nfe_update_quantidade").val();
        var frete = $(".itens_nfe_update_frete").val();
        var seguro = $(".itens_nfe_update_seguro").val();
        var desconto = $(".itens_nfe_update_desconto").val();
        var despesa = $(".itens_nfe_update_despesas").val();
        $(".quantidade_produto_nfe_grid").val(quantidade);
        var valor_total = Number(valor_unitario) * Number(quantidade) + Number(frete) + Number(seguro) + Number(despesa) - Number(desconto);
        $(".itens_nfe_update_valor_total").val(format_moeda(valor_total, ""));
    }
</script>