<?php
session_start();
require 'config.php';

if ($_SESSION['tipo_usuario'] !== 'admin') {
     header("Location: login.php"); exit; }

if (!isset($_GET['id'])) die("ID inválido.");
$id = intval($_GET['id']);

$sql = $pdo->prepare("SELECT * FROM restaurantes WHERE id_restaurante=?");
$sql->execute([$id]);
$restaurante = $sql->fetch();

if (!$restaurante) die("Restaurante não encontrado.");

$foto_atual = $restaurante['foto_restaurante'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome_restaurante']);
    $email = trim($_POST['email_restaurante']);
    $telefone = trim($_POST['telefone_restaurante']);
    $cidade = trim($_POST['cidade_restaurante']);
    $cep = trim($_POST['cep_restaurante']);
    $horario = trim($_POST['horario_restaurante']);
    $descricao = trim($_POST['descricao_restaurante']);

    $foto_final = $foto_atual;

    if (!empty($_FILES['foto_restaurante']['name'])) {

        $arquivo = $_FILES['foto_restaurante'];
        $pasta = "uploads/restaurantes/";

        if (!is_dir($pasta)) mkdir($pasta, 0777, true);

        $nome_arquivo = uniqid() . "_" . basename($arquivo["name"]);
        $caminho = $pasta . $nome_arquivo;

        if (move_uploaded_file($arquivo["tmp_name"], $caminho)) {
            $foto_final = $caminho;
        }
    }

    $sql_atualizar = $pdo->prepare("
        UPDATE restaurantes 
        SET nome_restaurante=?, email_restaurante=?, telefone_restaurante=?,
            horario_restaurante=?, cidade_restaurante=?, cep_restaurante=?,
            descricao_restaurante=?, foto_restaurante=?, avaliacao_restaurante=?
        WHERE id_restaurante=?
    ");

    $sql_atualizar->execute([
        $nome, $email, $telefone,
        $horario, $cidade, $cep,
        $descricao, $foto_final, $avaliacao, $id
    ]);

    if (!empty($restaurante['usuario_id'])) {

        $sql_usuario = $pdo->prepare("
            UPDATE usuarios 
            SET nome_usuario=?, email_usuario=? 
            WHERE id=?
        ");

        $sql_usuario->execute([$nome, $email, $restaurante['usuario_id']]);
    }

    header("Location: admin_restaurante_listar.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Restaurante</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
    body {
        background: #f6f7f9;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: "Lato", sans-serif;
    }

    .box {
        width: 520px;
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
    }

    .form-control, .form-select {
        height: 52px;
        border-radius: 14px;
        border: none;
        background: #f1f1f1;
        font-size: 15px;
    }

    textarea.form-control {
        height: auto !important;
        padding: 15px;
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
        transition: .25s;
        margin-top: 15px;
    }

    .btn-main:hover {
        background: #00767e;
    }

    .foto-preview {
        width: 120px;
        height: 120px;
        border-radius: 12px;
        object-fit: cover;
        border: 3px solid #ddd;
        margin-bottom: 12px;
    }
</style>
</head>

<body>

<div class="box">

    <h3>Editar Restaurante</h3>

    <form method="POST" enctype="multipart/form-data">

    <div class="text-center mb-3">
        <img src="<?= $foto_atual ?>" class="foto-preview">
        <br>
        <label class="fw-bold d-block mt-2">Foto do restaurante</label>
        <input type="file" name="foto_restaurante" class="form-control mt-2" style="height:auto;">
    </div>

    <label class="fw-bold mb-1">Nome</label>
    <div class="input-group mb-3">
        <span class="input-group-text"><i class="bi bi-shop"></i></span>
        <input type="text" name="nome_restaurante" class="form-control"
               value="<?= $restaurante['nome_restaurante'] ?>" required>
    </div>
    <label class="fw-bold mb-1">E-mail</label>
    <div class="input-group mb-3">
        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
        <input type="email" name="email_restaurante" class="form-control"
               value="<?= $restaurante['email_restaurante'] ?>" required>
    </div>

    <label class="fw-bold mb-1">Telefone</label>
    <div class="input-group mb-3">
        <span class="input-group-text"><i class="bi bi-telephone"></i></span>
        <input type="text" name="telefone_restaurante" class="form-control"
               value="<?= $restaurante['telefone_restaurante'] ?>" required>
    </div>

    <label class="fw-bold mb-1">Cidade</label>
    <div class="input-group mb-3">
        <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
        <input type="text" name="cidade_restaurante" class="form-control"
               value="<?= $restaurante['cidade_restaurante'] ?>" required>
    </div>

    <label class="fw-bold mb-1">CEP</label>
    <div class="input-group mb-3">
        <span class="input-group-text"><i class="bi bi-signpost"></i></span>
        <input type="text" name="cep_restaurante" class="form-control"
               value="<?= $restaurante['cep_restaurante'] ?>" required>
    </div>

    <label class="fw-bold mb-1">Horário de funcionamento</label>
    <div class="input-group mb-3">
        <span class="input-group-text"><i class="bi bi-clock"></i></span>
        <input type="text" name="horario_restaurante" class="form-control"
               value="<?= $restaurante['horario_restaurante'] ?>" required>
    </div>

    <label class="fw-bold mb-1">Descrição</label>
    <textarea name="descricao_restaurante" class="form-control mb-3" rows="3" required><?= $restaurante['descricao_restaurante'] ?></textarea>

    <button type="submit" class="btn-main">Salvar Alterações</button>

</form>
<div style="text-align: right;"><a href="admin_motorista_listar.php" style="display:inline-block;margin-top:10px;padding:8px 15px;background:#555;color:#fff;text-decoration:none;border-radius:5px;">Voltar</a></div>


</div>

</body>
</html>
