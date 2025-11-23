<?php
session_start();
require 'config.php';

if (!isset($_SESSION['id_motorista'])) {
    header("Location: login.php");
    exit;
}

$id = intval($_POST['id_motorista']);

$stmt = $conn->prepare("SELECT usuario_id FROM motoristas WHERE id_motorista = ?");
$stmt->bind_param("i", $idMotorista);
$stmt->execute();
$result = $stmt->get_result();
$info = $result->fetch_assoc();
$stmt->close();

if (!$info) {
    echo "Motorista não encontrado.";
    exit;
}

$usuarioId = $info['usuario_id'];

$stmt1 = $conn->prepare("DELETE FROM pedidos WHERE motorista_id = ?");
$stmt1->bind_param("i", $idMotorista);
$stmt1->execute();
$stmt1->close();

$stmt2 = $conn->prepare("DELETE FROM motoristas WHERE id_motorista = ?");
$stmt2->bind_param("i", $idMotorista);
$stmt2->execute();
$stmt2->close();

$stmt3 = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
$stmt3->bind_param("i", $usuarioId);
$stmt3->execute();
$stmt3->close();

session_unset();
session_destroy();

header("Location: login.php");
exit;
?>
