<div class="form-group col-lg-3">
    <label>Base Calc PIS ST (%)</label>
    <input type="text" class="form-control mask_moeda RvBC" name="RvBC" autocomplete="off" onblur="calc_perc_trib_pis_st();"/>
</div>
<div class="form-group col-lg-3">
    <label>Alíquota PIS ST (%)</label>
    <input type="text" class="form-control mask_moeda RpPIS" name="RpPIS" autocomplete="off" onblur="calc_perc_trib_pis_st();"/>
</div>
<div class="form-group col-lg-3">
    <label>Valor do PIS ST (R$)</label>
    <input type="text" class="form-control mask_moeda RvPIS" readonly="" name="RvPIS" autocomplete="off"/>
</div>
<script>
$(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
function calc_perc_trib_pis_st(){
    var QvPIS = $(".QvPIS").val();
    
    var RvBC = $(".RvBC").val();
    var RpPIS = $(".RpPIS").val();
    var RvPIS = (Number(RvBC) * (Number(RpPIS) / 100));
    var valor_st = RvPIS - QvPIS;
    if(valor_st < '0'){
        var total_zerado = 0;
        $(".RvPIS").val(format_moeda(total_zerado, ""));
    }else{
        $(".RvPIS").val(format_moeda(valor_st, ""));
    }
    
}
</script>