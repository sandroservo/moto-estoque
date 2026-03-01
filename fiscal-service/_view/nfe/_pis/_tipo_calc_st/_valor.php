<div class="form-group col-lg-3">
    <label>Valor unid trib PIS (%)</label>
    <input type="text" class="form-control mask_moeda QvAliqProd" name="QvAliqProd" autocomplete="off" onblur="calc_val_trib_pis();"/>
</div>
<div class="form-group col-lg-3">
    <label>Valor do PIS (R$)</label>
    <input type="text" class="form-control mask_moeda QvPIS" readonly="" name="QvPIS" autocomplete="off"/>
</div>
<script>
function calc_val_trib_pis(){
    var QvAliqProd = $(".QvAliqProd").val();
    var itens_nfe_update_quantidade = $(".quantidade_produto_nfe_grid").val();
    var QvPIS = (Number(QvAliqProd) * Number(itens_nfe_update_quantidade));
    $(".QvPIS").val(format_moeda(QvPIS, ""));
}
$(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
</script>