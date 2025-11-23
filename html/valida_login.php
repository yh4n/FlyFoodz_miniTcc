<?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$email = trim($_POST['email_usuario'] ?? '');
$senhaDigitada = trim($_POST['senha_usuario'] ?? '');

if (empty($email) || empty($senhaDigitada)) {
    $_SESSION['erro'] = "Preencha todos os campos.";
    header("Location: login.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE email_usuario = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    $_SESSION['erro'] = "E-mail ou senha incorretos!";
    header("Location: login.php");
    exit;
}

$user = $result->fetch_assoc();

if (!password_verify($senhaDigitada, $user['senha_usuario'])) {
    $_SESSION['erro'] = "E-mail ou senha incorretos!";
    header("Location: login.php");
    exit;
}

$_SESSION['logado'] = true;
$_SESSION['id'] = $user['id'];
$_SESSION['nome_usuario'] = $user['nome_usuario'];
$_SESSION['email_usuario'] = $user['email_usuario'];

$_SESSION['foto_usuario'] = $user['foto_usuario'] ?? null; 

$tipo = strtolower(trim($user['tipo_usuario']));
$_SESSION['tipo_usuario'] = $tipo;

if ($tipo === "restaurante") {
    $sqlR = $conn->prepare("SELECT id_restaurante FROM restaurantes WHERE usuario_id = ?");
    $sqlR->bind_param("i", $user['id']);
    $sqlR->execute();
    $resR = $sqlR->get_result();

    if ($resR->num_rows === 1) {
        $rest = $resR->fetch_assoc();
        $_SESSION['id_restaurante'] = $rest['id_restaurante'];
    } else {
        $_SESSION['erro'] = "Restaurante não encontrado!";
        header("Location: login.php");
        exit;
    }
}

if ($tipo === "motorista") {
    $sqlM = $conn->prepare("SELECT id_motorista FROM motoristas WHERE usuario_id = ?");
    $sqlM->bind_param("i", $user['id']);
    $sqlM->execute();
    $resM = $sqlM->get_result();

    if ($resM->num_rows === 1) {
        $mot = $resM->fetch_assoc();
        $_SESSION['id_motorista'] = $mot['id_motorista'];
    } else {
        $_SESSION['erro'] = "Motorista não encontrado!";
        header("Location: login.php");
        exit;
    }
}



switch ($tipo) {

    case "admin":
        header("Location: index_admin.php");
        break;

    case "user":
        header("Location: index.php");
        break;

    case "motorista":
        header("Location: index_motorista.php");
        break;

    case "restaurante":
        header("Location: index_restaurante.php");
        break;
}

exit;
?>
