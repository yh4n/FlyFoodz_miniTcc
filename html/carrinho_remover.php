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
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id) {
    $stmt = $conn->prepare("DELETE FROM carrinho WHERE id = ? AND usuario_id = ?");
    $stmt->bind_param("ii", $id, $usuario_id);
    $stmt->execute();
}

header("Location: card.php");
exit;
