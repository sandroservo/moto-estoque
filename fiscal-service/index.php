<?php
    session_start();
    ob_start();
    
    require_once './_class/AutoLoad.php';
    $DB = new Database();
    $Ferraments = new Ferraments();
?>
<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <!-- Apple devices fullscreen -->
        <meta name="apple-mobile-web-app-capable" content="yes" />
        <!-- Apple devices fullscreen -->
        <meta names="apple-mobile-web-app-status-bar-style" content="black-translucent" />

        <title>INTEGRAPHP</title>

        <!-- Bootstrap -->
        <link rel="stylesheet" href="_boot/css/bootstrap.min.css">
        <!-- icheck -->
        <link rel="stylesheet" href="_boot/css/plugins/icheck/all.css">
        <!-- Theme CSS -->
        <link rel="stylesheet" href="_boot/css/style.css">
        <!-- Color CSS -->
        <link rel="stylesheet" href="_boot/css/themes.css">


        <!-- jQuery -->
        <script src="_boot/js/jquery.min.js"></script>

        <!-- Nice Scroll -->
        <script src="_boot/js/plugins/nicescroll/jquery.nicescroll.min.js"></script>
        <!-- Validation -->
        <script src="_boot/js/plugins/validation/jquery.validate.min.js"></script>
        <script src="_boot/js/plugins/validation/additional-methods.min.js"></script>
        <!-- icheck -->
        <script src="_boot/js/plugins/icheck/jquery.icheck.min.js"></script>
        <!-- Bootstrap -->
        <script src="_boot/js/bootstrap.min.js"></script>
        <script src="_boot/js/eakroko.js"></script>

        <!--[if lte IE 9]>
                <script src="_boot/js/plugins/placeholder/jquery.placeholder.min.js"></script>
                <script>
                    $(document).ready(function() {
                        $('input, textarea').placeholder();
                    });
                </script>
        <![endif]-->


        <!-- Favicon -->
        <link rel="shortcut icon" href="_boot/img/favicon.ico" />
        <!-- Apple devices Homescreen icon -->
        <link rel="apple-touch-icon-precomposed" href="_boot/img/apple-touch-icon-precomposed.png" />

    </head>

    <body class='login'>
        <div class="wrapper">
            <div class="login-body">
                <h2>EFETUAR LOGIN</h2>
                <?php
                    if(isset($_POST['logar'])):
                        $user = addslashes(trim(strip_tags($_POST['uemail'])));
                        $senha = addslashes(trim(strip_tags($_POST['upw'])));
                        
                        if($user == '' || $senha == ''):
                            echo '<div class="alert alert-warning">
                                    <strong>Erro!</strong>
                                    Usuário e/ou senha não podem ser nulos
                                </div>';
                        else:
                            $read_user = $DB->ReadComposta("SELECT * FROM user WHERE user_login = '".$user."' AND user_senha = '".$senha."' LIMIT 1");
                            if($DB->NumQuery($read_user) > '0'):
                                foreach($read_user as $read_user_view):
                                    $_SESSION['CURSOINTEGRAPHP'] = $read_user_view;
                                    header("Location: Home.php?model=home&pg=home");
                                endforeach;
                            else:
                                echo '<div class="alert alert-warning">
                                    <strong>Erro!</strong>
                                    Usuário e/ou senha inválidos
                                </div>';
                            endif;
                        endif;
                    endif;
                ?>
                <form action="" method='POST' class='form-validate' id="test">
                    <div class="form-group">
                        <div class="email controls">
                            <input type="text" name='uemail' placeholder="Usuário" class='form-control' data-rule-required="true" autocomplete="off">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="pw controls">
                            <input type="password" name="upw" placeholder="Senha" class='form-control' data-rule-required="true" autocomplete="off">
                        </div>
                    </div>
                    <div class="submit">
                        <input type="submit" value="Logar" name="logar" class='btn btn-primary'>
                    </div>
                </form>
                <div class="forget">
                    <a href="#">
                        <span></span>
                    </a>
                </div>
            </div>
        </div>
        <script type="text/javascript">
            
        </script>
    </body>
</html>
