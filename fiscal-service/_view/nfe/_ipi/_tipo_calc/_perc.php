<div class="form-group col-lg-3">
    <label>Base Calc IPI</label>
    <input type="text" class="form-control mask_moeda OvBC" name="OvBC" autocomplete="off" onblur="calc_perc_trib_ipi();"/>
</div>
<div class="form-group col-lg-3">
    <label>Alíquota IPI (%)</label>
    <input type="text" class="form-control mask_moeda OpIPI" name="OpIPI" autocomplete="off" onblur="calc_perc_trib_ipi();"/>
</div>
<div class="form-group col-lg-3">
    <label>Valor do IPI</label>
    <input type="text" class="form-control mask_moeda OvIPI" readonly="" name="OvIPI" autocomplete="off"/>
</div>
<script>
    $(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
    function calc_perc_trib_ipi(){
        var OvBC = $(".OvBC").val();
        var OpIPI = $(".OpIPI").val();
        var OvIPI = (Number(OvBC) * (Number(OpIPI) / 100));
        $(".OvIPI").val(format_moeda(OvIPI, ""));
    }
</script>