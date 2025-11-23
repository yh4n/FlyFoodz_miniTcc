<?php
session_start();
require 'config.php';

if (!isset($_SESSION['logado'])) {
    exit("Acesso negado");
}

$id = intval($_POST['id']);
$status = $_POST['status'];

$sql = $conn->prepare("UPDATE pedidos SET status = ? WHERE id_pedido = ?");
$sql->bind_param("si", $status, $id);
$sql->execute();

header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
