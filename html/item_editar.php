<?php
session_start();
require 'config.php';

if (!isset($_SESSION['id_restaurante'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

$sql = $conn->prepare("SELECT * FROM itens_cardapio WHERE id_item = ?");
$sql->bind_param("i", $id);
$sql->execute();
$item = $sql->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">

    <title>FlyFoodz - Edita_Item</title>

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
            transition: 0.2s;
        }
        .btn-save:hover {
            background: #046a71;
        }
        .btn-back {
            background: #c6c6c6;
            border: none;
        }
    </style>
</head>
<body>

<div class="container mt-5" style="max-width: 600px;">
    
    <div class="card">
        
        <h3 class="title">Editar Item</h3>

        <form action="item_atualizar.php" method="POST" enctype="multipart/form-data">

            <input type="hidden" name="id_item" value="<?= $item['id_item'] ?>">

            <label>Nome</label>
            <input type="text" name="nome_item" class="form-control" value="<?= $item['nome_item'] ?>" required>

            <label>Descrição</label>
            <textarea name="descricao_item" class="form-control" rows="3"><?= $item['descricao_item'] ?></textarea>

            <label>Preço</label>
            <input type="number" step="0.01" name="preco_item" class="form-control" value="<?= $item['preco_item'] ?>" required>

            <label>Foto do Item</label>
            <input type="file" name="foto_item" class="form-control">
            <input type="hidden" name="foto_atual" value="<?= $item['foto_item'] ?>">


            <button class="btn btn-save text-white mt-4 w-100">Salvar Alterações</button>
        </form>

        <a href="index_restaurante.php" class="btn btn-back mt-3 w-100">Voltar</a>

    </div>

</div>

</body>
</html>