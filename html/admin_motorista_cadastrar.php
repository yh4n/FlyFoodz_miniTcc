<?php
session_start();
require 'config.php';

if ($_SESSION['tipo_usuario'] !== 'admin') {
     header("Location: login.php"); exit; }
     
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome_motorista     = trim($_POST["nome_motorista"]);
    $email_motorista    = trim($_POST["email_motorista"]);
    $senha_motorista    = password_hash(trim($_POST["senha_motorista"]), PASSWORD_DEFAULT);
    $telefone_motorista = trim($_POST["telefone_motorista"]);
    $transporte_motorista = $_POST["transporte_motorista"];

    $sqlUser = $pdo->prepare("
        INSERT INTO usuarios (nome_usuario, email_usuario, senha_usuario, tipo_usuario)
        VALUES (:n, :e, :s, 'MOTORISTA')
    ");

    $sqlUser->execute([
        ':n' => $nome_motorista,
        ':e' => $email_motorista,
        ':s' => $senha_motorista
    ]);

    $usuarioID = $pdo->lastInsertId();

    $sqlMoto = $pdo->prepare("
        INSERT INTO motoristas (
            nome_motorista, email_motorista, senha_motorista,
            telefone_motorista, transporte_motorista, usuario_id
        )
        VALUES (:n, :e, :s, :t, :tr, :u)
    ");

    $sqlMoto->execute([
        ':n' => $nome_motorista,
        ':e' => $email_motorista,
        ':s' => $senha_motorista,
        ':t' => $telefone_motorista,
        ':tr' => $transporte_motorista,
        ':u' => $usuarioID
    ]);

    header("Location: admin_motorista_listar.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastrar Motorista</title>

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

    .form-control, .form-select {
        height: 52px;
        border-radius: 0 14px 14px 0;
        border: none;
        background: #f1f1f1;
        font-size: 15px;
    }

    .form-control:focus, .form-select:focus {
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

    <h3>Cadastrar Motorista</h3>

    <form method="POST">

        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" name="nome_motorista" class="form-control" placeholder="Nome do motorista" required>
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email_motorista" class="form-control" placeholder="Email" required>
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" name="senha_motorista" class="form-control" placeholder="Senha" required>
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-telephone"></i></span>
            <input type="text" name="telefone_motorista" class="form-control" placeholder="Telefone" required>
        </div>

        <label class="fw-bold mb-1">Transporte</label>
        <select name="transporte_motorista" class="form-select mb-3" required>
            <option value="MOTO">Moto</option>
            <option value="BICICLETA">Bicicleta</option>
            <option value="SCOOTER">Scooter</option>
            <option value="CARRO">Carro</option>
        </select>

        <button type="submit" class="btn-main">Cadastrar</button>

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
