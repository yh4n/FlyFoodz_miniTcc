<?php
session_start();
require 'config.php';

if (!isset($_SESSION['id_restaurante'])) {
    header("Location: login.php");
    exit;
}

$id_restaurante = $_SESSION['id_restaurante'];

$nome = $_POST['nome_item'];
$descricao = $_POST['descricao_item'];
$preco = $_POST['preco_item'];
$foto = $_POST['foto_item'];

$foto_final = "";

if (!empty($_FILES['foto_upload']['name'])) {

    if (!is_dir("uploads")) {
        mkdir("uploads");
    }

    $nomeArquivo = time() . "_" . $_FILES['foto_upload']['name'];
    if (!is_dir("uploads/itens")) {
    mkdir("uploads/itens", 0777, true);
    }

    $caminho = "uploads/itens/" . $nomeArquivo;


    if (move_uploaded_file($_FILES['foto_upload']['tmp_name'], $caminho)) {
        $foto_final = $caminho;
    } else {
        $foto_final = $foto ?: "img/default_food.png";
    }

} else {
    if (!empty($foto)) {
        $foto_final = $foto;
    } else {
        $foto_final = "img/default_food.jpg";
    }
}

$sql = $conn->prepare("
    INSERT INTO itens_cardapio 
    (nome_item, descricao_item, preco_item, foto_item, restaurante_id) 
    VALUES (?, ?, ?, ?, ?)
");

$sql->bind_param("ssdsi", $nome, $descricao, $preco, $foto_final, $id_restaurante);
$sql->execute();

header("Location: index_restaurante.php");
?>