<?php 
session_start();
require 'config.php';

if (!isset($_SESSION['id_restaurante'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['id_restaurante'];

$nome = $_POST['nome_restaurante'];
$email = $_POST['email_restaurante'];
$telefone = $_POST['telefone_restaurante'];
$horario = $_POST['horario_restaurante'];
$cidade = $_POST['cidade_restaurante'];
$cep = $_POST['cep_restaurante'];
$descricao = $_POST['descricao_restaurante'];

$foto_final = $_POST['foto_atual'] ?? "default_restaurante.png";

if (!empty($_FILES['foto_restaurante']['name'])) {

    $arquivo = $_FILES['foto_restaurante'];
    $pasta = "uploads/restaurantes/";

    if (!is_dir($pasta)) mkdir($pasta, 0777, true);

    $nomeArquivo = uniqid() . "_" . basename($arquivo["name"]);
    $caminhoCompleto = $pasta . $nomeArquivo;

    if (move_uploaded_file($arquivo["tmp_name"], $caminhoCompleto)) {
        $foto_final = $pasta . $nomeArquivo;
    }
}

$sql = $conn->prepare("
    UPDATE restaurantes 
    SET nome_restaurante=?, email_restaurante=?, telefone_restaurante=?, 
        horario_restaurante=?, cidade_restaurante=?, cep_restaurante=?, 
        descricao_restaurante=?, foto_restaurante=?
    WHERE id_restaurante=?
");

$sql->bind_param(
    "ssssssssi", 
    $nome, $email, $telefone, $horario, $cidade, $cep, $descricao, $foto_final, $id
);

$sql->execute();

header("Location: index_restaurante.php");
exit;
?>
