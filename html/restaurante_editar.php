<?php
session_start();
require 'config.php';

if (!isset($_SESSION['id_restaurante'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['id_restaurante'];

$sql = $conn->prepare("SELECT * FROM restaurantes WHERE id_restaurante = ?");
$sql->bind_param("i", $id);
$sql->execute();
$rest = $sql->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>FlyFoodz - Editar_Restaurante</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f7f7f7;
        }
        .card {
            border: none;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0px 4px 18px rgba(0,0,0,0.08);
        }
        .title {
            color: #046a71;
            font-weight: 700;
            margin-bottom: 20px;
        }
        label {
            font-weight: 600;
            margin-top: 12px;
        }
        .btn-save {
            background: #046a71;
            border: none;
            transition: .2s;
        }
        .btn-save:hover {
            background: #024d52;
        }
        .btn-back {
            background: #c6c6c6;
            border: none;
        }
    </style>
</head>
<body>

<div class="container mt-5" style="max-width: 700px;">
    <div class="card">

        <h3 class="title">Editar Restaurante</h3>

        <form action="restaurante_atualizar.php" method="POST" enctype="multipart/form-data">

            <label>Nome do restaurante</label>
            <input type="text" name="nome_restaurante" class="form-control" 
                   value="<?= $rest['nome_restaurante'] ?>" required>

            <label>Email</label>
            <input type="email" name="email_restaurante" class="form-control" 
                   value="<?= $rest['email_restaurante'] ?>" required>

            <label>Telefone</label>
            <input type="text" name="telefone_restaurante" class="form-control" 
                   value="<?= $rest['telefone_restaurante'] ?>" required>

            <label>Horário de Funcionamento</label>
            <input type="text" name="horario_restaurante" class="form-control" 
                   value="<?= $rest['horario_restaurante'] ?>" required>

            <label>Cidade</label>
            <input type="text" name="cidade_restaurante" class="form-control" 
                   value="<?= $rest['cidade_restaurante'] ?>" required>

            <label>CEP</label>
            <input type="text" name="cep_restaurante" class="form-control" 
                   value="<?= $rest['cep_restaurante'] ?>" required>

            <label>Descrição</label>
            <textarea name="descricao_restaurante" class="form-control" rows="4"><?= $rest['descricao_restaurante'] ?></textarea>

            <label>Foto do Restaurante</label>
            <input type="file" name="foto_restaurante" class="form-control">

            <button class="btn btn-save text-white mt-4 w-100">Salvar Alterações</button>

        </form>

        <a href="index_restaurante.php" class="btn btn-back mt-3 w-100">Voltar</a>

    </div>
</div>

</body>
</html>