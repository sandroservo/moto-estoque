<div class="form-group col-lg-3">
    <label>Base Calc PIS (R$)</label>
    <input type="text" class="form-control mask_moeda QvBC" name="QvBC" autocomplete="off" onblur="calc_perc_trib_pis();"/>
</div>
<div class="form-group col-lg-3">
    <label>Alíquota PIS (%)</label>
    <input type="text" class="form-control mask_moeda QpPIS" name="QpPIS" autocomplete="off" onblur="calc_perc_trib_pis();"/>
</div>
<div class="form-group col-lg-3">
    <label>Valor do PIS (R$)</label>
    <input type="text" class="form-control mask_moeda QvPIS" readonly="" name="QvPIS" autocomplete="off"/>
</div>
<script>
$(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
function calc_perc_trib_pis(){
    var QvBC = $(".QvBC").val();
    var QpPIS = $(".QpPIS").val();
    var QvPIS = (Number(QvBC) * (Number(QpPIS) / 100));
    $(".QvPIS").val(format_moeda(QvPIS, ""));
}
</script>