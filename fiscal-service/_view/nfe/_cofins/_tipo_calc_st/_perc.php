<div class="form-group col-lg-3">
    <label>Base Calc COFINS (R$)</label>
    <input type="text" class="form-control mask_moeda SvBC" name="SvBC" autocomplete="off" onblur="calc_perc_trib_cofins();"/>
</div>
<div class="form-group col-lg-3">
    <label>Alíquota COFINS (%)</label>
    <input type="text" class="form-control mask_moeda SpCOFINS" name="SpCOFINS" autocomplete="off" onblur="calc_perc_trib_cofins();"/>
</div>
<div class="form-group col-lg-3">
    <label>Valor do COFINS (R$)</label>
    <input type="text" class="form-control mask_moeda SvCOFINS" readonly="" name="SvCOFINS" autocomplete="off"/>
</div>
<script>
$(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
function calc_perc_trib_cofins(){
    var SvBC = $(".SvBC").val();
    var SpCOFINS = $(".SpCOFINS").val();
    var SvCOFINS = (Number(SvBC) * (Number(SpCOFINS) / 100));
    $(".SvCOFINS").val(format_moeda(SvCOFINS, ""));
}
</script>