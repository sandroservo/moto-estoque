<div class="row">
    <div class="form-group col-lg-2">
        <label>CNPJ/CPF retirada</label>
        <input type="text" class="form-control" name="FCNPJ" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-4">
        <label>Logradouro retirada</label>
        <input type="text" class="form-control" name="FxLgr" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-2">
        <label>Número retirada</label>
        <input type="text" class="form-control" name="Fnro" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-4">
        <label>Complemento</label>
        <input type="text" class="form-control" name="FxCpl" autocomplete="off"/>
    </div>
</div>
<div class="row">
    <div class="form-group col-lg-2">
        <label>Bairro retirada</label>
        <input type="text" class="form-control" name="FxBairro" autocomplete="off"/>
    </div>
    <div class="form-group col-lg-2">
        <label>UF retirada</label>
        <div class="input-group">
            <select name="FUF" class="form-control carrega_estado_id" onchange="load_cidade_id_select(this.value);"></select>
            <a href="#" onclick="load_estado_id_select();" title="Carregar Registros" class="btn input-group-addon username-check-force">
                <i class="fa fa-refresh"></i>
            </a>
        </div>
    </div>
    <div class="form-group col-lg-4">
        <label>Município</label>
        <select name="FxMun" class="form-control carrega_cidade_id" onchange="carrega_codigo_ibge(this.value);"></select>
    </div>
    <div class="form-group col-lg-2">
        <label>Município IBGE</label>
        <input type="text" class="form-control FcMun" name="FcMun" autocomplete="off"/>
    </div>
</div>
<script>
    $(function(){
        load_estado_id_select();
    });
    function carrega_codigo_ibge(id_cidade) {
         var acao = "action=load_cidade_ibge&id_cidade="+id_cidade;
        $.ajax({
            url: "_controller/Select.ajax.php",
            data: acao,
            type: 'POST',
            dataType: 'json',
            beforeSend: load_in(),
            success: function (data) {
                $(".FcMun").val(data.data[0].ibge_cidade);
                load_out();
            }
        });
        return false;
    }
</script>