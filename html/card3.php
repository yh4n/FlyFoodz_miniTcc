<?php
session_start();
require 'config.php';

if (
    !isset($_SESSION['id']) ||
    !in_array($_SESSION['tipo_usuario'], ['user', 'USER', 'usuario'])){
    header("Location: login.php");
    exit;
}

$usuario_id = intval($_SESSION['id']);
$pedido_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$pedido_id) {
    $list = $_SESSION['last_pedidos'] ?? [];
    $pedido_id = $list[0] ?? 0;
    if (!$pedido_id) {
        die("Pedido não localizado.");
    }
}

$stmt = $conn->prepare("SELECT * FROM pedidos WHERE id_pedido = ?");
$stmt->bind_param("i", $pedido_id);
$stmt->execute();
$pedido = $stmt->get_result()->fetch_assoc();
if (!$pedido) die("Pedido não encontrado.");

if ($pedido['usuario_id'] != $usuario_id && $_SESSION['tipo_usuario'] !== 'ADMIN') {
    die("Você não pode ver esse pedido.");
}

$stmt2 = $conn->prepare("SELECT * FROM itens_pedido WHERE pedido_id = ?");
$stmt2->bind_param("i", $pedido_id);
$stmt2->execute();
$itens = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>FlyFoodz - Pedido #<?= $pedido_id ?></title>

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
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<section id="short" style="background: #000; padding: 40px 0;">
    <div id="subheader"><div id="sub_content"><h1>Pedido #<?= $pedido_id ?></h1></div></div>
</section>

<div class="container margin_60_35">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="box_style_2">
                <h2 class="inner h2-bg">Status: <?= htmlspecialchars($pedido['status']) ?></h2>

                <p><strong>Data:</strong> <?= $pedido['created_at'] ?></p>
                <p><strong>Restaurante:</strong> 
                    <?php
                        $rstmt = $conn->prepare("SELECT nome_restaurante FROM restaurantes WHERE id_restaurante = ?");
                        $rstmt->bind_param("i", $pedido['restaurante_id']);
                        $rstmt->execute();
                        $rname = $rstmt->get_result()->fetch_assoc();
                        echo htmlspecialchars($rname['nome_restaurante'] ?? '—');
                    ?>
                </p>

                <h4>Itens</h4>
                <table class="table table-striped nomargin">
                    <tbody>
                        <?php foreach ($itens as $it): ?>
                        <tr>
                            <td><strong><?= intval($it['quantidade_item_pedido']) ?>x</strong> <?= htmlspecialchars($it['nome_item_pedido']) ?></td>
                            <td><strong class="float-right">R$ <?= number_format($it['preco_item_pedido'] * $it['quantidade_item_pedido'],2,',','.') ?></strong></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr><td class="total_confirm">TOTAL</td><td class="total_confirm"><span class="float-right">R$ <?= number_format($pedido['valor'],2,',','.') ?></span></td></tr>
                    </tbody>
                </table>

                <hr>
                <?php if ($pedido['status'] === 'EM PREPARACAO' && $_SESSION['tipo_usuario'] === 'USER' && $pedido['usuario_id'] == $usuario_id): ?>
                    <form method="post" action="pedido_excluir.php" onsubmit="return confirm('Tem certeza que deseja cancelar este pedido?');">
                        <input type="hidden" name="id_pedido" value="<?= $pedido_id ?>">
                        <button class="btn btn-danger">Cancelar pedido</button>
                    </form>
                <?php endif; ?>

                <br>
                <?php if ($_SESSION['tipo_usuario'] === 'RESTAURANTE' && $_SESSION['id_restaurante'] == $pedido['restaurante_id']): ?>
                    <?php if ($pedido['status'] === 'EM PREPARACAO'): ?>
                        <form method="post" action="pedido_listar.php">
                            <input type="hidden" name="acao" value="marcar_caminho">
                            <input type="hidden" name="id_pedido" value="<?= $pedido_id ?>">
                            <button class="btn btn-warning">Marcar A CAMINHO</button>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if ($_SESSION['tipo_usuario'] === 'MOTORISTA'): ?>
                    <?php if ($pedido['status'] === 'A CAMINHO' && ($pedido['motorista_id'] == null || $pedido['motorista_id'] == 0)): ?>
                        <form method="post" action="pedido_motorista.php">
                            <input type="hidden" name="acao" value="pegar">
                            <input type="hidden" name="id_pedido" value="<?= $pedido_id ?>">
                            <button class="btn btn-success">Pegar pedido</button>
                        </form>
                    <?php elseif ($pedido['status'] === 'A CAMINHO' && $pedido['motorista_id'] == $_SESSION['id_motorista']): ?>
                        <form method="post" action="pedido_motorista.php">
                            <input type="hidden" name="acao" value="entregar">
                            <input type="hidden" name="id_pedido" value="<?= $pedido_id ?>">
                            <button class="btn btn-primary">Marcar como ENTREGUE</button>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
