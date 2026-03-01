<?php
    $count_nfe_digitacao = '0';
    $count_nfe_assinada = '0';
    $count_nfe_validada = '0';
    $count_nfe_autorizada = '0';
    $count_nfe_cancelada = '0';
    $count_nfe_autorizada_cce = '0';
    $read_nfe_home = $DB->Read('nfe', "");
    if($DB->NumQuery($read_nfe_home) > '0'):
        foreach($read_nfe_home as $read_nfe_home_view):
            if($read_nfe_home_view['nfe_status'] == '0'):
                $count_nfe_digitacao += '1';
            elseif($read_nfe_home_view['nfe_status'] == '1'):
                $count_nfe_assinada += '1';
            elseif($read_nfe_home_view['nfe_status'] == '2'):
                $count_nfe_validada += '1';
            elseif($read_nfe_home_view['nfe_status'] == '3'):
                $count_nfe_autorizada += '1';
            elseif($read_nfe_home_view['nfe_status'] == '4'):
                $count_nfe_cancelada += '1';
            elseif($read_nfe_home_view['nfe_status'] == '5'):
                $count_nfe_autorizada_cce += '1';
            endif;
        endforeach;
    endif;
?>
<div class="container-fluid nav-hidden" id="content">
    <div id="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="box">
                        <div class="box-title">
                            <h3>
                                Inicio
                            </h3>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-lg-2">
                                    <div class="box box-color box-bordered blue">
                                        <div class="box-title">
                                            <h3>
                                                <i class="fa fa-file"></i>
                                                Em digitação
                                            </h3>
                                        </div>
                                        <div class="box-content">
                                            <h3 align="center"><?php echo $count_nfe_digitacao;?></h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <div class="box box-color box-bordered blue">
                                        <div class="box-title">
                                            <h3>
                                                <i class="fa fa-sign-out"></i>
                                                Assinadas
                                            </h3>
                                        </div>
                                        <div class="box-content">
                                            <h3 align="center"><?php echo $count_nfe_assinada;?></h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <div class="box box-color box-bordered blue">
                                        <div class="box-title">
                                            <h3>
                                                <i class="fa fa-plus"></i>
                                                Validadas
                                            </h3>
                                        </div>
                                        <div class="box-content">
                                            <h3 align="center"><?php echo $count_nfe_validada;?></h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <div class="box box-color box-bordered blue">
                                        <div class="box-title">
                                            <h3>
                                                <i class="fa fa-share"></i>
                                                Autorizadas
                                            </h3>
                                        </div>
                                        <div class="box-content">
                                            <h3 align="center"><?php echo $count_nfe_autorizada;?></h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <div class="box box-color box-bordered blue">
                                        <div class="box-title">
                                            <h3>
                                                <i class="fa fa-lock"></i>
                                                Canceladas
                                            </h3>
                                        </div>
                                        <div class="box-content">
                                            <h3 align="center"><?php echo $count_nfe_cancelada;?></h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <div class="box box-color box-bordered blue">
                                        <div class="box-title">
                                            <h3>
                                                <i class="fa fa-check"></i>
                                                Autoriza.(CCe)
                                            </h3>
                                        </div>
                                        <div class="box-content">
                                            <h3 align="center"><?php echo $count_nfe_autorizada_cce;?></h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <div class="row">
                                <div class="col-lg-12">
                                    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
                                    <script type="text/javascript">
                                        google.charts.load('current', {'packages':['bar']});
                                        google.charts.setOnLoadCallback(drawChart);

                                        function drawChart() {
                                            var data = google.visualization.arrayToDataTable([
                                                ['Tipos', 'Em digitação', 'Assinadas', 'Validadas', 'Autorizadas', 'Canceladas', 'Autorizadas(CCe)'],
                                                ['Quantidade de NFe', <?php echo $count_nfe_digitacao;?>, <?php echo $count_nfe_assinada;?>, <?php echo $count_nfe_validada;?>, <?php echo $count_nfe_autorizada;?>, <?php echo $count_nfe_cancelada;?>, <?php echo $count_nfe_autorizada_cce;?>]
                                            ]);

                                            var options = {
                                                chart: {
                                                    title: 'Gráfico de NFe'
                                                }
                                            };

                                            var chart = new google.charts.Bar(document.getElementById('columnchart_material'));

                                            chart.draw(data, google.charts.Bar.convertOptions(options));
                                        }
                                    </script>
                                    <div id="columnchart_material" style="width: 100%; height: 350px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    
</script>