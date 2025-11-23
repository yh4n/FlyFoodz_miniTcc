<?php
require 'config.php';

$sql = $conn->query("SELECT * FROM restaurantes ORDER BY avaliacao_restaurante DESC");
$restaurantes = $sql->fetch_all(MYSQLI_ASSOC);

function estrelas($nota) {
    if ($nota === null || $nota === "" || $nota == 0) {
        return '<span style="color:#777;">Sem avaliações</span>';
    }

    $html = "";
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $nota) {
            $html .= '<i class="icon_star voted"></i>';
        } else {
            $html .= '<i class="icon_star"></i>';
        }
    }
    return $html;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>FlyFoodz - Lista</title>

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

        .strip_list h3,
        .strip_list:hover h3 {
            color: #222 !important;
        }

        .side-box {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }

        .side-box h4 {
            font-weight: bold;
            margin-bottom: 15px;
        }

        .side-btn {
            width: 100%;
            display: block;
            padding: 10px 15px;
            background: #f5f5f5;
            border-radius: 8px;
            margin-bottom: 10px;
            text-align: left;
            color: #333;
            transition: 0.2s;
        }

        .side-btn:hover {
            background: #e6e6e6;
            color: #111;
        }
		.elegante-box {
    background: #ffffff;
    padding: 28px 22px;
    border-radius: 14px;
    border: 1px solid #e7e7e7;
    box-shadow: 0 6px 15px rgba(0,0,0,0.05);
}

.elegante-box h4 {
    font-size: 20px;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 12px;
    letter-spacing: -0.3px;
}

.elegante-box p {
    color: #555;
    font-size: 15px;
    line-height: 1.7;
    margin: 0;
}
.strip_list.grid .desc {
    background: #dcdfdcff !important;
    border-radius: 10px;
    padding: 15px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    transition: .2s;
}

    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<section class="parallax-window" id="short" data-parallax="scroll"
         data-image-src="img/PAPA.png" data-natural-width="1400" data-natural-height="350">
    <div id="subheader">
        <div id="sub_content">
            <h1><?php echo count($restaurantes); ?> Restaurantes perto de você</h1>
            <div><i class="icon_pin"></i> Av. Universitária, 345 – Criciúma – SC</div>
        </div>
    </div>
</section>

<div class="container margin_60_35">
    <div class="row">

        <div class="col-lg-3">
    <div class="side-box elegante-box">
        <h4>Saiba mais sobre nós</h4>
        <p>
            Trabalhamos diariamente para oferecer uma experiência gastronômica
            prática, rápida e confiável. Nosso objetivo é aproximar você dos
            melhores sabores da cidade, com qualidade e cuidado em cada detalhe.
        </p>
    </div>
</div>


        <div class="col-lg-9">
            <div class="row">

                <?php foreach ($restaurantes as $r): ?>
                <div class="col-md-6 wow zoomIn">
                    <a class="strip_list grid" href="restaurante.php?id=<?= $r['id_restaurante'] ?>">
                        <div class="desc">

                            <div id="thumb">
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


                            <h3><?= $r['nome_restaurante'] ?></h3>

                            <div class="location">
                                <?= $r['cidade_restaurante'] ?> <br>
                                <span class="opening"><?= $r['horario_restaurante'] ?></span>
                            </div>

                        </div>
                    </a>
                </div>
                <?php endforeach; ?>

            </div>
        </div>

    </div>
</div>

<?php include 'footer.php'; ?>


<script src="js/jquery-3.5.1.min.js"></script>
<script src="js/common_scripts_min.js"></script>
<script src="js/functions.js"></script>

</body>
</html>
