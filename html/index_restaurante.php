<?php
session_start();
require 'config.php';

if (!isset($_SESSION['id_restaurante'])) {
    header("Location: login.php");
    exit;
}

$id_restaurante = $_SESSION['id_restaurante'];

$sql = $conn->prepare("SELECT * FROM itens_cardapio WHERE restaurante_id = ?");
$sql->bind_param("i", $id_restaurante);
$sql->execute();
$itens = $sql->get_result();

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>FlyFoodz - Painel_Restaurante</title>

    <!-- SEU TEMPLATE -->
    <link rel="shortcut icon" href="img/favicon.ico">
    <link href="css/animate.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/menu.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/responsive.css" rel="stylesheet">
    <link href="css/elegant_font/elegant_font.min.css" rel="stylesheet">
    <link href="css/fontello/css/fontello.min.css" rel="stylesheet">
    <link href="css/magnific-popup.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">

    <style>
        .title {
            color: #046a71;
            font-weight: 700;
            margin-bottom: 18px;
        }
        .item-card {
            border-radius: 6px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 3px 12px rgba(0,0,0,0.15);
            transition: all .2s;
        }
        .item-img {
            width: 100%;
            height: 175px;
            object-fit: cover;
            border-radius: 0;
        }
        .btn-add {
            background: #024d52;
            color: #fff;
            font-weight: bold;
        }
        .btn-add:hover {
            background: #046a71;
        }
        .botao-cinza {
        background-color: #6c757d;
        color: white;
        padding: 9px 19px;
        border: none;
        cursor: pointer;
        border-radius: 5px;
        }
        .botao-cinza:hover {
        background: #5a6268;
        }
        .botao-excluir {
        background-color: #e53935;
        color: white;
        padding: 9px 19px;
        border: none;
        cursor: pointer;
        border-radius: 5px;
        }
        .botao-excluir:hover {
        background: #c62828;
        }
        .rest-card {
    background: #ffffff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.12);
    margin-bottom: 30px;
    transition: 0.2s;
    border: 1px solid #eaeaea;
}

.rest-title {
    font-size: 1.6rem;
    font-weight: 700;
    color: #333;
    margin-bottom: 25px;
    border-left: 5px solid #1e88e5;
    padding-left: 12px;
}

.rest-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.rest-info .label {
    display: block;
    font-size: 0.9rem;
    font-weight: 600;
    color: #777;
    letter-spacing: 0.5px;
}

.rest-nome {
    font-size: 1.8rem;
    font-weight: 700;
    margin: 3px 0 0;
    color: #222;
}

.rest-botoes a {
    text-decoration: none;
    padding: 10px 18px;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 600;
    margin-left: 8px;
    transition: 0.2s;
}

.btn-editar {
    background: #6c757d;
    color: white;
}

.btn-editar:hover {
    background: #5a6268;
}
.btn-excluir {
    background: #e53935;
    color: white;
}

.btn-excluir:hover {
    background: #c62828;
}
    </style>

</head>
<body>

<?php include 'navbar.php'; ?>

<br>
<br>
    <div class="container mt-5 pt-5">
    <?php
        $sqlR = $conn->prepare("SELECT * FROM restaurantes WHERE id_restaurante = ?");
        $sqlR->bind_param("i", $id_restaurante);
        $sqlR->execute();
        $rest = $sqlR->get_result()->fetch_assoc();
    ?>

<div class="rest-card">

    <h3 class="rest-title">Gerenciar Restaurante</h3>

    <div class="rest-header">

        <div class="rest-info">
            <span class="label">NOME DO RESTAURANTE:</span>
            <h2 class="title"><?= $rest['nome_restaurante'] ?></h2>
        </div>

        <div class="rest-botoes">
            <a href="restaurante_editar.php?id=<?= $rest['id_restaurante'] ?>" 
               class="btn-editar">Editar</a>

            <a href="restaurante_excluir.php?id=<?= $rest['id_restaurante'] ?>" 
               onclick="return confirm('Tem certeza que deseja excluir sua conta? Isso encerrará a sessão.')"
               class="btn-excluir">Excluir</a>
            <a href="logout.php" 
               class="status-btn" 
            style="background:#6d6d6d; color:white;">Sair da Conta</a>
        </div>

    </div>
</div>

</div>

<div class="container mt-5 pt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Itens do Cardápio</h2>

        <!-- botão adicionar -->
        <button class="btn btn-add" data-toggle="modal" data-target="#modalAdd">+ Adicionar Item </button>

    </div>

    <div class="row">

        <?php if ($itens->num_rows === 0): ?>
            <div class="col-12 text-center mt-4">
                <h4>Nenhum item cadastrado ainda.</h4>
            </div>
        <?php else: ?>

            <?php while ($item = $itens->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="item-card">
                        <img src="<?= $item['foto_item'] ?: 'img/default_food.png' ?>" class="item-img">

                        <div class="p-3">
                            <h5><?= $item['nome_item'] ?></h5>
                            <p class="text-muted"><?= $item['descricao_item'] ?></p>

                            <strong>R$ <?= number_format($item['preco_item'], 2, ',', '.') ?></strong>

                            <div class="mt-3 d-flex justify-content-between">
                                <a href="item_editar.php?id=<?= $item['id_item'] ?>" class="botao-cinza">Editar</a>
                                <a href="item_excluir.php?id=<?= $item['id_item'] ?>"
                                   onclick="return confirm('Tem certeza?')"
                                   class="botao-excluir">Excluir</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>

        <?php endif; ?>

    </div>
</div>

<!-- MODAL ADICIONAR ITEM (BOOTSTRAP 4) -->
<div class="modal fade" id="modalAdd" tabindex="-1" role="dialog" aria-labelledby="modalAddLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h3 class="title">Adicionar Item ao Cardápio</h3>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <form action="item_salvar.php" method="POST" enctype="multipart/form-data">

        <div class="modal-body">

          <label class="mt-2">Nome do item</label>
          <input type="text" name="nome_item" class="form-control" required>

          <label class="mt-3">Descrição</label>
          <textarea name="descricao_item" class="form-control" rows="3"></textarea>

          <label class="mt-3">Preço</label>
          <input type="number" step="0.01" name="preco_item" class="form-control" required>

          <label class="mt-3">Foto (upload)</label>
          <input type="file" name="foto_upload" class="form-control">

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-add">Salvar</button>
        </div>

      </form>

    </div>
  </div>
</div>

<?php include 'footer.php'; ?>

<script src="js/jquery-3.5.1.min.js"></script>
<script src="js/bootstrap.bundle.min.js"></script>

</body>
</html>
