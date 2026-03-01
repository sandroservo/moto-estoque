<div class="form-group col-lg-3">
    <label>Base Calc CBS (R$)</label>
    <input type="text" class="form-control mask_moeda CvBC" name="CvBC" autocomplete="off" onblur="calc_perc_trib_cbs();"/>
</div>
<div class="form-group col-lg-3">
    <label>Alíquota CBS (%)</label>
    <input type="text" class="form-control mask_moeda CpCBS" name="CpCBS" autocomplete="off" onblur="calc_perc_trib_cbs();"/>
</div>
<div class="form-group col-lg-3">
    <label>Valor do CBS (R$)</label>
    <input type="text" class="form-control mask_moeda CvCBS" readonly="" name="CvCBS" autocomplete="off"/>
</div>
<script>
function calc_perc_trib_cbs(){
    var CvBC = $(".CvBC").val();
    var CpCBS = $(".CpCBS").val();
    var CvCBS = (Number(CvBC) * (Number(CpCBS) / 100));
    $(".CvCBS").val(format_moeda(CvCBS, ""));
}
$(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
</script>

