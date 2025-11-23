<?php
session_start();
require 'config.php';

if ($_SESSION['tipo_usuario'] !== 'admin') {
     header("Location: login.php"); exit; }

if (!isset($_GET['id'])) die("ID inválido.");
$id = intval($_GET['id']);

$sql = $pdo->prepare("SELECT * FROM usuarios WHERE id=?");
$sql->execute([$id]);
$u = $sql->fetch();

if (!$u) die("Usuário não encontrado.");

$tipoOriginal = $u['tipo_usuario'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome_usuario']);
    $email = trim($_POST['email_usuario']);
    $tipo = $tipoOriginal;

    if ($tipoOriginal === 'USER') {
        $tipo = $_POST['tipo_usuario'];
    }

    $up = $pdo->prepare("
        UPDATE usuarios 
        SET nome_usuario=?, email_usuario=?, tipo_usuario=?, foto_usuario=? 
        WHERE id=?
    ");

    $up->execute([$nome, $email, $tipo, $foto, $id]);

    header("Location: admin_usuario_listar.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Usuário</title>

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
        width: 420px;
        background: #fff;
        border-radius: 22px;
        padding: 40px 35px;
        box-shadow: 0 10px 35px rgba(0,0,0,0.1);
        animation: fadeIn .35s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(25px); }
        to { opacity: 1; transform: translateY(0); }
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

    .form-control:focus {
        background: #e8e8e8;
        box-shadow: none;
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

    <h3>Editar Usuário</h3>

    <form method="POST" enctype="multipart/form-data">

        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" name="nome_usuario" class="form-control" value="<?= $u['nome_usuario'] ?>" required>
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email_usuario" class="form-control" value="<?= $u['email_usuario'] ?>" required>
        </div>

        <?php if ($tipoOriginal === 'USER' || $tipoOriginal === 'ADMIN'): ?>
        <div class="mb-3">
            <label class="fw-bold mb-1">Tipo de Usuário</label>
            <select name="tipo_usuario" class="form-select" style="height: 52px; border-radius: 14px;">
                <option value="USER" <?= $u['tipo_usuario']=='USER'?'selected':'' ?>>USER</option>
                <option value="ADMIN" <?= $u['tipo_usuario']=='ADMIN'?'selected':'' ?>>ADMIN</option>
            </select>
        </div>
        <?php endif; ?>

        <button type="submit" class="btn-main">Salvar</button>

    </form>
    <div style="text-align: right;"><a href="admin_usuario_listar.php" style="display:inline-block;margin-top:10px;padding:8px 15px;background:#555;color:#fff;text-decoration:none;border-radius:5px;">Voltar</a></div>

</div>

</body>
</html>
