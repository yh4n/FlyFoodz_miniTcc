<?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

if (!isset($_SESSION['id']) || $_SESSION['tipo_usuario'] !== 'user') {
    header("Location: login.php");
    exit;
}

$usuario_id = intval($_SESSION['id']);
$item_id = intval($_POST['item_id']);
$restaurante_id = intval($_POST['restaurante_id']);
$quantidade = 1;

$stmtCheck = $conn->prepare("SELECT id, quantidade FROM carrinho WHERE usuario_id = ? AND item_id = ?");
$stmtCheck->bind_param("ii", $usuario_id, $item_id);
$stmtCheck->execute();
$resCheck = $stmtCheck->get_result();

if ($resCheck->num_rows > 0) {
    $row = $resCheck->fetch_assoc();
    $nova_qtd = $row['quantidade'] + $quantidade;
    $stmtUpdate = $conn->prepare("UPDATE carrinho SET quantidade = ? WHERE id = ?");
    $stmtUpdate->bind_param("ii", $nova_qtd, $row['id']);
    $stmtUpdate->execute();
} else {
    $stmtInsert = $conn->prepare("INSERT INTO carrinho (usuario_id, item_id, quantidade) VALUES (?, ?, ?)");
    $stmtInsert->bind_param("iii", $usuario_id, $item_id, $quantidade);
    $stmtInsert->execute();
}

header("Location: restaurante.php?id=$restaurante_id&add=ok");
exit;
?>
