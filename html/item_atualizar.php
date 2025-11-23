<?php
session_start();
require 'config.php';

if (!isset($_SESSION['id_restaurante'])) {
    header("Location: login.php");
    exit;
}

$id = $_POST['id_item'];
$nome = $_POST['nome_item'];
$descricao = $_POST['descricao_item'];
$preco = $_POST['preco_item'];
$fotoAtual = $_POST['foto_atual'];

$foto_final = $fotoAtual;

if (!empty($_FILES['foto_item']['name'])) {

    if (!is_dir("uploads/itens")) {
        mkdir("uploads/itens", 0777, true);
    }

    $nomeArquivo = time() . "_" . $_FILES['foto_item']['name'];
    $caminho = "uploads/itens/" . $nomeArquivo;

    if (move_uploaded_file($_FILES['foto_item']['tmp_name'], $caminho)) {
        $foto_final = $caminho;
    }
}

$sql = $conn->prepare("
    UPDATE itens_cardapio 
    SET nome_item=?, descricao_item=?, preco_item=?, foto_item=? 
    WHERE id_item=?
");

$sql->bind_param("ssdsi", $nome, $descricao, $preco, $foto_final, $id);
$sql->execute();

header("Location: index_restaurante.php");
exit;
?>
