<?php
session_start();
require 'config.php';

if (!isset($_SESSION['id']) || $_SESSION['tipo_usuario'] !== 'user') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['cliente_temp'] = [
        'nome' => $_POST['nome_cliente'] ?? '',
        'telefone' => $_POST['telefone_cliente'] ?? '',
        'endereco' => $_POST['endereco_cliente'] ?? '',
        'cidade' => $_POST['cidade_cliente'] ?? '',
        'cep' => $_POST['cep_cliente'] ?? '',
        'observacao' => $_POST['observacao'] ?? '',
    ];
}

$usuario_id = intval($_SESSION['id']);
$stmt = $conn->prepare("
    SELECT c.id AS carrinho_id, i.id_item, i.nome_item, i.preco_item, i.foto_item, i.restaurante_id, c.quantidade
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

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>FlyFoodz - Pagamento</title>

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

<section id="short" style="background: #000; padding: 40px 0;">
    <div id="subheader"><div id="sub_content"><h1>Pagamento</h1></div></div>
</section>

<div class="container margin_60_35">
    <div class="row">
        <div class="col-lg-6 offset-lg-1">
            <div class="box_style_2">
                <h2 class="inner h2-bg">Formas de pagamento</h2>
                <form method="post" action="pedido_salvar.php">

                    <div class="form-group">
                        <label>Nome no cartão</label>
                        <input type="text" class="form-control" name="name_card_order" placeholder="Nome completo">
                    </div>

                    <div class="form-group">
                        <label>Número do cartão</label>
                        <input type="text" id="card_number" name="card_number" class="form-control" placeholder="1111 2222 3333 4444">
                    </div>

                    <input type="hidden" name="subtotal" value="<?= $subtotal ?>">
                    <input type="hidden" name="taxa_total" value="<?= $taxa_total_estimada ?>">
                    <input type="hidden" name="total" value="<?= $total ?>">

                    <p class="text-center">
                        <button type="submit" class="btn_full p-bg">Finalizar pedido</button>
                    </p>
                </form>
            </div>
        </div>

        <div class="col-lg-3">
            <div class="theiaStickySidebar">
                <div id="cart_box">
                    <h3>Seu pedido <i class="icon_cart_alt float-right"></i></h3>
                    <table class="table table_summary">
                        <tbody>
                            <?php if (empty($cart_items)): ?>
                                <tr><td colspan="2">Carrinho vazio.</td></tr>
                            <?php else: foreach($cart_items as $c): ?>
                                <tr>
                                    <td><strong><?= intval($c['quantidade']) ?>x</strong> <?= htmlspecialchars($c['nome_item']) ?></td>
                                    <td><strong class="float-right">R$ <?= number_format($c['preco_item'] * $c['quantidade'],2,',','.') ?></strong></td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>

                    <hr>
                    <table class="table table_summary">
                        <tbody>
                            <tr><td>Subtotal <span class="float-right">R$ <?= number_format($subtotal,2,',','.') ?></span></td></tr>
                            <tr><td>Taxa estimada <span class="float-right">R$ <?= number_format($taxa_total_estimada,2,',','.') ?></span></td></tr>
                            <tr><td class="total">TOTAL <span class="float-right">R$ <?= number_format($total,2,',','.') ?></span></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
