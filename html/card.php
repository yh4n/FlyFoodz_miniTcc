<?php
session_start();
require 'config.php';

if (!isset($_SESSION['id']) || $_SESSION['tipo_usuario'] !== 'user') {
    header("Location: login.php");
    exit;
}

$usuario_id = intval($_SESSION['id']);
$stmt = $conn->prepare("
    SELECT c.id AS carrinho_id, i.id_item, i.nome_item, i.descricao_item, i.preco_item, i.foto_item, i.restaurante_id, c.quantidade
    FROM carrinho c
    JOIN itens_cardapio i ON c.item_id = i.id_item
    WHERE c.usuario_id = ?
");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$res = $stmt->get_result();
$cart_items = $res->fetch_all(MYSQLI_ASSOC);
$subtotal = 0.0;
$rest_ids = [];
foreach ($cart_items as $it) {
    $subtotal += floatval($it['preco_item']) * intval($it['quantidade']);
    $rest_ids[$it['restaurante_id']] = true;
}
$distinct_restaurants = count($rest_ids);

$taxa_por_pedido = 5.00;
$taxa_total_estimada = $taxa_por_pedido * max(1, $distinct_restaurants);
$total = $subtotal + $taxa_total_estimada;

$userStmt = $conn->prepare("SELECT nome_usuario, email_usuario, foto_usuario FROM usuarios WHERE id = ?");
$userStmt->bind_param("i", $usuario_id);
$userStmt->execute();
$userRow = $userStmt->get_result()->fetch_assoc();

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>FlyFoodz - Dados_Carrinho</title>
    
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/menu.css" rel="stylesheet">
    <link href="css/responsive.css" rel="stylesheet">
    <link href="css/elegant_font/elegant_font.min.css" rel="stylesheet">
    <link href="css/fontello/css/fontello.min.css" rel="stylesheet">

    <style>
        .h2-bg {
    background: #046a71 !important;
    color: #fff;
    padding: 12px;
    border-radius: 6px;
}
        .p-bg {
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

<section id="short" style="background: #000; padding: 40px 0;">
    <div id="subheader">
        <div id="sub_content">
            <h1 style="color: #fff;">Faça seu pedido</h1>
            <div class="bs-wizard row">
                <div class="col-4 bs-wizard-step active">
                    <div class="text-center bs-wizard-stepnum"><strong>1.</strong> Seus dados</div>
                    <div class="progress"><div class="progress-bar"></div></div>
                    <a href="#0" class="bs-wizard-dot"></a>
                </div>
                <div class="col-4 bs-wizard-step disabled">
                    <div class="text-center bs-wizard-stepnum"><strong>2.</strong> Pagamento</div>
                    <div class="progress"><div class="progress-bar"></div></div>
                    <a href="card2.php" class="bs-wizard-dot"></a>
                </div>
                <div class="col-4 bs-wizard-step disabled">
                    <div class="text-center bs-wizard-stepnum"><strong>3.</strong> Finalizar</div>
                    <div class="progress"><div class="progress-bar"></div></div>
                    <a href="card3.php" class="bs-wizard-dot"></a>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container margin_60_35">
    <div class="row">
        <div class="col-lg-3">
            <div class="box_style_2 info d-none d-sm-block">
                <h4 class="nomargin_top">Tempo de entrega <i class="icon_clock_alt float-right"></i></h4>
                <p>Seu pedido será entregue rapidamente, no horário selecionado durante o checkout.</p>
                <hr>
                <h4>Pagamento seguro <i class="icon_creditcard float-right"></i></h4>
                <p>Utilizamos sistemas de pagamento seguros e confiáveis.</p>
            </div>
        </div>

        <div class="col-lg-6">
            <form method="post" action="card2.php" id="form_order">
            <div class="box_style_2" id="order_process">
                <h2 class="inner h2-bg">Detalhes do seu pedido</h2>

                <div class="form-group">
                    <label>Nome</label>
                    <input type="text" class="form-control" name="nome_cliente" placeholder="Nome" value="<?= htmlspecialchars($userRow['nome_usuario'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label>Telefone/Celular</label>
                    <input type="text" id="tel_order" name="telefone_cliente" class="form-control" placeholder="Telefone/Celular" required>
                </div>

                <div class="form-group">
                    <label>Endereço completo</label>
                    <input type="text" id="address_order" name="endereco_cliente" class="form-control" placeholder="Seu endereço completo" required>
                </div>

                <div class="row">
                    <div class="col-md-6 col-sm-6">
                        <div class="form-group">
                            <label>Cidade</label>
                            <input type="text" id="city_order" name="cidade_cliente" class="form-control" placeholder="Sua cidade" required>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-6">
                        <div class="form-group">
                            <label>CEP</label>
                            <input type="text" id="pcode_oder" name="cep_cliente" class="form-control" placeholder="Seu CEP" required>
                        </div>
                    </div>
                </div>

                <hr>
                <div class="form-group">
                    <label>Observações para o restaurante</label>
                    <textarea class="form-control" style="height:120px" placeholder="Ex: alergias, troco..." name="observacao"></textarea>
                </div>

                <hr>
                <p class="text-center"><button type="submit" class="btn_full p-bg">Continuar para pagamento</button></p>
            </div>
            </form>
        </div>

        <div class="col-lg-3" id="sidebar">
            <div class="theiaStickySidebar">
                <div id="cart_box">
                    <h3>Seu pedido <i class="icon_cart_alt float-right"></i></h3>
                    <table class="table table_summary">
                        <tbody>
                        <?php if (count($cart_items) === 0): ?>
                            <tr><td colspan="2">Seu carrinho está vazio.</td></tr>
                        <?php else: ?>
                            <?php foreach ($cart_items as $c): ?>
                                <tr>
                                    <td>
                                        <a href="carrinho_remover.php?id=<?= $c['carrinho_id'] ?>" class="remove_item"><i class="icon_minus_alt"></i></a>
                                        <strong><?= intval($c['quantidade']) ?>x</strong> <?= htmlspecialchars($c['nome_item']) ?>
                                    </td>
                                    <td><strong class="float-right">R$ <?= number_format($c['preco_item'] * $c['quantidade'], 2, ',', '.') ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>

                    <hr>
                    <table class="table table_summary">
    <tbody>
        <tr>
            <td>Subtotal 
                <span class="float-right">R$ <?= number_format($subtotal,2,',','.') ?></span>
            </td>
        </tr>

        <tr>
            <td>Taxa Entrega 
                <span class="float-right">R$ <?= number_format($taxa_total_estimada,2,',','.') ?></span>
            </td>
        </tr>

        <tr>
            <td class="total">TOTAL 
                <span class="float-right">R$ <?= number_format($total,2,',','.') ?></span>
            </td>
        </tr>
    </tbody>
</table>

                    <hr>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<script src="js/common_scripts_min.js"></script>
<script src="js/main.js"></script>
<script src="js/jquery-3.5.1.min.js"></script>
<script src="js/functions.js"></script>
</body>
</html>
