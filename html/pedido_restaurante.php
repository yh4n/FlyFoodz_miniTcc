<?php
session_start();
require 'config.php';

if (!isset($_SESSION['logado']) || $_SESSION['tipo_usuario'] !== 'restaurante') {
    header("Location: login.php");
    exit;
}

$idRestaurante = intval($_SESSION['id_restaurante']);


$sql = $conn->prepare("
    SELECT p.*, u.nome_usuario 
    FROM pedidos p
    JOIN usuarios u ON p.usuario_id = u.id
    WHERE p.restaurante_id = ?
");
$sql->bind_param("i", $idRestaurante);
$sql->execute();
$lista = $sql->get_result();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>FlyFoodz - Pedido_Restaurante</title>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/menu.css" rel="stylesheet">
    <link href="css/responsive.css" rel="stylesheet">
    <link href="css/elegant_font/elegant_font.min.css" rel="stylesheet">
    <link href="css/fontello/css/fontello.min.css" rel="stylesheet">

<style>
body {
    background-color:#f7f7f7;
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

.pedido-box {
    background:white;
    border:1px solid #dadada;
    padding:20px;
    margin-bottom:18px;
    border-radius:10px;
    box-shadow:0 2px 5px rgba(0,0,0,0.08);
}

.pedido-header {
    font-size:18px;
    font-weight:bold;
    color:#046a71;
    margin-bottom:8px;
}

.btn-ver {
    background:#03545a;
    color:white;
    border:none;
    padding:6px 12px;
    border-radius:5px;
}

.btn-status {
    margin-top:8px;
    background-color:#046a71;
    color:#fff;
    border:none;
    padding:6px 12px;
    border-radius:5px;
}

.desativado {
    background:#777 !important;
}
</style>
</head>

<body>
<?php include 'navbar.php'; ?>
<br>
<br>
<div class="container mt-4">

<h2 class="mb-4">Pedidos Recebidos</h2>

<?php if ($lista->num_rows === 0): ?>
    <p>Nenhum pedido encontrado.</p>
<?php endif; ?>

<?php while ($p = $lista->fetch_assoc()): ?>
<div class="pedido-box">

    <div class="pedido-header">
        Pedido #<?= $p['id_pedido'] ?> — Cliente: <?= htmlspecialchars($p['nome_usuario']) ?>
    </div>

    <div><b>Total:</b> R$ <?= number_format($p['valor'], 2, ',', '.') ?></div>
    <div><b>Status:</b> <?= htmlspecialchars($p['status']) ?></div>
<br>
    <a href="ver_pedido.php?id=<?= $p['id_pedido'] ?>" class="btn-ver mt-2">Ver Pedido</a>

    <form action="pedido_status.php" method="post" class="mt-3">
    <input type="hidden" name="id" value="<?= $p['id_pedido'] ?>">

    <select name="status" class="form-control" <?= $p['status'] === 'ENTREGUE' ? 'disabled' : '' ?>>
        <option value="EM PREPARACAO" <?= $p['status']=='EM PREPARACAO' ? 'selected' : '' ?>>EM PREPARAÇÃO</option>
        <option value="A CAMINHO" <?= $p['status']=='A CAMINHO' ? 'selected' : '' ?>>PRONTO PARA ENTREGA / A CAMINHO</option>
    </select>

    <button type="submit" class="btn-status" <?= $p['status'] === 'ENTREGUE' ? 'disabled class="desativado"' : '' ?>>Atualizar</button>
</form>


</div>
<?php endwhile; ?>

</div>
</body>
</html>
