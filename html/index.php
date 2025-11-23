<?php
require 'config.php';

$sql_restaurantes = $conn->query("SELECT COUNT(*) AS total FROM restaurantes");
$total_restaurantes = ($sql_restaurantes->num_rows > 0) ? $sql_restaurantes->fetch_assoc()['total'] : 0;

$sql_usuarios = $conn->query("SELECT COUNT(*) AS total FROM usuarios");
$total_usuarios = ($sql_usuarios->num_rows > 0) ? $sql_usuarios->fetch_assoc()['total'] : 0;

$sql_pedidos = $conn->query("SELECT COUNT(*) AS total FROM pedidos");
$total_pedidos = ($sql_pedidos->num_rows > 0) ? $sql_pedidos->fetch_assoc()['total'] : 0;

$sql_top = $conn->query("
    SELECT *
    FROM restaurantes
    ORDER BY avaliacao_restaurante DESC
    LIMIT 4
");

$top_restaurantes = [];
if ($sql_top->num_rows > 0) {
    while ($row = $sql_top->fetch_assoc()) {
        $top_restaurantes[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>FlyFoodz - Index</title>

    <!-- Favicons -->
    <link rel="shortcut icon" href="img/logo_principal-removebg-preview.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="img/logo_principal-removebg-preview.ico">
    <link rel="apple-touch-icon" sizes="72x72" href="img/logo_principal-removebg-preview.ico">
    <link rel="apple-touch-icon" sizes="114x114" href="img/logo_principal-removebg-preview.ico">
    <link rel="apple-touch-icon" sizes="144x144" href="img/logo_principal-removebg-preview.ico">

    <!-- Google fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Gochi+Hand&family=Lato:wght@300;400;700;900&display=swap" rel="stylesheet">

    <!-- CSS principais -->
    <link href="css/animate.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/menu.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/responsive.css" rel="stylesheet">

    <link href="css/elegant_font/elegant_font.min.css" rel="stylesheet">
    <link href="css/fontello/css/fontello.min.css" rel="stylesheet">
    <link href="css/magnific-popup.css" rel="stylesheet">
    <link href="css/pop_up.css" rel="stylesheet">
    <link href="css/morphext.css" rel="stylesheet">

    <link href="css/custom.css" rel="stylesheet">
    <style>
        .strip_list:hover h3,
.strip_list:focus h3 {
    color: #046a71 !important;
}

.strip_list .thumb_strip {
    width: 90px !important;
    height: 90px !important;
    overflow: hidden !important;
    padding: 0 !important;
    margin: 0 !important;
    border-radius: 10px !important;
}

.strip_list .thumb_strip img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    object-position: center !important;
}

        </style>
</head>

<body>
<?php include 'navbar.php'; ?>

    <section class="parallax-window" id="home" data-parallax="scroll" data-image-src="img/subheader.png" data-natural-width="1400" data-natural-height="550">
        <div id="subheader">
            <div id="sub_content">

                <h1>FlyFoodz <strong id="js-rotating">Para viagem, Entrega, Rápido</strong></h1>
                <p>
                    Uma solução moderna e acessível que conecta pessoas à boa comida, com rapidez, cuidado e segurança no transporte.
                </p>
            </div><!-- End sub_content -->
        </div><!-- End subheader -->

        <div id="count" class="d-none d-md-block">
            <ul>
                <li><span class="number"><?= $total_restaurantes ?></span> Restaurantes</li>
                <li><span class="number"><?= $total_pedidos ?></span> Pessoas Atendidas</li>
                <li><span class="number"><?= $total_usuarios ?></span> Usuários Registrados</li>
            </ul>
        </div>
    </section>

    <!-- End section -->
    <!-- End SubHeader ============================================ -->

    <!-- Content ================================================== -->
    <div class="container margin_60">
        <div class="main_title">
            <h2 class="nomargin_top">Como funciona</h2>
            <p>
                Rápido, simples e delicioso – do restaurante até você.
            </p>
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="box_home" id="one">
                    <span>1</span>
                    <h3>Busque pelo endereço</h3>
                    <p>
                        Encontre todos os restaurantes disponíveis na sua região.
                    </p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="box_home" id="two">
                    <span>2</span>
                    <h3>Escolha um restaurante</h3>
                    <p>
                        Temos mais de 1000 cardápios online.
                    </p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="box_home" id="three">
                    <span>3</span>
                    <h3>Pagamento com cartão ou dinheiro</h3>
                    <p>
                        É rápido, fácil e totalmente seguro.
                    </p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="box_home" id="four">
                    <span>4</span>
                    <h3>Entrega - Retirada</h3>
                    <p>
                        Está com preguiça? Está voltando para casa?
                    </p>
                </div>
            </div>
        </div><!-- End row -->
        <div id="delivery_time" class="d-none d-sm-block">
            <strong><span>2</span><span>5</span></strong>
            <h4>Os minutos que normalmente leva para entregar!</h4>
        </div>
    </div>
    <!-- End container -->
    <div class="white_bg">
    <div class="container margin_60">
        <div class="main_title">
            <h2 class="nomargin_top">Escolha entre os mais bem avaliados</h2>
            <p>Encontre os melhores restaurantes para sua refeição.</p>
        </div>

        <div class="row">
    <?php
    $sql = $conn->query("
        SELECT *
        FROM restaurantes
        ORDER BY avaliacao_restaurante DESC
        LIMIT 4
    ");

    if ($sql->num_rows > 0) {
        while ($r = $sql->fetch_assoc()) {
            ?>

            <div class="col-lg-6">
                <a href="restaurante.php?id=<?= $r['id_restaurante'] ?>" class="strip_list">
                    <div class="ribbon_1">Top 4</div>

                    <div class="desc">
                        <div class="thumb_strip">
                            <img src="<?= $r['foto_restaurante'] ? $r['foto_restaurante'] : 'img/default_restaurante.png'; ?>"
         alt="Foto do restaurante"
         style="
            width: 150px;
            height: 150px;
            border-radius: 10px;
            object-fit: cover;
            object-position: center;
            display: block;
            margin: 0 auto 15px auto;
         ">

                        </div>

                        <div class="rating">
                            <?php
                            $stars = round($r['avaliacao_restaurante']);
                            for ($i = 1; $i <= 5; $i++) {
                                echo ($i <= $stars) 
                                    ? '<i class="icon_star voted"></i>' 
                                    : '<i class="icon_star"></i>';
                            }
                            ?>
                        </div>

                        <h3><?= $r['nome_restaurante'] ?></h3>

                        <div class="location">
                            <?= $r['cidade_restaurante'] ?> —
                            <span class="opening"><?= $r['horario_restaurante'] ?></span>
                        </div>

                        <ul>
                            <li>Entrega <i class="icon_check_alt2 ok"></i></li>
                        </ul>
                    </div>
                </a>
            </div>

            <?php
        }
    } else {
        echo "<p style='text-align:center;width:100%;'>Nenhum restaurante encontrado.</p>";
    }
    ?>
</div>

    </div>
</div>
    <!-- End white_bg -->
    <div class="high_light" style="background-color: #025658; color: white;">
        <div class="container">
            <h3>Escolha entre mais de <?= $total_restaurantes ?> restaurantes</h3>
            <p>Encontre os melhores restaurantes da sua região com facilidade e rapidez.</p>
            <a href="grid_list.php" style="color: #ffffff; text-decoration: underline;">Ver todos os restaurantes</a>
        </div><!-- End container -->
    </div>
    <!-- End high_light -->
    </div><!-- End container -->

    <!-- Footer ================================================== -->
<?php include 'footer.php'; ?>

    <!-- End Footer =============================================== -->

    <div class="layer"></div><!-- Mobile menu overlay mask -->

    <script src="js/jquery-3.5.1.min.js"></script>
    <script src="js/common_scripts_min.js"></script>
    <script src="js/functions.js"></script>
    <script src="assets/validate.js"></script>

    <script src="js/morphext.min.js"></script>
    <script>
        $("#js-rotating").Morphext({
            animation: "fadeIn",
            separator: ",",
            speed: 2300,
            complete: function() {}
        });
    </script>

</body>

</html>