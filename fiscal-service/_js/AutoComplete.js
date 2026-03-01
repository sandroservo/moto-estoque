function carrega_contato(){
    var ide = $(".autocomplete_id_contato").val();
    var acao = "action=load_id_contato&ide="+ide;
    $.ajax({
        type: 'GET',
        url: "_controller/AutoComplete.ajax.php",
        data: acao,
        beforeSend: load_in(),
        async: false,
        success: function (data) {
            var data_return = jQuery.parseJSON(data);
            if(data_return.type === 'error'){
                $(".autocomplete_id_contato").val('');
                $(".autocomplete_contato").val('');
                var unique_id = $.gritter.add({
                    title: 'Erro',
                    text: 'Registro não encontrado',
                    sticky: false,
                    image: null,
                    time: '2000'
                });
                return false;
            }else{
                $(".autocomplete_id_contato").val(data_return.value);
                $(".autocomplete_contato").val(data_return.label);
                
                $(".ExNome").val(data_return.label_complete.contato_nome_razao);
                $(".ECNPJ").val(data_return.label_complete.contato_cpf_cnpj);
                $(".Efone").val(data_return.label_complete.contato_telefone);
                $(".Eemail").val(data_return.label_complete.contato_email);
                $(".ECEP").val(data_return.label_complete.contato_cep);
                $(".ExLgr").val(data_return.label_complete.contato_endereco);
                $(".Enro").val(data_return.label_complete.contato_numero);
                $(".ExCpl").val(data_return.label_complete.contato_complemento);
                $(".ExBairro").val(data_return.label_complete.contato_bairro);
                $(".ExMun").val(data_return.label_complete.contato_cidade);
                $(".EcMun").val(data_return.label_complete.contato_cidade_ibge);
                $(".EUF").val(data_return.label_complete.contato_estado);
                $(".EISUF").val(data_return.label_complete.contato_suframa);
                $(".EindIEDest").val(data_return.label_complete.contato_ind_ie);
                $(".EIE").val(data_return.label_complete.contato_ie);
                $(".EIM").val(data_return.label_complete.contato_im);
            }
            load_out();
        }
    });
    load_out();
}
function carrega_produto(){
    var ide = $(".autocomplete_id_produto").val();
    var acao = "action=load_id_produto&ide="+ide;
    $.ajax({
        type: 'GET',
        url: "_controller/AutoComplete.ajax.php",
        data: acao,
        beforeSend: load_in(),
        async: false,
        success: function (data) {
            var data_return = jQuery.parseJSON(data);
            if(data_return.type === 'error'){
                $(".autocomplete_id_produto").val('');
                $(".autocomplete_produto").val('');
                var unique_id = $.gritter.add({
                    title: 'Erro',
                    text: 'Registro não encontrado',
                    sticky: false,
                    image: null,
                    time: '2000'
                });
                return false;
            }else{
                $(".autocomplete_id_produto").val(data_return.value);
                $(".autocomplete_produto").val(data_return.label);
                
                $(".itens_nfe_valor_unitario").val(data_return.label_complete.produto_valor_unitario);
            }
            load_out();
        }
    });
    load_out();
}

