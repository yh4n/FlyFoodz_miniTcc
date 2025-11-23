<?php
session_start();
require 'config.php';

if (!isset($_GET['id'])) {
    die("Restaurante inválido!");
}

$id = intval($_GET['id']);

$sql = $conn->prepare("SELECT * FROM restaurantes WHERE id_restaurante = ?");
$sql->bind_param("i", $id);
$sql->execute();
$restaurante = $sql->get_result()->fetch_assoc();

if (!$restaurante) {
    die("Restaurante não encontrado!");
}

$sql_itens = $conn->prepare("SELECT * FROM itens_cardapio WHERE restaurante_id = ?");
$sql_itens->bind_param("i", $id);
$sql_itens->execute();
$cardapio = $sql_itens->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($restaurante['nome_restaurante']) ?> - Cardápio</title>

    <link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Gochi+Hand&family=Lato:wght@300;400;700;900&display=swap" rel="stylesheet">

    <link href="css/animate.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/menu.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/responsive.css" rel="stylesheet">
    <link href="css/elegant_font/elegant_font.min.css" rel="stylesheet">
    <link href="css/fontello/css/fontello.min.css" rel="stylesheet">
    <link href="css/magnific-popup.css" rel="stylesheet">
    <link href="css/pop_up.css" rel="stylesheet">
    <link href="css/skins/square/grey.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">

    <style>
        .item-card { border-radius: 10px; padding: 15px; background: #fff; box-shadow: 0 3px 10px rgba(0,0,0,0.08); margin-bottom: 20px; }
        .item-card img { width: 100%; height: 160px; object-fit: cover; margin-bottom: 10px; }
        .btn-add { background: #025658; color: #fff; border-radius: 8px; width: 100%; padding: 10px; }
        .btn-add:hover { background: #046a71; }
        .restaurante-header img { width: 100%; height: 260px;}
        .h2-bg {
            background: #046a71 !important;
            color: #fff;
            padding: 12px;
            border-radius: 6px;
        }
        .star {
            cursor: pointer;
            font-size: 28px;
            color: #ccc;
        }
        .star.voted {
            color: #feca57;
        }
                .button-bg {
        background: #046a71 !important;
        color: #fff;
        padding: 12px;
        border-radius: 6px;
        }
    </style>
</head>

<body>

<?php include 'navbar.php'; ?>
<br>
<br>
<br>
<br>

<section class="parallax-window"
    data-parallax="scroll"
    data-image-src="img/PAPA.png"
    data-natural-width="1400"
    data-natural-height="470">

    <div id="subheader">
        <div id="sub_content">

            <div id="thumb">
                <img src="<?= $restaurante['foto_restaurante'] ?>" 
                     alt="Foto" 
                     style="
                        width: 150px;
                        height: 150px;
                        border-radius: 10px;
                        object-fit: cover;
                        object-position: center;
                     ">
            </div>

            <div class="rating">
                <?php
                    $stars = intval($restaurante['avaliacao_restaurante']);
                    for ($i = 1; $i <= 5; $i++) {
                        echo $i <= $stars 
                            ? '<i class="icon_star voted"></i>' 
                            : '<i class="icon_star"></i>';
                    }
                ?>
            </div>

            <h1><?= htmlspecialchars($restaurante['nome_restaurante']) ?></h1>

            <div>
                <em><?= htmlspecialchars($restaurante['descricao_restaurante']) ?></em>
            </div>

            <div>
                <i class="icon_pin"></i> 
                <?= htmlspecialchars($restaurante['cidade_restaurante']) ?>
            </div>

        </div>
    </div>

</section>

<hr>

<div class="col-lg-6 offset-lg-3">
    <div class="box_style_2" id="main_menu">


            <?php if (isset($_SESSION['id'])): ?>
    <div style="text-align:center; width:100%; margin-top:15px;">
        <form action="avaliar_restaurante.php" method="POST" id="formAvaliacao" style="display:inline-block;">
            <input type="hidden" name="restaurante_id" value="<?= $restaurante['id_restaurante'] ?>">
            <input type="hidden" name="nota" id="notaInput" value="0">

            <div class="stars" style="cursor:pointer; font-size:22px; margin-bottom:10px;">
                <i class="icon_star star" data-value="1"></i>
                <i class="icon_star star" data-value="2"></i>
                <i class="icon_star star" data-value="3"></i>
                <i class="icon_star star" data-value="4"></i>
                <i class="icon_star star" data-value="5"></i>
            </div>

            <button type="submit" class="btn_1 button-bg">Avaliar</button>
        </form>
    </div>

    <script>
    document.querySelectorAll('.star').forEach(star => {
        star.addEventListener('click', function() {

            let valor = this.getAttribute("data-value");
            document.getElementById("notaInput").value = valor;

            document.querySelectorAll('.star').forEach(s => s.classList.remove('voted'));

            for (let i = 1; i <= valor; i++) {
                document.querySelector('.star[data-value="'+i+'"]').classList.add('voted');
            }

        });
    });
    </script>
<?php else: ?>
    <p style="text-align:center;"><b>Faça login para avaliar este restaurante.</b></p>
<?php endif; ?>

            <br>
            <br>



        <h2 class="inner h2-bg">Cardápio</h2>

        <h3 class="nomargin_top">Pratos da casa</h3>
        <p>"Comece sua experiência com sabores incríveis!"</p>

        <table class="table table-striped cart-list">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Preço</th>
                    <th>Adicionar</th>
                </tr>
            </thead>
            <tbody>

                <?php foreach ($cardapio as $item): ?>
                <tr>
                    <td>
                        <figure class="thumb_menu_list">
                            <img src="<?= $item['foto_item'] ?>" alt="">
                        </figure>

                        <h5><?= htmlspecialchars($item['nome_item']) ?></h5>
                        <p style="font-size:13px; margin:0;"><?= htmlspecialchars($item['descricao_item']) ?></p>
                    </td>

                    <td>
                        <strong>R$ <?= number_format($item['preco_item'], 2, ',', '.') ?></strong>
                    </td>

                    <td class="options">
                        <form action="pedido_adicionar.php" method="POST" style="margin:0;">
                            <input type="hidden" name="restaurante_id" value="<?= $id ?>">
                            <input type="hidden" name="item_id" value="<?= $item['id_item'] ?>">
                            <input type="hidden" name="item_nome" value="<?= htmlspecialchars($item['nome_item']) ?>">
                            <input type="hidden" name="item_preco" value="<?= $item['preco_item'] ?>">

                            <button type="submit" style="
                                border: none; 
                                color: #046a71; 
                                border-radius: 8px; 
                                width: 40px; 
                                height: 40px;
                                font-size: 20px;
                                display:flex;
                                align-items:center;
                                justify-content:center;
                            ">
                                <i class="icon_plus_alt2"></i>
                            </button>
                        </form>
                    </td>

                </tr>
                <?php endforeach; ?>

                <?php if (count($cardapio) == 0): ?>
                <tr><td colspan="3">Nenhum item cadastrado.</td></tr>
                <?php endif; ?>

            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>

<script src="js/jquery-3.5.1.min.js"></script>
<script src="js/common_scripts_min.js"></script>
<script src="js/functions.js"></script>
<script src="assets/validate.js"></script>
<script src="js/cat_nav_mobile.js"></script>
<script>$('#cat_nav').mobileMenu();</script>

</body>
</html>
