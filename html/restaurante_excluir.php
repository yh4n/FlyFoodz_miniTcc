<?php
session_start();
require 'config.php';

if (!isset($_SESSION['id_restaurante'])) {
    header("Location: login.php");
    exit;
}

$id = intval($_GET['id']);

$sql = $conn->prepare("SELECT usuario_id FROM restaurantes WHERE id_restaurante = ?");
$sql->bind_param("i", $id);
$sql->execute();
$res = $sql->get_result();
$info = $res->fetch_assoc();
$usuarioId = $info['usuario_id'] ?? null;


$sql = $conn->prepare("
    DELETE itens_pedido 
    FROM itens_pedido
    JOIN pedidos ON pedidos.id_pedido = itens_pedido.pedido_id
    WHERE pedidos.restaurante_id = ?
");
$sql->bind_param("i", $id);
$sql->execute();

$sql = $conn->prepare("DELETE FROM pedidos WHERE restaurante_id = ?");
$sql->bind_param("i", $id);
$sql->execute();

$sql = $conn->prepare("DELETE FROM itens_cardapio WHERE restaurante_id = ?");
$sql->bind_param("i", $id);
$sql->execute();

$sql = $conn->prepare("DELETE FROM restaurantes WHERE id_restaurante = ?");
$sql->bind_param("i", $id);
$sql->execute();

if ($usuarioId) {
    $sql = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
    $sql->bind_param("i", $usuarioId);
    $sql->execute();
}


session_unset();
session_destroy();

header("Location: login.php");
exit;
?>
