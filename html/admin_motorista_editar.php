<?php
session_start();
require 'config.php';

if ($_SESSION['tipo_usuario'] !== 'admin') {
     header("Location: login.php"); exit; }

if (!isset($_GET['id'])) {
    header("Location: admin_motorista_listar.php");
    exit;
}

$id = intval($_GET['id']);

$sql = $pdo->prepare("SELECT * FROM motoristas WHERE id_motorista = :id");
$sql->execute([':id' => $id]);
$motorista = $sql->fetch();

if (!$motorista) {
    echo "Motorista não encontrado!";
    exit;
}

$sqlU = $pdo->prepare("SELECT * FROM usuarios WHERE id = :u");
$sqlU->execute([':u' => $motorista['usuario_id']]);
$usuario = $sqlU->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $sqlUpU = $pdo->prepare("
        UPDATE usuarios 
        SET nome_usuario = :n, email_usuario = :e
        WHERE id = :id
    ");

    $sqlUpU->execute([
        ':n' => $_POST['nome_motorista'],
        ':e' => $_POST['email_motorista'],
        ':id' => $usuario['id']
    ]);

    $sqlUpM = $pdo->prepare("
        UPDATE motoristas 
        SET nome_motorista = :n,
            email_motorista = :e,
            telefone_motorista = :t,
            transporte_motorista = :tr
        WHERE id_motorista = :id
    ");

    $sqlUpM->execute([
        ':n' => $_POST['nome_motorista'],
        ':e' => $_POST['email_motorista'],
        ':t' => $_POST['telefone_motorista'],
        ':tr' => $_POST['transporte_motorista'],
        ':id' => $id
    ]);

    header("Location: admin_motorista_listar.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Motorista</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
    body {
        background: #f6f7f9;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        margin: 0;
        font-family: "Lato", sans-serif;
    }

    .box {
        width: 480px;
        background: #fff;
        border-radius: 22px;
        padding: 40px 35px;
        box-shadow: 0 10px 35px rgba(0,0,0,0.1);
    }

    h3 {
        text-align: center;
        font-weight: 700;
        font-size: 24px;
        margin-bottom: 25px;
        color: #024d52;
    }

    .input-group-text {
        background: #f1f1f1;
        border: none;
        border-radius: 14px 0 0 14px;
    }

    .form-control {
        height: 52px;
        border-radius: 0 14px 14px 0;
        border: none;
        background: #f1f1f1;
        font-size: 15px;
    }

    .btn-main {
        width: 100%;
        height: 52px;
        border-radius: 14px;
        background: #025658;
        color: #fff;
        font-size: 17px;
        font-weight: 700;
        border: none;
        margin-top: 10px;
        transition: .25s;
    }

    .btn-main:hover {
        background: #00767e;
    }

</style>
</head>

<body>

<div class="box">

    <h3>Editar Motorista</h3>

    <form method="POST">

        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" name="nome_motorista" class="form-control" 
                   value="<?= $motorista['nome_motorista'] ?>" required>
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email_motorista" class="form-control"
                   value="<?= $motorista['email_motorista'] ?>" required>
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-telephone"></i></span>
            <input type="text" name="telefone_motorista" class="form-control"
                   value="<?= $motorista['telefone_motorista'] ?>" required>
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-truck"></i></span>
            <select name="transporte_motorista" class="form-control">
                <option <?= $motorista['transporte_motorista']=="MOTO" ? "selected" : "" ?>>MOTO</option>
                <option <?= $motorista['transporte_motorista']=="BICICLETA" ? "selected" : "" ?>>BICICLETA</option>
                <option <?= $motorista['transporte_motorista']=="SCOOTER" ? "selected" : "" ?>>SCOOTER</option>
                <option <?= $motorista['transporte_motorista']=="CARRO" ? "selected" : "" ?>>CARRO</option>
            </select>
        </div>

        <button type="submit" class="btn-main">Salvar Alterações</button>

    </form>

    <div style="text-align: right;">
        <a href="admin_motorista_listar.php"
           style="display:inline-block;margin-top:10px;padding:8px 15px;background:#555;color:#fff;text-decoration:none;border-radius:5px;">
           Voltar
        </a>
    </div>

</div>

</body>
</html>
