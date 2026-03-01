<div class="row">
    <div class="form-group col-lg-6">
        <label>Preço máximo do consumidor</label>
        <input type="text" name="KvPMC" class="form-control mask_moeda">
    </div>
    <div class="form-group col-lg-6">
        <label>Código ANVISA</label>
        <input type="text" name="KcProdANVISA" class="form-control">
    </div>
</div>
<script>
    $(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
</script>