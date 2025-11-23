<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$foto_perfil = "uploads/default.png";

if (!empty($_SESSION['logado']) && $_SESSION['logado'] === true) {

    if (!empty($_SESSION['foto_usuario'])) {

        $foto_perfil = "uploads/usuarios/" . $_SESSION['foto_usuario'];

    } else {

        if (!empty($_SESSION['tipo_usuario'])) {

            switch (strtolower($_SESSION['tipo_usuario'])) {

                case "admin":
                    $foto_perfil = "uploads/usuarios/foto_admin.png";
                    break;

                case "motorista":
                    $foto_perfil = "uploads/usuarios/foto_motorista.png";
                    break;

                case "restaurante":
                    $foto_perfil = "uploads/usuarios/foto_restaurante.png";
                    break;

                default:
                    $foto_perfil = "uploads/usuarios/default.png";
            }
        }
    }
}
?>
<header class="fixed-top" id="mainHeader">
    <div class="container-fluid">
        <div class="row">
            
            <div class="col-md-4 col-sm-4 col-4">
                <a href="index.php" id="logo" style="text-decoration: none;">
                    <img src="img/Logo_Empresa.png-removebg-preview.png"
                         alt="FlyFoodz"
                         style="height: 100px; width: auto; margin-top: -15px;">
                </a>
            </div>

            <nav class="col-md-8 col-sm-8 col-8">
                
                <a class="cmn-toggle-switch cmn-toggle-switch__htx open_close"
                   href="javascript:void(0);">
                    <span>Menu mobile</span>
                </a>

                <div class="main-menu">
                    
                    <div id="header_menu">
                        <h2 class="menu-title">FlyFoodz</h2>
                    </div>

                    <a href="#" class="open_close" id="close_in">
                        <i class="icon_close"></i>
                    </a>

                    <ul>
                        <?php
                        if (!empty($_SESSION['tipo_usuario'])) {

                            switch (strtolower($_SESSION['tipo_usuario'])) {
                                case 'restaurante':
                                    echo '<li><a href="index_restaurante.php">Painel Restaurante</a></li>';
                                    echo '<li><a href="pedido_restaurante.php">Pedidos Recebidos</a></li>';
                                    break;

                                case 'motorista':
                                    echo '<li><a href="index_motorista.php">Painel Motorista</a></li>';
                                    echo '<li><a href="pedido_motorista.php">Pedidos Disponíveis</a></li>';
                                    break;

                                case 'admin':
                                    echo '<li><a href="index_admin.php">Painel Admin</a></li>';
                                    echo '<li><a href="logout.php" style="color:red; font-weight:bold;">Sair da conta</a></li>';
                                    break;

                                default:
                                    echo '<li><a href="index.php">Início</a></li>';
                                    break;
                            }

                        } else {
                            echo '<li><a href="index.php">Início</a></li>';
                        }
                        ?>

                        <?php
                        $ocultarMenus = false;

                        if (!empty($_SESSION['tipo_usuario'])) {
                            $tipo = strtolower($_SESSION['tipo_usuario']);
                            if ($tipo === 'admin' || $tipo === 'motorista' || $tipo === 'restaurante') {
                                $ocultarMenus = true;
                            }
                        }
                        ?>

                        <?php if (!$ocultarMenus): ?>
                            <li><a href="grid_list.php">Restaurantes</a></li>

                            <li class="submenu">
                                <a href="javascript:void(0);" class="show-submenu">
                                    Trabalhe Conosco <i class="icon-down-open-mini"></i>
                                </a>
                                <ul>
                                    <li><a href="submit_driver.php">Trabalhe como Motorista</a></li>
                                    <li><a href="submit_restaurant.php">Cadastre seu Restaurante</a></li>
                                </ul>
                            </li>

                            <li class="submenu">
                                <a href="javascript:void(0);" class="show-submenu">
                                    Outros <i class="icon-down-open-mini"></i>
                                </a>
                                <ul>
                                    <li><a href="faq.php">Perguntas frequentes</a></li>
                                    <li><a href="about.php">Sobre nós</a></li>
                                    <li><a href="contacts.php">Contatos</a></li>
                                </ul>
                            </li>
                        <?php endif; ?>

                        <?php if (!empty($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] == "user"): ?>
                            <li>
                                <a href="card.php">
                                    <i class="icon_bag_alt"></i> Carrinho
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if (empty($_SESSION['logado'])): ?>
                            <li class="submenu">
                                <a href="javascript:void(0);" class="show-submenu">
                                    Conta <i class="icon-down-open-mini"></i>
                                </a>
                                <ul>
                                    <li><a href="login.php">Entrar</a></li>
                                    <li><a href="cadastrar.php">Cadastre-se</a></li>
                                </ul>
                            </li>
                        <?php endif; ?>

                        <?php if (!empty($_SESSION['logado'])): ?>

                            <?php
                            $foto_perfil = $foto_perfil ?? 'img/default_user.png';
                            ?>

                            <li class="nav-user">
                                <a href="painel_usuario.php">
                                    <img src="<?= $foto_perfil ?>" class="avatar-nav" alt="Usuário">
                                </a>
                            </li>
                        <?php endif; ?>

                    </ul>
                </div>
            </nav>
        </div>
    </div>
</header>

<style>
#mainHeader {
    background-color: #024d52ff;
    transition: background-color 0.3s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}

#mainHeader ul li a {
    color: black !important;
    font-weight: 600;
}

#mainHeader ul li a:hover {
    color: #585858 !important;
}

#mainHeader.scrolled {
    background-color: #00767eff;
}

.avatar-nav {
    width: 60px;
    height: 60px;
    border-radius: 999px !important;
    object-fit: cover;
    border: 3px solid #ffffff;
    box-shadow: 0 0 0 4px #024d52ff;
    background: #fff;
    transition: transform 0.2s ease;
}

.avatar-nav:hover {
    transform: scale(1.15);
}
</style>
