<div class="form-group col-lg-2">
    <label>Alíquota COFINS (%)</label>
    <input type="text" class="form-control mask_moeda" name="SpCOFINS" autocomplete="off"/>
</div>
<script>
$(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
</script>