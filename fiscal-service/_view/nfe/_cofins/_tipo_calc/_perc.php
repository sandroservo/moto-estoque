<div class="form-group col-lg-3">
    <label>Base Calc COFINS ST (%)</label>
    <input type="text" class="form-control mask_moeda TvBC" name="TvBC" autocomplete="off" onblur="calc_perc_trib_cofins_st();"/>
</div>
<div class="form-group col-lg-3">
    <label>Alíquota COFINS ST (%)</label>
    <input type="text" class="form-control mask_moeda TpCOFINS" name="TpCOFINS" autocomplete="off" onblur="calc_perc_trib_cofins_st();"/>
</div>
<div class="form-group col-lg-3">
    <label>Valor do COFINS ST (R$)</label>
    <input type="text" class="form-control mask_moeda TvCOFINS" readonly="" name="TvCOFINS" autocomplete="off"/>
</div>
<script>
$(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
function calc_perc_trib_cofins_st(){
    var SvCOFINS = $(".SvCOFINS").val();
    
    var TvBC = $(".TvBC").val();
    var TpCOFINS = $(".TpCOFINS").val();
    var TvCOFINS = (Number(TvBC) * (Number(TpCOFINS) / 100));
    var valor_st = TvCOFINS - SvCOFINS;
    if(valor_st < '0'){
        var total_zerado = 0;
        $(".TvCOFINS").val(format_moeda(total_zerado, ""));
    }else{
        $(".TvCOFINS").val(format_moeda(valor_st, ""));
    }
    
}
</script>