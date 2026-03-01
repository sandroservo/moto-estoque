<div class="container-fluid nav-hidden" id="content">
    <div id="">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="box">
                        <div class="box-title">
                            <h3>
                                Caixa
                                <a href="javascript::" onclick="carrega_pagina('caixa', 'index.php');" class="btn btn-primary">VOLTAR</a>
                            </h3>
                        </div>
                        <div class="box-content">
                            <form class="wc_form" action="" method="POST">
                                <fieldset>
                                    <div class="row">
                                        <div class="form-group col-lg-9">
                                            <label>Descrição</label>
                                            <input type="text" class="form-control" name="caixa_descricao" autocomplete="off"/>
                                            <input type="hidden" name="action" value="update"/>
                                            <input type="hidden" name="ide" value="<?php echo $_GET['id'];?>"/>
                                        </div>
                                        <div class="form-group col-lg-3">
                                            <label>Status</label>
                                            <select class="form-control" name="caixa_status">
                                                <option value="0">Ativo</option>
                                                <option value="1">Inativo</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-lg-12" align="right">
                                            <button class="btn btn-primary">GRAVAR</button>
                                            <a href="javascript::" onclick="carrega_pagina('caixa', 'index.php');" class="btn btn-danger">VOLTAR</a>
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
            url: "_controller/Caixa.ajax.php",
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
    function load_caixa(){
        var Data = "&action=select_id&ide=<?php echo $_GET['id'];?>";
        $.ajax({
            url: "_controller/Caixa.ajax.php",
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
        load_caixa();
    });
</script>