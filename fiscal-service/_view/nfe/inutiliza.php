<div class="container-fluid nav-hidden" id="content">
    <div id="">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="box">
                        <div class="box-title">
                            <h3>
                                NFe
                                <a href="javascript::" onclick="carrega_pagina('nfe', 'index.php');" class="btn btn-primary">VOLTAR</a>
                            </h3>
                        </div>
                        <div class="box-content">
                            <form class="wc_form" action="" method="POST">
                                <fieldset>
                                    <div class="row">
                                        <div class="form-group col-lg-4">
                                            <label>Série</label>
                                            <input type="text" class="form-control" name="serie_nfe" autocomplete="off"/>
                                        </div>
                                        <div class="form-group col-lg-4">
                                            <label>Numeração Inicial</label>
                                            <input type="number" class="form-control" name="num_inicial" autocomplete="off"/>
                                        </div>
                                        <div class="form-group col-lg-4">
                                            <label>Numeração Final</label>
                                            <input type="number" class="form-control" name="num_final" autocomplete="off"/>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-lg-12">
                                            <label>Justificativa</label>
                                            <textarea name="just" class="form-control" cols="" rows="6"></textarea>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-lg-12" align="right">
                                            <button class="btn btn-primary">GRAVAR</button>
                                            <a href="javascript::" onclick="carrega_pagina('nfe', 'index.php');" class="btn btn-danger">VOLTAR</a>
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
            url: "sped-nfe-master/geracao/InutilizaNFe.php",
            data: Data,
            type: 'GET',
            dataType: 'json',
            beforeSend: load_in(),
            success: function (data) {
                if(data.type === 'error'){
                    notify(data.title, data.msg);
                }else{
                    notify(data.title, data.msg);
                    carrega_pagina('nfe', 'index.php');
                }
                load_out();
            }
        });
        return false;
    });
</script>