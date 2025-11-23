<?php
session_start();
require 'config.php';

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    echo "Você precisa estar logado.";
    exit;
}

if (!isset($_SESSION['tipo_usuario']) ||
   ($_SESSION['tipo_usuario'] !== 'usuario' && $_SESSION['tipo_usuario'] !== 'USER')) {
    echo "Acesso negado. Apenas usuários podem alterar informações.";
    exit;
}

$id = $_SESSION['id'];
$novo_nome = trim($_POST['novo_nome'] ?? '');
$nova_senha = trim($_POST['nova_senha'] ?? '');

$sql = $conn->prepare("SELECT senha_usuario FROM usuarios WHERE id = ?");
$sql->bind_param("i", $id);
$sql->execute();
$result = $sql->get_result();
$info = $result->fetch_assoc();

if (!$info) {
    echo "Usuário não encontrado.";
    exit;
}

if ($nova_senha === "") {
    $senha_final = $info['senha_usuario'];
} else {
    $senha_final = password_hash($nova_senha, PASSWORD_DEFAULT);
}

$sqlUpdate = $conn->prepare("UPDATE usuarios SET nome_usuario = ?, senha_usuario = ? WHERE id = ?");
$sqlUpdate->bind_param("ssi", $novo_nome, $senha_final, $id);

if ($sqlUpdate->execute()) {
    $_SESSION['nome_usuario'] = $novo_nome;
    header("Location: painel_usuario.php?msg=sucesso");
    exit;
} else {
    header("Location: painel_usuario.php?msg=erro");
    exit;
}
?>
