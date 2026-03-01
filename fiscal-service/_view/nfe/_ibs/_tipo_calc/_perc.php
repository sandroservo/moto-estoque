<div class="form-group col-lg-3">
    <label>Base Calc IBS (R$)</label>
    <input type="text" class="form-control mask_moeda IvBC" name="IvBC" autocomplete="off" onblur="calc_perc_trib_ibs();"/>
</div>
<div class="form-group col-lg-3">
    <label>Alíquota IBS (%)</label>
    <input type="text" class="form-control mask_moeda IpIBS" name="IpIBS" autocomplete="off" onblur="calc_perc_trib_ibs();"/>
</div>
<div class="form-group col-lg-3">
    <label>Valor do IBS (R$)</label>
    <input type="text" class="form-control mask_moeda IvIBS" readonly="" name="IvIBS" autocomplete="off"/>
</div>
<script>
function calc_perc_trib_ibs(){
    var IvBC = $(".IvBC").val();
    var IpIBS = $(".IpIBS").val();
    var IvIBS = (Number(IvBC) * (Number(IpIBS) / 100));
    $(".IvIBS").val(format_moeda(IvIBS, ""));
}
$(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
</script>

