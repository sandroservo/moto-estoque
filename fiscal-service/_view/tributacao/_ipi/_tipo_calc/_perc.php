<div class="row">
    <div class="form-group col-lg-12">
        <label>Alíquota IPI (%)</label>
        <input type="text" class="form-control mask_moeda" name="OpIPI" autocomplete="off"/>
    </div>
</div>
<script>
    $(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
</script>