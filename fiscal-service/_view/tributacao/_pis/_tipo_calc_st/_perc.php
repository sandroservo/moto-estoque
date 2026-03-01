<div class="form-group col-lg-2">
    <label>Alíquota PIS (%)</label>
    <input type="text" class="form-control mask_moeda" name="QpPIS" autocomplete="off"/>
</div>
<script>
$(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
</script>