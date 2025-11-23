<?php
session_start();
require 'config.php';

if ($_SESSION['tipo_usuario'] !== 'admin') {
     header("Location: login.php"); exit; }

$usuarios = $pdo->query("SELECT * FROM usuarios ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Usuários</title>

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
        .table img {
            border-radius: 10px;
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

<br>
<br>
<br>
<br>
<hr>
<div class="container">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-people"></i> Usuários</h2>
        <a href="admin_usuario_cadastrar.php" class="btn btn-main">
            <i class="bi bi-person-plus i-bg"></i> Cadastrar Usuário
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
                        <th>Tipo</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><?= $u['nome_usuario'] ?></td>
                        <td><?= $u['email_usuario'] ?></td>
                        <td>
    <?php if ($u['tipo_usuario'] === 'ADMIN'): ?>
        <span class="badge bg-danger">ADMIN</span>

    <?php elseif ($u['tipo_usuario'] === 'USER'): ?>
        <span class="badge bg-primary">USER</span>

    <?php elseif ($u['tipo_usuario'] === 'MOTORISTA'): ?>
        <span class="badge bg-warning text-dark">MOTORISTA</span>

    <?php elseif ($u['tipo_usuario'] === 'RESTAURANTE'): ?>
        <span class="badge bg-info text-dark">RESTAURANTE</span>

    <?php else: ?>
        <span class="badge bg-secondary">DESCONHECIDO</span>
    <?php endif; ?>
</td>
                        <td class="text-center">
                            <a href="admin_usuario_editar.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="admin_usuario_excluir.php?id=<?= $u['id'] ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Excluir?')">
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
