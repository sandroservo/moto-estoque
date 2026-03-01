<div class="form-group col-lg-3">
    <label>Valor por unid trib. (R$)</label>
    <input type="text" class="form-control mask_moeda OvUnid" name="OvUnid" autocomplete="off" onblur="calc_val_trib_ipi();"/>
</div>
<div class="form-group col-lg-3">
    <label>Valor do IPI</label>
    <input type="text" class="form-control mask_moeda OvIPI" readonly="" name="OvIPI" autocomplete="off"/>
</div>
<script>
    $(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
    function calc_val_trib_ipi(){
        var OvUnid = $(".OvUnid").val();
        var itens_nfe_update_quantidade = $(".quantidade_produto_nfe_grid").val();
        var OvIPI = (Number(OvUnid) * Number(itens_nfe_update_quantidade));
        $(".OvIPI").val(format_moeda(OvIPI, ""));
    }
</script>