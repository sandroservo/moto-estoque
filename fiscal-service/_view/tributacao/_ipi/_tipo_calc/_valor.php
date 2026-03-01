<div class="row">
    <div class="form-group col-lg-12">
        <label>Valor por unid trib. (R$)</label>
        <input type="text" class="form-control mask_moeda" name="OvUnid" autocomplete="off"/>
    </div>
</div>
<script>
    $(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
</script>