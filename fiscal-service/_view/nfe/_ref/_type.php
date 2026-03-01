<div class="form-group col-lg-4">
    <label>Tipo de nota a ser referenciada</label>
    <select class="form-control nota_ref_itens" name="meuTipoNotaRef" onchange="carrega_nota_referenciada_itens();">
        <option value=""></option>
        <option value="1">NF ELETRÔNICA</option>
        <option value="2">NF IMPRESSA</option>
        <option value="3">NF PRODUTOR RURAL</option>
        <option value="4">CTe</option>
        <option value="5">CUPOM FISCAL</option>
    </select>
</div>
<script>
    function carrega_nota_referenciada_itens() {
        var type_ref = $(".nota_ref_itens").val();
        if(type_ref === '1'){
            var arquivo = '_nfe.php';
        }else if(type_ref === '2'){
            var arquivo = '_nf_im.php';
        }else if(type_ref === '3'){
            var arquivo = '_nf_pr.php';
        }else if(type_ref === '4'){
            var arquivo = '_cte.php';
        }else if(type_ref === '5'){
            var arquivo = '_cf.php';
        }else{
            var arquivo = 'erro.php';
        }
        $.ajax({
            url: '_view/nfe/_ref/' + arquivo + '',
            type: 'POST',
            beforeSend: load_in(),
            success: function (html) {
                $('#nf_referenciada_itens').html(html);
                load_out();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                load_out();
                notify('Erro', 'Houve uma falha de comunicação.');
            }
        });
        return false;
    }
</script>