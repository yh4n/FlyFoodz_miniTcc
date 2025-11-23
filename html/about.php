<?php
require 'config.php';

$q1 = $conn->query("SELECT COUNT(*) AS total_restaurantes FROM restaurantes");
$restaurantes = $q1->fetch_assoc()['total_restaurantes'];

$q2 = $conn->query("SELECT COUNT(*) AS total_itens FROM itens_cardapio");
$itens = $q2->fetch_assoc()['total_itens'];
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="keywords" content="pizza, delivery food, fast food, sushi, take away, chinese, italian food">
    <meta name="description" content="">
    <meta name="author" content="Ansonika">
    <title>FlyFoodz - Sobre</title>

    <!-- Favicons-->
    <link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" type="image/x-icon" href="img/apple-touch-icon-57x57-precomposed.png">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="72x72" href="img/apple-touch-icon-72x72-precomposed.png">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="114x114" href="img/apple-touch-icon-114x114-precomposed.png">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="144x144" href="img/apple-touch-icon-144x144-precomposed.png">
    
    <!-- GOOGLE WEB FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Gochi+Hand&family=Lato:wght@300;400;700;900&display=swap" rel="stylesheet">

    <!-- BASE CSS -->
    <link href="css/animate.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/menu.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/responsive.css" rel="stylesheet">
    <link href="css/elegant_font/elegant_font.min.css" rel="stylesheet">
    <link href="css/fontello/css/fontello.min.css" rel="stylesheet">
    <link href="css/magnific-popup.css" rel="stylesheet">
    <link href="css/pop_up.css" rel="stylesheet">

    <!-- YOUR CUSTOM CSS -->
    <link href="css/custom.css" rel="stylesheet">
    <style>
    .div-bg {
    background: #046a71 !important;
    color: #fff;
}
.h3-bg {
    color: #046a71 !important;
}
.span-bg {
    color: #046a71 !important;
}
    </style>
</head>

<body>

	<div id="preloader">
        <div class="sk-spinner sk-spinner-wave" id="status">
            <div class="sk-rect1"></div>
            <div class="sk-rect2"></div>
            <div class="sk-rect3"></div>
            <div class="sk-rect4"></div>
            <div class="sk-rect5"></div>
        </div>
    </div><!-- End Preload -->

    <?php include 'navbar.php'; ?>

    <section class="parallax-window" id="short" data-parallax="scroll" data-image-src="img/PAPA.png" data-natural-width="1400" data-natural-height="350">
    <div id="subheader">
        <div id="sub_content">
            <h1>Sobre nós</h1>
            <p>Trabalhamos para oferecer a melhor experiência gastronômica possível aos nossos clientes.</p>
        </div>
    </div>
</section>
<br>
<br>
<br>
<hr>

    <div class="main_title">
        <h2 class="nomargin_top">Diferenciais da FlyFoodz</h2>
        <p>
            Qualidade, agilidade e segurança em cada entrega.
        </p>
    </div>

    <div class="row">
        <div class="col-md-6 wow fadeIn" data-wow-delay="0.1s">
            <div class="feature">
                <i class="icon_building"></i>
                <h3 class="h3-bg">+ <?php echo $restaurantes; ?> Restaurantes</h3>
                <p>
                    Uma ampla rede de restaurantes parceiros para atender todos os gostos, estilos e ocasiões.
                </p>
            </div>
        </div>
        <div class="col-md-6 wow fadeIn" data-wow-delay="0.2s">
            <div class="feature">
                <i class="icon_documents_alt"></i>
                <h3 class="h3-bg">+ <?php echo $itens; ?> Itens no cardápio</h3>
                <p>
                    Variedade que impressiona: de refeições rápidas a pratos gourmet, temos o que você procura.
                </p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 wow fadeIn" data-wow-delay="0.3s">
            <div class="feature">
                <i class="icon_bag_alt"></i>
                <h3><span class="span-bg">Entrega</span> ou Retirada</h3>
                <p>
                    Você escolhe: receba onde estiver ou retire no restaurante. Flexibilidade que se adapta à sua rotina.
                </p>
            </div>
        </div>
        <div class="col-md-6 wow fadeIn" data-wow-delay="0.4s">
            <div class="feature">
                <i class="icon_mobile"></i>
                <h3><span class="span-bg">Compatível</span> com celular</h3>
                <p>
                    Faça seus pedidos com praticidade pelo celular ou tablet, a qualquer hora, de qualquer lugar.
                </p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 wow fadeIn" data-wow-delay="0.5s">
            <div class="feature">
                <i class="icon_wallet"></i>
                <h3><span class="span-bg">Pagamento</span> em dinheiro</h3>
                <p>
                    Para sua comodidade, aceitamos pagamento em dinheiro na entrega.
                </p>
            </div>
        </div>
        <div class="col-md-6 wow fadeIn" data-wow-delay="0.6s">
            <div class="feature">
                <i class="icon_creditcard"></i>
                <h3><span class="span-bg">Pagamento com</span> cartão seguro</h3>
                <p>
                    Faça seu pagamento com cartão de forma segura e prática, direto pelo nosso sistema.
                </p>
            </div>
        </div>
    </div>
