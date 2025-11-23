<?php
session_start();
require 'config.php';

if ($_SESSION['tipo_usuario'] !== 'admin') {
     header("Location: login.php"); exit; }

$motoristas = $pdo->query("SELECT * FROM motoristas ORDER BY id_motorista DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Motoristas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f2f6fc;
        }
        .card-custom {
            border-radius: 18px;
            box-shadow: 0 10px 28px rgba(0,0,0,0.12);
        }
        .btn-main {
            background: #009578;
            color: #fff;
            border-radius: 8px;
        }
        .btn-main:hover {
            background: #007f63;
            color: #fff;
        }
    </style>
</head>

<body class="p-4">

<header class="fixed-top" id="mainHeader">
    <div class="container-fluid">
        <div class="row align-items-center">

            <div class="col-md-4 col-sm-4 col-6 d-flex align-items-center">
                <a href="index.php" id="logo" style="text-decoration: none;">
                    <img src="img/Logo_Empresa.png-removebg-preview.png"
                         alt="FlyFoodz"
                         style="height: 85px; width: auto;">
                </a>
            </div>

            <nav class="col-md-8 col-sm-8 col-6 d-flex justify-content-end">
                <div class="main-menu" style="display: flex; gap: 25px; align-items: center;">
                    <ul style="margin: 0; padding: 0; list-style: none; display: flex; gap: 25px;">
                        <li>
                            <a href="index_admin.php" style="text-decoration: none;">Voltar Ao Painel Admin</a>
                        </li>
                    </ul>
                </div>
            </nav>

        </div>
    </div>
</header>

<style>
#mainHeader {
    background-color: #024d52ff;
    transition: background-color 0.3s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    padding: 8px 0;
}
#mainHeader ul li a {
    color: black !important;
    font-weight: 600;
    font-size: 17px;
}
#mainHeader ul li a:hover {
    color: #dddddd !important;
}
#mainHeader.scrolled {
    background-color: #00767eff;
}
</style>

<br><br><br><br>
<hr>

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-truck"></i> Motoristas</h2>
        <a href="admin_motorista_cadastrar.php" class="btn btn-main">
            <i class="bi bi-plus-circle"></i> Cadastrar Motorista
        </a>
    </div>

    <div class="card card-custom p-3">

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Telefone</th>
                        <th>Transporte</th>
                        <th>Status</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($motoristas as $m): ?>
                    <tr>
                        <td><?= $m['id_motorista'] ?></td>
                        <td><?= $m['nome_motorista'] ?></td>
                        <td><?= $m['email_motorista'] ?></td>
                        <td><?= $m['telefone_motorista'] ?></td>
                        <td><?= $m['transporte_motorista'] ?></td>

                        <td>
                            <?php if ($m['status_motorista'] === 'online'): ?>
                                <span class="badge bg-success">Online</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Offline</span>
                            <?php endif; ?>
                        </td>

                        <td class="text-center">
                            <a href="admin_motorista_editar.php?id=<?= $m['id_motorista'] ?>" 
                               class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <a href="admin_motorista_excluir.php?id=<?= $m['id_motorista'] ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Excluir motorista?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>

                    </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>
        </div>

    </div>
</div>

</body>
</html>
