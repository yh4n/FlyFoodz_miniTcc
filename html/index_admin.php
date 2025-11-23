<?php
session_start();
require 'config.php';

if ($_SESSION['tipo_usuario'] !== 'admin') {
     header("Location: login.php"); exit; }

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>FlyFoodz - Painel Admin</title>

    <!-- Favicons-->
    <link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon">

    <!-- GOOGLE WEB FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700;900&display=swap" rel="stylesheet">

    <!-- BASE CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/menu.css" rel="stylesheet">
    <link href="css/responsive.css" rel="stylesheet">
    <link href="css/elegant_font/elegant_font.min.css" rel="stylesheet">
    <link href="css/fontello/css/fontello.min.css" rel="stylesheet">

    <!-- CUSTOM -->
    <link href="css/custom.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6f8;
        }

        .dashboard-container {
            max-width: 1100px;
            margin: 120px auto;
            padding: 20px;
        }

        h2 {
            font-weight: 800;
            margin-bottom: 35px;
            text-align: center;
            font-size: 50px;
            color: #032629ff !important;
        }

        .card-option {
            background: #fff;
            border-radius: 16px;
            padding: 35px 25px;
            text-align: center;
            transition: 0.3s ease;
            border: 1px solid #e8e8e8;
            cursor: pointer;
        }

        .card-option:hover {
            transform: translateY(-5px);
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.07);
        }

        .card-option i {
            font-size: 55px;
            margin-bottom: 15px;
            color: #ff4d4dff;
        }

        .card-option h4 {
            font-weight: 800;
            margin-top: 15px;
            font-size: 22px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
        }

        @media(max-width: 768px) {
            .dashboard-container {
                margin-top: 80px;
            }
        }
        .i-bg{
            color: #046a71 !important;
        }
        .m-bg{
            padding: 25px 30px;
            height: auto;
        }
    </style>
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="dashboard-container">

        <h2>Gerenciamento do Sistema</h2>
        <hr>
        <br>
        <br>

        <div class="grid">

            <!-- Usuários -->
            <a href="admin_usuario_listar.php" style="text-decoration:none; color:inherit;">
                <div class="card-option">
                    <i class="icon_profile i-bg"></i>
                    <h4>Usuários</h4>
                    <p>Gerencie usuários ADMIN e USER.</p>
                </div>
            </a>

            <!-- Restaurantes -->
            <a href="admin_restaurante_listar.php" style="text-decoration:none; color:inherit;">
                <div class="card-option">
                    <i class="icon_book_alt i-bg"></i>
                    <h4>Restaurantes</h4>
                    <p>Cadastre, edite e remova restaurantes.</p>
                </div>
            </a>

            <!-- Motoristas -->
            <a href="admin_motorista_listar.php" style="text-decoration:none; color:inherit;">
                <div class="card-option m-bg">
                    <i class="icon-truck i-bg"></i>
                    <h4>Motoristas</h4>
                    <p>Controle motoristas agora mesmo.</p>
                </div>
            </a>

        </div>

    </div>

</body>

</html>
