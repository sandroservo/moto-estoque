<div class="container-fluid nav-hidden" id="content">
    <div id="">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="box">
                        <div class="box-title">
                            <h3>
                                SMTP
                            </h3>
                        </div>
                        <div class="box-content">
                            <form class="wc_form" action="" method="POST">
                                <fieldset>
                                    <div class="row">
                                        <div class="form-group col-lg-4">
                                            <label>Servidor</label>
                                            <input type="text" class="form-control" name="smtp_servidor" autocomplete="off"/>
                                            <input type="hidden" name="action" value="update"/>
                                        </div>
                                        <div class="form-group col-lg-2">
                                            <label>Porta</label>
                                            <input type="text" class="form-control" name="smtp_porta" autocomplete="off"/>
                                        </div>
                                        <div class="form-group col-lg-4">
                                            <label>Email</label>
                                            <input type="text" class="form-control" name="smtp_email" autocomplete="off"/>
                                        </div>
                                        <div class="form-group col-lg-2">
                                            <label>Segurança</label>
                                            <select name="smtp_security" class="form-control">
                                                <option value="0">AUTOMÁTICO</option>
                                                <option value="1">SSL</option>
                                                <option value="2">TLS</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-lg-4">
                                            <label>Usuário</label>
                                            <input type="text" class="form-control" name="smtp_user" autocomplete="off"/>
                                        </div>
                                        <div class="form-group col-lg-2">
                                            <label>Senha</label>
                                            <input type="password" class="form-control" name="smtp_senha" autocomplete="off"/>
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
            url: "_controller/Smtp.ajax.php",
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
    function load_smtp(){
        var Data = "&action=select_id";
        $.ajax({
            url: "_controller/Smtp.ajax.php",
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
        load_smtp();
    });
</script>