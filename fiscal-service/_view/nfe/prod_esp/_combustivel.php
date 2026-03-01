<div class="row">
    <div class="form-group col-lg-3">
        <label>Código prod. ANP</label>
        <input type="text" name="LAcProdANP" class="form-control">
    </div>
    <div class="form-group col-lg-3">
        <label>Descrição prod. ANP</label>
        <input type="text" name="LAdescANP" class="form-control">
    </div>
    <div class="form-group col-lg-3">
        <label>Perc. GLP</label>
        <input type="text" name="LApGLP" class="form-control">
    </div>
    <div class="form-group col-lg-3">
        <label>Perc. gás nat. nac.</label>
        <input type="text" name="LApGNn" class="form-control">
    </div>
</div>
<div class="row">
    <div class="form-group col-lg-3">
        <label>Perc. gás nat. imp.</label>
        <input type="text" name="LApGNi" class="form-control">
    </div>
    <div class="form-group col-lg-3">
        <label>Valor partida</label>
        <input type="text" name="LAvPart" class="form-control mask_moeda">
    </div>
    <div class="form-group col-lg-3">
        <label>Código registro CODIF</label>
        <input type="text" name="LACODIF" class="form-control">
    </div>
    <div class="form-group col-lg-3">
        <label>Quant. combust. tempe. amb.</label>
        <input type="text" name="LAqTemp" class="form-control">
    </div>
</div>
<div class="row">
    <div class="form-group col-lg-3">
        <label>Sigla UF de consumo</label>
        <div class="input-group">
            <select name="LAUFCons" class="form-control carrega_estado_uf"></select>
            <a href="#" onclick="load_estado_uf_select();" title="Carregar Registros" class="btn input-group-addon username-check-force">
                <i class="fa fa-refresh"></i>
            </a>
        </div>
    </div>
    <div class="form-group col-lg-3">
        <label>BC da CIDE(quant)</label>
        <input type="text" name="LAqBCProd" class="form-control">
    </div>
    <div class="form-group col-lg-3">
        <label>Aliquota da CIDE(R$)</label>
        <input type="text" name="LAvAliqProd" class="form-control mask_moeda">
    </div>
    <div class="form-group col-lg-3">
        <label>Valor da CIDE(quant)</label>
        <input type="text" name="LAvCIDE" class="form-control">
    </div>
</div>
<div class="row">
    <div class="form-group col-lg-2">
        <label>Usar encerrante</label>
        <select name="LAencerrante" class="form-control">
            <option value="0">Não</option>
            <option value="1">Sim</option>
        </select>
    </div>
    <div class="form-group col-lg-2">
        <label>Número bico</label>
        <input type="text" name="LAnBico" class="form-control">
    </div>
    <div class="form-group col-lg-2">
        <label>Número bomba</label>
        <input type="text" name="LAnBomba" class="form-control">
    </div>
    <div class="form-group col-lg-2">
        <label>Número tanque</label>
        <input type="text" name="LAnTanque" class="form-control">
    </div>
    <div class="form-group col-lg-2">
        <label>Cont. inicio</label>
        <input type="text" name="LAvEncIni" class="form-control">
    </div>
    <div class="form-group col-lg-2">
        <label>Cont. final</label>
        <input type="text" name="LAvEncFin" class="form-control">
    </div>
</div>
<script>
    $(function(){
       load_estado_uf_select(); 
    });
    $(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
</script>