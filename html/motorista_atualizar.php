<?php
session_start();
require 'config.php';

if (!isset($_SESSION['id_motorista'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['id_motorista'];

$nome = $_POST['nome_motorista'];
$email = $_POST['email_motorista'];
$telefone = $_POST['telefone_motorista'];
$transporte = $_POST['transporte_motorista'];
$senha = $_POST['senha_motorista'];

if (!empty($senha)) {
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
    $sql = $conn->prepare("
        UPDATE motoristas
        SET nome_motorista=?, email_motorista=?, telefone_motorista=?, transporte_motorista=?, senha_motorista=?
        WHERE id_motorista=?
    ");
    $sql->bind_param("sssssi", $nome, $email, $telefone, $transporte, $senhaHash, $id);

} else {
    $sql = $conn->prepare("
        UPDATE motoristas
        SET nome_motorista=?, email_motorista=?, telefone_motorista=?, transporte_motorista=?
        WHERE id_motorista=?
    ");
    $sql->bind_param("ssssi", $nome, $email, $telefone, $transporte, $id);
}

$sql->execute();

header("Location: index_motorista.php");
exit;
?>
