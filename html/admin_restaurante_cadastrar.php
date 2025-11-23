<?php
session_start();
require 'config.php';

if ($_SESSION['tipo_usuario'] !== 'admin') {
     header("Location: login.php"); exit; }

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome_restaurante     = trim($_POST["nome_restaurante"]);
    $cidade_restaurante   = trim($_POST["cidade_restaurante"]);
    $email_restaurante    = trim($_POST["email_restaurante"]);
    $senha_restaurante    = password_hash(trim($_POST["senha_restaurante"]), PASSWORD_DEFAULT);
    $telefone_restaurante = trim($_POST["telefone_restaurante"]);
    $horario_restaurante  = trim($_POST["horario_restaurante"]);
    $descricao_restaurante = trim($_POST["descricao_restaurante"]);
    $cep_restaurante      = trim($_POST["cep_restaurante"]);

    $foto_final = "uploads/restaurantes/default_restaurante.png";

    if (!empty($_FILES['foto_restaurante']['name'])) {

        $arquivo = $_FILES['foto_restaurante'];
        $pasta = "uploads/restaurantes/";

        if (!is_dir($pasta)) mkdir($pasta, 0777, true);

        $nomeArquivo = uniqid() . "_" . basename($arquivo["name"]);
        $caminhoCompleto = $pasta . $nomeArquivo;

        if (move_uploaded_file($arquivo["tmp_name"], $caminhoCompleto)) {
            $foto_final = $caminhoCompleto;
        }
    }

    $tipo = "RESTAURANTE";

    $sqlUser = $pdo->prepare("
        INSERT INTO usuarios (nome_usuario, email_usuario, senha_usuario, tipo_usuario)
        VALUES (:n, :e, :s, :t)
    ");

    $sqlUser->execute([
        ':n' => $nome_restaurante,
        ':e' => $email_restaurante,
        ':s' => $senha_restaurante,
        ':t' => $tipo
    ]);

    $usuario_id = $pdo->lastInsertId();

    $sqlRest = $pdo->prepare("
        INSERT INTO restaurantes (
            nome_restaurante, email_restaurante, senha_restaurante,
            telefone_restaurante, horario_restaurante, cidade_restaurante,
            cep_restaurante, descricao_restaurante, foto_restaurante, usuario_id
        ) VALUES (
            :n, :e, :s, :t, :h, :c, :cep, :d, :f, :u
        )
    ");

    $sqlRest->execute([
        ':n' => $nome_restaurante,
        ':e' => $email_restaurante,
        ':s' => $senha_restaurante,
        ':t' => $telefone_restaurante,
        ':h' => $horario_restaurante,
        ':c' => $cidade_restaurante,
        ':cep' => $cep_restaurante,
        ':d' => $descricao_restaurante,
        ':f' => $foto_final,
        ':u' => $usuario_id
    ]);

    header("Location: admin_restaurante_listar.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastrar Restaurante</title>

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

    <h3>Cadastrar Restaurante</h3>

    <form method="POST" enctype="multipart/form-data">

        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-shop"></i></span>
            <input type="text" name="nome_restaurante" class="form-control" placeholder="Nome do restaurante" required>
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email_restaurante" class="form-control" placeholder="Email" required>
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" name="senha_restaurante" class="form-control" placeholder="Senha" required>
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-telephone"></i></span>
            <input type="text" name="telefone_restaurante" class="form-control" placeholder="Telefone" required>
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-clock"></i></span>
            <input type="text" name="horario_restaurante" class="form-control" placeholder="Horário de funcionamento" required>
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
            <input type="text" name="cidade_restaurante" class="form-control" placeholder="Cidade" required>
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-mailbox"></i></span>
            <input type="text" name="cep_restaurante" class="form-control" placeholder="CEP" required>
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-text-indent-left"></i></span>
            <textarea name="descricao_restaurante" class="form-control" placeholder="Descrição" style="height:120px; border-radius: 0 14px 14px 0;"></textarea>
        </div>

        <label class="fw-bold mb-1">Foto do Restaurante</label>
        <input type="file" name="foto_restaurante" class="form-control mb-3" style="background:#f1f1f1; border-radius:14px;">

        <button type="submit" class="btn-main">Cadastrar</button>

    </form>
    <div style="text-align: right;"><a href="admin_restaurante_listar.php" style="display:inline-block;margin-top:10px;padding:8px 15px;background:#555;color:#fff;text-decoration:none;border-radius:5px;">Voltar</a></div>


</div>

</body>
</html>
