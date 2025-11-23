<?php
session_start();
require 'config.php';

if (!isset($_SESSION['id_motorista']) || $_SESSION['tipo_usuario'] !== 'motorista') {
    header("Location: login.php");
    exit;
}

$id_motorista = intval($_SESSION['id_motorista']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao'])) {

    $id_pedido = intval($_POST['id_pedido']);

    if ($_POST['acao'] === 'pegar') {

    $m = $conn->prepare("SELECT status_motorista FROM motoristas WHERE id_motorista = ?");
    $m->bind_param("i", $id_motorista);
    $m->execute();
    $mr = $m->get_result()->fetch_assoc();

    if ($mr && $mr['status_motorista'] === 'online') {
        $check = $conn->prepare("
            SELECT status, motorista_id 
            FROM pedidos 
            WHERE id_pedido = ?
        ");
        $check->bind_param("i", $id_pedido);
        $check->execute();
        $pr = $check->get_result()->fetch_assoc();

        if ($pr && $pr['status'] === 'A CAMINHO' && (empty($pr['motorista_id']) || $pr['motorista_id'] == 0)) {
            $upd = $conn->prepare("
                UPDATE pedidos 
                SET motorista_id = ?, status_motorista = 'online' 
                WHERE id_pedido = ?
            ");
            $upd->bind_param("ii", $id_motorista, $id_pedido);
            $upd->execute();
        }

    } else {
        $_SESSION['erro_pedido'] = "[ERRO] você precisa estar online para pegar o pedido";
    }
}
    elseif ($_POST['acao'] === 'entregar') {

    $check = $conn->prepare("
        SELECT motorista_id, status FROM pedidos WHERE id_pedido = ?
    ");
    $check->bind_param("i", $id_pedido);
    $check->execute();
    $pr = $check->get_result()->fetch_assoc();

    if ($pr && $pr['motorista_id'] == $id_motorista && $pr['status'] === 'A CAMINHO') {
        $upd = $conn->prepare("
            UPDATE pedidos 
            SET status = 'ENTREGUE', status_motorista = 'offline' 
            WHERE id_pedido = ?
        ");
        $upd->bind_param("i", $id_pedido);
        $upd->execute();

        $_SESSION['msg'] = "Pedido #$id_pedido marcado como ENTREGUE!";
    }
}


    header("Location: pedido_motorista.php");
    exit;
}


$stmt = $conn->prepare("
    SELECT * FROM pedidos 
    WHERE status = 'A CAMINHO' 
    ORDER BY created_at ASC
");
$stmt->execute();
$available = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$stmt2 = $conn->prepare("
    SELECT * FROM pedidos 
    WHERE motorista_id = ? 
    ORDER BY created_at DESC
");
$stmt2->bind_param("i", $id_motorista);
$stmt2->execute();
$mine = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html>
<head>
    <title>FlyFoodz - Painel Motorista</title>

    <link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/menu.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/responsive.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6f8;
            font-family: 'Lato', sans-serif;
        }

        h2 {
            margin-top: 30px;
            margin-bottom: 20px;
            color: #024d52;
            font-weight: 700;
            border-bottom: 3px solid #046a71;
            padding-bottom: 5px;
        }

        .table thead th {
            background-color: #046a71;
            color: #fff;
            font-weight: 600;
        }

        .table tbody tr {
            background: #fff;
            transition: 0.2s;
        }

        .table tbody tr:hover {
            background: #e6f7f7;
        }

        .btn {
            border-radius: 8px;
            padding: 6px 12px;
            font-weight: 600;
            min-width: 100px;
        }

        .btn-sm {
            font-size: 0.85rem;
        }

        .alert {
            margin-top: 20px;
        }

        @media(max-width: 768px) {
            .table thead {
                display: none;
            }
            .table tbody td {
                display: block;
                width: 100%;
            }
            .table tbody td::before {
                content: attr(data-label);
                font-weight: bold;
                display: inline-block;
                width: 120px;
            }
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-5">

    <h2>Pedidos Disponíveis</h2>

    <?php if (empty($available)): ?>
        <div class="alert alert-info">Nenhum pedido disponível agora.</div>
    <?php else: ?>
        <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Valor</th>
                    <th>Restaurante</th>
                    <th>Data</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($available as $p): ?>
                <tr>
                    <td data-label="ID"><?= $p['id_pedido'] ?></td>
                    <td data-label="Valor">R$ <?= number_format($p['valor'], 2, ',', '.') ?></td>
                    <td data-label="Restaurante">
                        <?php
                        $r = $conn->prepare("SELECT nome_restaurante FROM restaurantes WHERE id_restaurante = ?");
                        $r->bind_param("i", $p['restaurante_id']);
                        $r->execute();
                        $rname = $r->get_result()->fetch_assoc();
                        echo htmlspecialchars($rname['nome_restaurante'] ?? '-');
                        ?>
                    </td>
                    <td data-label="Data"><?= date("d/m/Y H:i", strtotime($p['created_at'])) ?></td>
                    <td data-label="Ações">
                        <form method="post" style="display:inline">
                            <input type="hidden" name="acao" value="pegar">
                            <input type="hidden" name="id_pedido" value="<?= $p['id_pedido'] ?>">
                            <button class="btn btn-success btn-sm">Pegar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>

    <h2>Meus Pedidos</h2>

    <?php if (!empty($_SESSION['msg'])): ?>
        <div class="alert alert-success"><?= $_SESSION['msg'] ?></div>
        <?php unset($_SESSION['msg']); ?>
    <?php endif; ?>

    <?php if (empty($mine)): ?>
        <div class="alert alert-info">Você ainda não pegou pedidos.</div>
    <?php else: ?>
        <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Valor</th>
                    <th>Status</th>
                    <th>CEP</th>
                    <th>Cliente</th>
                    <th>Destino</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($mine as $p): ?>
                <tr>
                    <td data-label="ID"><?= $p['id_pedido'] ?></td>
                    <td data-label="Valor">R$ <?= number_format($p['valor'], 2, ',', '.') ?></td>
                    <td data-label="Status"><?= $p['status'] ?></td>
                    <td data-label="CEP"><?= htmlspecialchars($p['cep_pedido']) ?></td>
                    <td data-label="Cliente">
                        <b><?= htmlspecialchars($p['nome_pedido']) ?></b><br>
                        <?= htmlspecialchars($p['telefone_pedido']) ?>
                    </td>
                    <td data-label="Destino"><?= htmlspecialchars($p['destino']) ?></td>
                    <td data-label="Ações">
                        <?php if ($p['status'] === 'A CAMINHO'): ?>
                            <form method="post" style="display:inline">
                                <input type="hidden" name="acao" value="entregar">
                                <input type="hidden" name="id_pedido" value="<?= $p['id_pedido'] ?>">
                                <button class="btn btn-primary btn-sm">Marcar ENTREGUE</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>

</div>

</body>
</html>

