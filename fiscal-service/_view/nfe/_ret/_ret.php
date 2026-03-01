<div class="form-group col-lg-2">
    <label>Valor retido PIS</label>
    <input type="text" class="form-control mask_moeda" name="WvRetPIS" autocomplete="off"/>
</div>
<div class="form-group col-lg-2">
    <label>Valor retido COFINS</label>
    <input type="text" class="form-control mask_moeda" name="WvRetCOFINS" autocomplete="off"/>
</div>
<div class="form-group col-lg-2">
    <label>Valor retido CSLL</label>
    <input type="text" class="form-control mask_moeda" name="WvRetCSLL" autocomplete="off"/>
</div>
<div class="form-group col-lg-2">
    <label>BC retido IRRF</label>
    <input type="text" class="form-control mask_moeda" name="WvBCIRRF" autocomplete="off"/>
</div>
<div class="form-group col-lg-2">
    <label>Valor retido IRRF</label>
    <input type="text" class="form-control mask_moeda" name="WvIRRF" autocomplete="off"/>
</div>
<div class="form-group col-lg-2">
    <label>BC retido previdência</label>
    <input type="text" class="form-control mask_moeda" name="WvBCRetPrev" autocomplete="off"/>
</div>
<div class="form-group col-lg-2">
    <label>Valor retido previdência</label>
    <input type="text" class="form-control mask_moeda" name="WvRetPrev" autocomplete="off"/>
</div>
<script>
    $(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
</script>