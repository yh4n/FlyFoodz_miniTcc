<?php
session_start();
require 'config.php';

if (!isset($_SESSION['id']) || $_SESSION['tipo_usuario'] !== 'user') {
    header("Location: login.php");
    exit;
}

$usuario_id = intval($_SESSION['id']);
$id_pedido = isset($_POST['id_pedido']) ? intval($_POST['id_pedido']) : 0;

if ($id_pedido > 0) {

    $stmt = $conn->prepare("SELECT usuario_id, status FROM pedidos WHERE id_pedido = ?");
    $stmt->bind_param("i", $id_pedido);
    $stmt->execute();
    $r = $stmt->get_result()->fetch_assoc();

    if (!$r) {
        die("Pedido não encontrado.");
    }

    if ($r['usuario_id'] != $usuario_id) {
        die("Você não pode cancelar esse pedido.");
    }

    if ($r['status'] !== 'EM PREPARACAO') {
        die("Só é possível cancelar pedidos com status 'EM PREPARACAO'.");
    }

    $upd = $conn->prepare("UPDATE pedidos SET status = 'CANCELADO' WHERE id_pedido = ?");
    $upd->bind_param("i", $id_pedido);
    $upd->execute();

    header("Location: card3.php?id=" . $id_pedido);
    exit;
}

header("Location: card.php");
exit;
