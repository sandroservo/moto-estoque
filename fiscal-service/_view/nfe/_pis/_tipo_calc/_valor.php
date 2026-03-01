<div class="form-group col-lg-3">
    <label>Valor unid trib PIS ST (%)</label>
    <input type="text" class="form-control mask_moeda RvAliqProd" name="RvAliqProd" autocomplete="off" onblur="calc_val_trib_pis_st();"/>
</div>
<div class="form-group col-lg-3">
    <label>Valor do PIS ST (R$)</label>
    <input type="text" class="form-control mask_moeda RvPIS" readonly="" name="RvPIS" autocomplete="off"/>
</div>
<script>
$(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
function calc_val_trib_pis_st(){
    var RvAliqProd = $(".RvAliqProd").val();
    var QvPIS = $(".QvPIS").val();
    var itens_nfe_update_quantidade = $(".quantidade_produto_nfe_grid").val();
    var RvPIS = (Number(RvAliqProd) * Number(itens_nfe_update_quantidade));
    var valor_st = RvPIS - QvPIS;
    if(valor_st < '0'){
        var total_zerado = 0;
        $(".RvPIS").val(format_moeda(total_zerado, ""));
    }else{
        $(".RvPIS").val(format_moeda(valor_st, ""));
    }
}
</script>