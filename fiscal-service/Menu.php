<div id="navigation">
    <div class="container-fluid">
        <ul class='main-nav'>
            <li>
                <a href="Home.php?model=home&pg=home">
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="#" data-toggle="dropdown" class='dropdown-toggle'>
                    <span>Cadastros</span>
                    <span class="caret"></span>
                </a>
                <ul class="dropdown-menu">
                    <li><a href="javascript::" onclick="carrega_pagina('contato', 'index.php');">Contato</a></li>
                    <li><a href="javascript::" onclick="carrega_pagina('unidade', 'index.php');">Unidade Tributária</a></li>
                    <li><a href="javascript::" onclick="carrega_pagina('tributacao', 'index.php');">Tributação</a></li>
                    <li><a href="javascript::" onclick="carrega_pagina('produto', 'index.php');">Produtos</a></li>
                </ul>
            </li>
            <li>
                <a href="#" data-toggle="dropdown" class='dropdown-toggle'>
                    <span>Docs Fiscais</span>
                    <span class="caret"></span>
                </a>
                <ul class="dropdown-menu">
                    <li><a href="javascript::" onclick="carrega_pagina('nfe', 'index.php');">NFe</a></li>
                </ul>
            </li>
        </ul>
        <div class="user">
            <div class="dropdown">
                <a href="#" class='dropdown-toggle' data-toggle="dropdown"><?php echo $_SESSION['CURSOINTEGRAPHP']['user_nome'];?>
                    <img src="_boot/img/demo/sem-foto.png" alt="" width="27" height="27">
                </a>
                <ul class="dropdown-menu pull-right">
                    <li>
                        <a href="#" onclick="carrega_pagina('smtp', 'update.php')">SMTP</a>
                    </li>
                    <li>
                        <a href="#" onclick="carrega_pagina('config_nfe', 'update.php')">Configurações de NFe</a>
                    </li>
                    <li>
                        <a href="#" onclick="carrega_pagina('empresa', 'update.php')">Empresa</a>
                    </li>
                    <li>
                        <a href="Sair.php">Sair</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>