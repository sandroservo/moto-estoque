<div class="row">
    <div class="form-group col-lg-2">
        <label>UF emitente da nota ref.</label>
        <div class="input-group">
            <select name="BrefcUF" class="form-control carrega_estado"></select>
            <a href="#" onclick="load_estado_select();" title="Carregar Registros" class="btn input-group-addon username-check-force">
                <i class="fa fa-refresh"></i>
            </a>
        </div>
    </div>
    <div class="form-group col-lg-2">
        <label>Ano e mês da emi (AAMM)</label>
        <input type="text" class="form-control" name="BrefAAMM" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-2">
        <label>CNPJ / CPF do emitente</label>
        <input type="text" class="form-control" name="BrefCNPJ" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-2">
        <label>Série da nota fiscal</label>
        <input type="text" class="form-control" name="Brefserie" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-2">
        <label>Número da nota fiscal</label>
        <input type="text" class="form-control" name="BrefnNF" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-2">
        <label>Modelo</label>
        <select class="form-control" name="Brefmod">
            <option value="01">NF AVULSA</option>
            <option value="04">NF PRODUTOR RURAL</option>
        </select>
    </div>
</div>
<div class="row">
    <div class="form-group col-lg-4">
        <label>Inscr. Est. do emitente</label>
        <input type="text" class="form-control" name="BrefIE" autocomplete="off"/>
    </div>
</div>
<script>
    load_estado_select();
</script>