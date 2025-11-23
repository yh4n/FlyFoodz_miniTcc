<?php
session_start();
require 'config.php';

if (!isset($_SESSION['id'])) {
    die("Você precisa estar logado para avaliar!");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Acesso inválido.");
}

$id_restaurante = intval($_POST['restaurante_id']);
$nota = intval($_POST['nota']);

if ($nota < 1 || $nota > 5) {
    die("Nota inválida!");
}

$sql = $conn->prepare("SELECT avaliacao_restaurante FROM restaurantes WHERE id_restaurante = ?");
$sql->bind_param("i", $id_restaurante);
$sql->execute();
$dados = $sql->get_result()->fetch_assoc();

if (!$dados) {
    die("Restaurante não encontrado.");
}

$avaliacao_atual = $dados['avaliacao_restaurante'];

if ($avaliacao_atual === null) {
    $avaliacao_atual = 0;
    $total = 0;
} else {
    $avaliacao_atual = floatval($avaliacao_atual);
    $total = 1; 
}

$nova_media = ($avaliacao_atual + $nota) / 2;

$update = $conn->prepare("
    UPDATE restaurantes 
    SET avaliacao_restaurante = ?
    WHERE id_restaurante = ?
");
$update->bind_param("di", $nova_media, $id_restaurante);
$update->execute();

header("Location: restaurante.php?id=" . $id_restaurante);
exit;
