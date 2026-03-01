<div class="container-fluid nav-hidden" id="content">
    <div id="">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="box">
                        <div class="box-title">
                            <h3>
                                Configurações de NFe
                            </h3>
                        </div>
                        <div class="box-content">
                            <form class="wc_form" action="" method="POST">
                                <fieldset>
                                    <div class="row">
                                        <div class="form-group col-lg-2">
                                            <label>ICMS Padrão (%)</label>
                                            <input type="text" class="form-control mask_moeda" name="config_nfe_icms_padrao" autocomplete="off"/>
                                            <input type="hidden" name="action" value="update"/>
                                        </div>
                                        <div class="form-group col-lg-2">
                                            <label>IPI Padrão (%)</label>
                                            <input type="text" class="form-control mask_moeda" name="config_nfe_ipi_padrao" autocomplete="off"/>
                                        </div>
                                        <div class="form-group col-lg-2">
                                            <label>COFINS Padrão (%)</label>
                                            <input type="text" class="form-control mask_moeda" name="config_nfe_cofins_padrao" autocomplete="off"/>
                                        </div>
                                        <div class="form-group col-lg-2">
                                            <label>PIS Padrão (%)</label>
                                            <input type="text" class="form-control mask_moeda" name="config_nfe_pis_padrao" autocomplete="off"/>
                                        </div>
                                        <div class="form-group col-lg-2">
                                            <label>Ambiente</label>
                                            <select name="config_nfe_ambiente" class="form-control">
                                                <option value="1">Produção</option>
                                                <option value="2">Homologação</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-lg-2">
                                            <label>Série da Nota</label>
                                            <input type="text" class="form-control" name="config_nfe_serie" autocomplete="off"/>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-lg-12" align="right">
                                            <button class="btn btn-primary">GRAVAR</button>
                                        </div>
                                    </div>
                                </fieldset>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $('.wc_form').submit(function () {
        var Form = $(this);
        var Data = Form.serialize();

        $.ajax({
            url: "_controller/ConfigNFe.ajax.php",
            data: Data,
            type: 'POST',
            dataType: 'json',
            beforeSend: load_in(),
            success: function (data) {
                if(data.type === 'error'){
                    notify(data.title, data.msg);
                }else{
                    notify(data.title, data.msg);
                }
                load_out();
            }
        });
        return false;
    });
    function load_config_nfe(){
        var Data = "&action=select_id";
        $.ajax({
            url: "_controller/ConfigNFe.ajax.php",
            data: Data,
            type: 'POST',
            dataType: 'json',
            beforeSend: load_in(),
            success: function (data) {
                if(data.type === 'ok'){
                    var Form = $(".wc_form");
                    $.each(data.info, function (key, value) {
                        Form.find("input[name='" + key + "'], select[name='" + key + "']").val(value);
                    });
                }else{
                    notify(data.title, data.msg);
                }
                load_out();
            }
        });
        return false;
    }
    $(function(){
        load_config_nfe();
    });
    $(".mask_moeda").maskMoney({thousands: '', decimal: '.'});
</script>