</div>
<br>
<br>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-6 nopadding features-intro-img">
            <div class="features-bg">
                <div class="features-img">
                    <img src="img/MAOS.png" alt="Entregador e cliente apertando as mãos" class="img-fluid">
                </div>
            </div>
        </div>
        <div class="col-lg-6 nopadding">
            <div class="features-content div-bg">
                <h3>“Excelência em cada detalhe”</h3>
                <p>
                    Nosso compromisso é com a sua satisfação. Desde o pedido até a entrega, buscamos sempre surpreender.
                </p>
                <p>
                    Temos uma equipe preparada, uma plataforma eficiente e uma rede de parceiros de confiança. Conte com a gente para suas refeições do dia a dia.
                </p>
            </div>
        </div>
    </div>
</div>
<br>
<br>
<br>


    <!-- End Content =============================================== -->

    <!-- Footer ================================================== -->
<?php include 'footer.php'; ?>
    <!-- End Footer =============================================== -->

    <div class="layer"></div><!-- Mobile menu overlay mask -->

    <!-- Login modal -->   
    <div class="modal fade" id="login_2" tabindex="-1" role="dialog" aria-labelledby="myLogin" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="background-color: #ffffff; border: 2px solid #025658; border-radius: 10px;">
      <form action="#" class="p-4">
        <div class="text-center mb-4" style="color: #025658; font-size: 32px;">
          <i class="icon_lock_alt"></i>
        </div>
        <input type="text" class="form-control mb-3" placeholder="Usuário" style="border: 1px solid #025658; border-radius: 5px;">
        <input type="password" class="form-control mb-4" placeholder="Senha" style="border: 1px solid #025658; border-radius: 5px;">
        <button type="submit" class="btn w-100" style="background-color: #025658; color: #fff; border: none;">Entrar</button>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="register" tabindex="-1" role="dialog" aria-labelledby="myRegister" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="background-color: #ffffff; border: 2px solid #025658; border-radius: 10px;">
      <form action="#" class="p-4">
        <div class="text-center mb-4" style="color: #025658; font-size: 32px;">
          <i class="icon_lock_alt"></i>
        </div>
        <input type="text" class="form-control mb-2" placeholder="Nome" style="border: 1px solid #025658; border-radius: 5px;">
        <input type="text" class="form-control mb-2" placeholder="Sobrenome" style="border: 1px solid #025658; border-radius: 5px;">
        <input type="email" class="form-control mb-2" placeholder="Email" style="border: 1px solid #025658; border-radius: 5px;">
        <input type="password" class="form-control mb-2" placeholder="Senha" id="password1" style="border: 1px solid #025658; border-radius: 5px;">
        <input type="password" class="form-control mb-4" placeholder="Confirmar Senha" id="password2" style="border: 1px solid #025658; border-radius: 5px;">
        <button type="submit" class="btn w-100" style="background-color: #025658; color: #fff; border: none;">Cadastrar</button>
      </form>
    </div>
  </div>
</div>

<style>
  .modal-content {
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
  }
  .modal input::placeholder {
    color: #555;
  }
  .modal input:focus {
    border-color: #025658;
    box-shadow: 0 0 6px rgba(2, 86, 88, 0.3);
    outline: none;
  }

</style><!-- End Register modal -->
    
     <!-- Search Menu -->
	<div class="search-overlay-menu">
		<span class="search-overlay-close"><i class="icon_close"></i></span>
		<form role="search" id="searchform" method="get">
			<input value="" name="q" type="search" placeholder="Search..." />
			<button type="submit"><i class="icon-search-6"></i>
			</button>
		</form>
	</div>
	<!-- End Search Menu -->
    
<!-- COMMON SCRIPTS -->
<script src="js/jquery-3.5.1.min.js"></script>
<script src="js/common_scripts_min.js"></script>
<script src="js/functions.js"></script>
<script src="assets/validate.js"></script>

</body>
</html>