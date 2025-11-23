<?php
session_start();
require 'config.php';

if (!isset($_SESSION['id_restaurante']) || $_SESSION['tipo_usuario'] !== 'restaurante') {
    header("Location: login.php");
    exit;
}

$id_restaurante = intval($_SESSION['id_restaurante']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'marcar_caminho') {

    $id_pedido = intval($_POST['id_pedido']);

    $check = $conn->prepare("
        SELECT restaurante_id, status 
        FROM pedidos 
        WHERE id_pedido = ?
    ");
    $check->bind_param("i", $id_pedido);
    $check->execute();
    $row = $check->get_result()->fetch_assoc();

    if ($row && $row['restaurante_id'] == $id_restaurante && $row['status'] === 'EM PREPARACAO') {

        $upd = $conn->prepare("
            UPDATE pedidos 
            SET status = 'A CAMINHO' 
            WHERE id_pedido = ?
        ");
        $upd->bind_param("i", $id_pedido);
        $upd->execute();
    }

    header("Location: pedido_listar.php");
    exit;
}

$stmt = $conn->prepare("
    SELECT p.*, u.nome_usuario 
    FROM pedidos p
    JOIN usuarios u ON p.usuario_id = u.id
    WHERE p.restaurante_id = ?
    ORDER BY p.created_at DESC
");
$stmt->bind_param("i", $id_restaurante);
$stmt->execute();
$pedidos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Pedidos - Restaurante</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">
    <h2>Pedidos do Restaurante</h2>

    <?php if (empty($pedidos)): ?>
        <p>Sem pedidos.</p>
    <?php else: ?>

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Valor</th>
                    <th>Status</th>
                    <th>Data</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($pedidos as $p): ?>
                <tr>
                    <td><?= $p['id_pedido'] ?></td>

                    <td><?= htmlspecialchars($p['nome_usuario']) ?></td>

                    <td>R$ <?= number_format($p['valor'], 2, ',', '.') ?></td>

                    <td><?= $p['status'] ?></td>

                    <td><?= $p['created_at'] ?></td>

                    <td>
                        <a class="btn btn-sm btn-info" href="card3.php?id=<?= $p['id_pedido'] ?>">Ver</a>

                        <?php if ($p['status'] === 'EM PREPARACAO'): ?>
                            <form method="post" style="display:inline">
                                <input type="hidden" name="acao" value="marcar_caminho">
                                <input type="hidden" name="id_pedido" value="<?= $p['id_pedido'] ?>">
                                <button class="btn btn-sm btn-warning">Marcar A CAMINHO</button>
                            </form>
                        <?php endif; ?>
                    </td>

                </tr>
                <?php endforeach; ?>
            </tbody>

        </table>
    <?php endif; ?>

</div>

<?php include 'footer.php'; ?>

</body>
</html>
