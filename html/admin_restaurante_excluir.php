<?php
session_start();
require 'config.php';

if ($_SESSION['tipo_usuario'] !== 'admin') {
     header("Location: login.php"); exit; }

if ($_SESSION['tipo_usuario'] !== 'admin') {
     header("Location: login.php"); exit; }

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: admin_restaurante_listar.php");
    exit;
}

$id = (int)$_GET['id'];

$sql = $pdo->prepare("
    SELECT usuario_id, foto_restaurante 
    FROM restaurantes 
    WHERE id_restaurante = :id
");
$sql->execute([':id' => $id]);
$busca = $sql->fetch();

if ($busca) {

    if (!empty($busca['foto_restaurante'])) {
        $caminhoFoto = "uploads/" . $busca['foto_restaurante'];
        if (file_exists($caminhoFoto)) {
            unlink($caminhoFoto);
        }
    }

    $delRest = $pdo->prepare("DELETE FROM restaurantes WHERE id_restaurante = :id");
    $delRest->execute([':id' => $id]);

    $delUser = $pdo->prepare("DELETE FROM usuarios WHERE id = :u");
    $delUser->execute([':u' => $busca['usuario_id']]);
}

header("Location: admin_restaurante_listar.php");
exit;
?>
