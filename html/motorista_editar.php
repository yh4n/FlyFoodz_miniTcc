<?php
session_start();
require 'config.php';

if (!isset($_SESSION['id_motorista'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['id_motorista'];

$sql = $conn->prepare("SELECT * FROM motoristas WHERE id_motorista = ?");
$sql->bind_param("i", $id);
$sql->execute();
$m = $sql->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>FlyFoodz - Edita_Motorista</title>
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

        <h3 class="title">Editar Motorista</h3>

        <form action="motorista_atualizar.php" method="POST">

            <label>Nome</label>
            <input type="text" name="nome_motorista" class="form-control"
                   value="<?= $m['nome_motorista'] ?>" required>

            <label>Email</label>
            <input type="email" name="email_motorista" class="form-control"
                   value="<?= $m['email_motorista'] ?>" required>

            <label>Telefone</label>
            <input type="text" name="telefone_motorista" class="form-control"
                   value="<?= $m['telefone_motorista'] ?>" required>

            <label>Transporte</label>
            <select name="transporte_motorista" class="form-control" required>
                <option value="MOTO" <?= $m['transporte_motorista']=="MOTO"?"selected":"" ?>>Moto</option>
                <option value="BICICLETA" <?= $m['transporte_motorista']=="BICICLETA"?"selected":"" ?>>Bicicleta</option>
                <option value="SCOOTER" <?= $m['transporte_motorista']=="SCOOTER"?"selected":"" ?>>Scooter</option>
                <option value="CARRO" <?= $m['transporte_motorista']=="CARRO"?"selected":"" ?>>Carro</option>
            </select>

            <label>Nova senha (opcional)</label>
            <input type="password" name="senha_motorista" class="form-control"
                   placeholder="Deixe em branco para não alterar">

            <button class="btn btn-save text-white mt-4 w-100">Salvar Alterações</button>

        </form>

        <a href="index_motorista.php" class="btn btn-back mt-3 w-100">Voltar</a>

    </div>
</div>

</body>
</html>