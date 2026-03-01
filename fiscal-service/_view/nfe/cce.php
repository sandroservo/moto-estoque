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
                                        <div class="form-group col-lg-12">
                                            <label>Justificativa</label>
                                            <textarea name="just" class="form-control" cols="" rows="6"></textarea>
                                            <input type="hidden" name="id" value="<?php echo addslashes($_GET['id']);?>"/>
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
                            <hr />
                            <div id="load_cce"></div>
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
            url: "sped-nfe-master/geracao/CCeNFe.php",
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
    function load_nfe_cancelamento(){
        var Data = "&action=verifica_status_nfe&ide=<?php echo $_GET['id'];?>";
        $.ajax({
            url: "_controller/NFe.ajax.php",
            data: Data,
            type: 'POST',
            dataType: 'json',
            beforeSend: load_in(),
            success: function (data) {
                if(data.type === 'error'){
                    notify('Erro', 'Nota não encontrada');
                }else{
                    if(data.nfe_status === '3' || data.nfe_status === '5'){
                        
                    }else{
                        notify('Erro', 'Nota não pode inserir cce');
                        carrega_pagina('nfe', 'index.php');
                    }
                }
                load_out();
            }
        });
        return false;
    }
    $(function(){
       load_nfe_cancelamento(); 
    });
    var viewIcon = function (value, data, cell, row, options) {
        return "<i class='fa fa-print' style='vertical-align:middle; padding:2px 0;' title='Imprimir'></i> ";
    };
    $("#load_cce").tabulator({
        height: "350px",
        fitColumns: true,
        ajaxURL: "_controller/NFe.ajax.php",
        ajaxParams: {action: "select_cce", id_nfe: "<?php echo $_GET['id'];?>"},
        pagination: "remote",
        paginationSize: 100,
        paginationDataSent: {"page": "pageNo"},
        columns: [
            {
                formatter: viewIcon, width: 40, align: "center", onClick: function (e, cell, val, data) {
                    window.open('sped-da-master/geracao/DaCCENFe.php?id='+data.cce_nfe_id, '_blank');
                }
            },
            {title: "Sequência", field: "cce_nfe_cont", sorter: "int", width: 70},
            {title: "Justificativa", field: "cce_nfe_just", sorter: "string"}
        ]
    });
</script>