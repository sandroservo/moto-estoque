<div class="form-group col-lg-3">
    <label>Valor unid trib COFINS ST (%)</label>
    <input type="text" class="form-control mask_moeda TvAliqProd" name="TvAliqProd" autocomplete="off" onblur="calc_val_trib_cofins_st();"/>
</div>
<div class="form-group col-lg-3">
    <label>Valor do COFINS ST (R$)</label>
    <input type="text" class="form-control mask_moeda TvCOFINS" readonly="" name="TvCOFINS" autocomplete="off"/>
</div>
<script>
$(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
function calc_val_trib_cofins_st(){
    var TvAliqProd = $(".TvAliqProd").val();
    var SvCOFINS = $(".SvCOFINS").val();
    var itens_nfe_update_quantidade = $(".quantidade_produto_nfe_grid").val();
    var TvCOFINS = (Number(TvAliqProd) * Number(itens_nfe_update_quantidade));
    var valor_st = TvCOFINS - SvCOFINS;
    if(valor_st < '0'){
        var total_zerado = 0;
        $(".TvCOFINS").val(format_moeda(total_zerado, ""));
    }else{
        $(".TvCOFINS").val(format_moeda(valor_st, ""));
    }
}
</script>