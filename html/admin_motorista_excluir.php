<?php
session_start();
require 'config.php';

if ($_SESSION['tipo_usuario'] !== 'admin') {
     header("Location: login.php"); exit; }

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: admin_motorista_listar.php");
    exit;
}

$sql = $pdo->prepare("SELECT usuario_id FROM motoristas WHERE id_motorista = :id");
$sql->execute([':id' => $id]);
$busca = $sql->fetch();

if ($busca) {

    $sqlDoMot = $pdo->prepare("DELETE FROM motoristas WHERE id_motorista = :id");
    $sqlDoMot->execute([':id' => $id]);

    $sqlDoUser = $pdo->prepare("DELETE FROM usuarios WHERE id = :u");
    $sqlDoUser->execute([':u' => $busca['usuario_id']]);
}

header("Location: admin_motorista_listar.php");
exit;
?>
