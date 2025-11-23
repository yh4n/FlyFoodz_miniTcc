<?php
session_start();
require 'config.php';

if (!isset($_GET['id'])) {
    echo "Pedido inválido.";
    exit;
}

$idPedido = intval($_GET['id']);

$sql = $conn->prepare("
    SELECT p.*, u.nome_usuario
    FROM pedidos p
    JOIN usuarios u ON p.usuario_id = u.id
    WHERE p.id_pedido = ?
");
$sql->bind_param("i", $idPedido);
$sql->execute();
$pedido = $sql->get_result()->fetch_assoc();

if (!$pedido) {
    echo "Pedido não encontrado.";
    exit;
}
$itensSQL = $conn->prepare("
    SELECT nome_item_pedido, preco_item_pedido, quantidade_item_pedido
    FROM itens_pedido
    WHERE pedido_id = ?
");
$itensSQL->bind_param("i", $idPedido);
$itensSQL->execute();
$itens = $itensSQL->get_result();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Pedido #<?= $idPedido ?></title> 

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/menu.css" rel="stylesheet">
    <link href="css/responsive.css" rel="stylesheet">
    <link href="css/elegant_font/elegant_font.min.css" rel="stylesheet">
    <link href="css/fontello/css/fontello.min.css" rel="stylesheet">

<style>
body {
    background:#f5f5f5;
}

.navbar-custom {
    background-color:#046a71;
    padding:12px;
}
.navbar-custom a {
    color:white;
    font-weight:bold;
    font-size:18px;
}

.card-pedido {
    background:white;
    border-radius:12px;
    padding:25px;
    box-shadow:0 2px 7px rgba(0,0,0,0.1);
    margin-top:25px;
}

.titulo {
    font-size:24px;
    font-weight:bold;
    color:#046a71;
    margin-bottom:20px;
}

.item-box {
    border-bottom:1px solid #ddd;
    padding:10px 0;
}

.item-box:last-child {
    border-bottom:0;
}

.total {
    font-size:20px;
    font-weight:bold;
    color:#03545a;
    margin-top:20px;
}
</style>
</head>

<body>

<?php include 'navbar.php'; ?>
<br>
<br>
<br>
<br>
<br>

<div class="container">

<div class="card-pedido">

    <div class="titulo">Pedido #<?= $idPedido ?></div>

    <h5>CLIENTE</h5>
    <p><b>Nome:</b> <?= htmlspecialchars($pedido['nome_usuario']) ?></p>

    <hr>

    <h5>Itens do Pedido</h5>

    <?php while ($i = $itens->fetch_assoc()): ?>
        <div class="item-box">
            <b><?= htmlspecialchars($i['nome_item_pedido']) ?></b><br>
            Quantidade: <?= $i['quantidade_item_pedido'] ?><br>
            Preço unitário: R$ <?= number_format($i['preco_item_pedido'], 2, ',', '.') ?>
        </div>
    <?php endwhile; ?>

    <div class="total">
        Total: R$ <?= number_format($pedido['valor'], 2, ',', '.') ?>
    </div>

</div>

</div>

</body>
</html>