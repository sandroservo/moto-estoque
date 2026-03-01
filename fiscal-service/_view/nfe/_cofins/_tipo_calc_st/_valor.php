<div class="form-group col-lg-3">
    <label>Valor unid trib COFINS (%)</label>
    <input type="text" class="form-control mask_moeda SvAliqProd" name="SvAliqProd" autocomplete="off" onblur="calc_val_trib_cofins();"/>
</div>
<div class="form-group col-lg-3">
    <label>Valor do COFINS (R$)</label>
    <input type="text" class="form-control mask_moeda SvCOFINS" readonly="" name="SvCOFINS" autocomplete="off"/>
</div>
<script>
function calc_val_trib_cofins(){
    var SvAliqProd = $(".SvAliqProd").val();
    var itens_nfe_update_quantidade = $(".quantidade_produto_nfe_grid").val();
    var SvCOFINS = (Number(SvAliqProd) * Number(itens_nfe_update_quantidade));
    $(".SvCOFINS").val(format_moeda(SvCOFINS, ""));
}
$(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
</script>