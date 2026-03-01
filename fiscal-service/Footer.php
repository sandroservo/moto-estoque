<?php
    require_once '_model/_modal.php';
?>
<script>
    
</script>
<script>
    function carrega_pagina(pasta, arquivo) {
        $.ajax({
            url: '_view/' + pasta + '/' + arquivo + '',
            type: 'POST',
            beforeSend: load_in(),
            success: function (html) {
                $('.carregar_paginas').html(html);
                load_out();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                load_out();
                notify('Erro', 'Houve uma falha de comunicação.');
            }
        });
        return false;
    }
    function carrega_pagina_new(pasta, arquivo) {
        $.post('_view/' + pasta + '/' + arquivo + '', function (html) {
            $('#content_modal').html(html);
            load_out();
        });
    }
    

    $('.telefone').mask('(00)000000000');
    $('.referencia_faturamento_mask').mask('00/0000');
    $('.cep').mask('00000-000');
    $('.veiculo_placa').mask('AAA0000');
    $('.fipe').mask('000000-0');
    $(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
</script>
</div>
</body>
</html>