<?php
session_start();
require 'config.php';

if (!isset($_POST['id_motorista']) || !isset($_POST['status'])) {
    header("Location: index_motorista.php");
    exit;
}

$id = $_POST['id_motorista'];
$status = $_POST['status'];

$sql = $conn->prepare("UPDATE motoristas SET status_motorista = ? WHERE id_motorista = ?");
$sql->bind_param("si", $status, $id);
$sql->execute();

header("Location: index_motorista.php");
exit;
