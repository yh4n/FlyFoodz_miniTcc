<?php
session_start();
require 'config.php';

if (!isset($_GET['id'])) {
    die("ID inválido");
}

$id = intval($_GET['id']);

$check = $pdo->prepare("SELECT COUNT(*) FROM pedidos WHERE usuario_id = ?");
$check->execute([$id]);

if ($check->fetchColumn() > 0) {
    die("Não é possível excluir: este usuário possui pedidos vinculados.");
}

$sel = $pdo->prepare("SELECT foto_usuario, tipo_usuario FROM usuarios WHERE id=?");
$sel->execute([$id]);
$user = $sel->fetch();

if (!$user) {
    die("Usuário não encontrado");
}

if ($user['tipo_usuario'] === 'USER' && !empty($user['foto_usuario'])) {
    @unlink("uploads/usuarios/" . $user['foto_usuario']);
}

$del = $pdo->prepare("DELETE FROM usuarios WHERE id=?");
$del->execute([$id]);

header("Location: admin_usuario_listar.php");
exit;
?>
