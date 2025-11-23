<?php
session_start();
require 'config.php';

if (
    !isset($_SESSION['logado']) ||
    $_SESSION['logado'] !== true ||
    !in_array($_SESSION['tipo_usuario'], ['USER', 'user','usuario','USUARIO'])
) {
    header("Location: login.php");
    exit;
}

$usuario_id = intval($_SESSION['id']);
$item_id = isset($_POST['item_id']) ? intval($_POST['item_id']) : 0;
$quantidade = isset($_POST['quantidade']) ? max(1,intval($_POST['quantidade'])) : 1;

if (!$item_id) {
    header("Location: restaurante.php");
    exit;
}

$stmt = $conn->prepare("SELECT id_item FROM itens_cardapio WHERE id_item = ?");
$stmt->bind_param("i", $item_id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {
    die("Item não encontrado.");
}

$stmt = $conn->prepare("SELECT id, quantidade FROM carrinho WHERE usuario_id = ? AND item_id = ?");
$stmt->bind_param("ii", $usuario_id, $item_id);
$stmt->execute();
$r = $stmt->get_result();

if ($r->num_rows > 0) {
    $row = $r->fetch_assoc();
    $newQtd = $row['quantidade'] + $quantidade;
    $upd = $conn->prepare("UPDATE carrinho SET quantidade = ? WHERE id = ?");
    $upd->bind_param("ii", $newQtd, $row['id']);
    $upd->execute();
} else {
    $ins = $conn->prepare("INSERT INTO carrinho (usuario_id, item_id, quantidade) VALUES (?, ?, ?)");
    $ins->bind_param("iii", $usuario_id, $item_id, $quantidade);
    $ins->execute();
}

header("Location: restaurante.php?id=" . (isset($_POST['restaurante_id']) ? intval($_POST['restaurante_id']) : ""));
exit;
