<div class="row">
    <div class="form-group col-lg-2">
        <label>Valor do serviço</label>
        <input type="text" class="form-control mask_moeda" name="XvServ" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-2">
        <label>BC retenção ICMS</label>
        <input type="text" class="form-control mask_moeda" name="XvBCRet" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-2">
        <label>Alíq. da retenção</label>
        <input type="text" class="form-control mask_moeda" name="XpICMSRet" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-2">
        <label>Valor ICMS retido</label>
        <input type="text" class="form-control mask_moeda" name="XvICMSRet" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-2">
        <label>CFOP</label>
        <input type="text" class="form-control" name="XCFOP" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-2">
        <label>Múnicipio do ICMS</label>
        <input type="text" class="form-control" name="XcMunFG" autocomplete="off"/>
    </div>
</div>
<script>
    $(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
</script>