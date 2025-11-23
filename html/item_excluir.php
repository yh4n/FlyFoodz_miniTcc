<?php
session_start();
require 'config.php';

if (!isset($_SESSION['id_restaurante'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

$sql = $conn->prepare("DELETE FROM itens_cardapio WHERE id_item = ?");
$sql->bind_param("i", $id);
$sql->execute();

header("Location: index_restaurante.php");
?>