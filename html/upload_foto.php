<?php
session_start();
require 'config.php';

if (!isset($_SESSION['id'])) {
    echo "ERRO: Usuário não logado.";
    exit;
}

$id = $_SESSION['id'];

/* Pega tipo do usuário pra bloquear alteração de avatar para restaurante/motorista */
$sqlTipo = $conn->prepare("SELECT tipo_usuario FROM usuarios WHERE id = ?");
$sqlTipo->bind_param("i", $id);
$sqlTipo->execute();
$resTipo = $sqlTipo->get_result()->fetch_assoc();
$tipoUsuario = $resTipo['tipo_usuario'] ?? 'usuario';

/* ============================================================
   1 — SALVAR FOTO RECORTADA (se ainda usar cropper no futuro)
   ============================================================ */
if (isset($_FILES['foto_cortada'])) {

    if ($tipoUsuario !== 'usuario') {
        echo "ERRO: Apenas usuários comuns podem enviar foto personalizada.";
        exit;
    }

    if (!is_dir('uploads')) {
        mkdir('uploads', 0777, true);
    }

    $ext = ".png";
    $novoNome = "crop_" . uniqid() . $ext;
    if (!is_dir("uploads/usuarios")) {
        mkdir("uploads/usuarios", 0777, true);
    }

    $caminho = "uploads/usuarios/" . $novoNome;

    if (move_uploaded_file($_FILES['foto_cortada']['tmp_name'], $caminho)) {

        $sql = $conn->prepare("UPDATE usuarios SET foto_usuario = ? WHERE id = ?");
        $sql->bind_param("si", $novoNome, $id);

        if ($sql->execute()) {
            $_SESSION['foto_usuario'] = $novoNome;
            echo "OK";
            exit;
        } else {
            echo "ERRO SQL";
            exit;
        }

    } else {
        echo "ERRO ao mover arquivo";
        exit;
    }
}

if (isset($_POST['avatar'])) {

    if ($tipoUsuario !== 'usuario') {
        echo "ERRO: Restaurantes e motoristas não podem alterar avatar.";
        exit;
    }

    $avatar = $_POST['avatar'];

    $sql = $conn->prepare("UPDATE usuarios SET foto_usuario = ? WHERE id = ?");
    $sql->bind_param("si", $avatar, $id);

    if ($sql->execute()) {
        $_SESSION['foto_usuario'] = $avatar;
        echo "OK";
        exit;
    } else {
        echo "Erro ao salvar avatar.";
        exit;
    }
}

echo "Nenhuma ação válida detectada.";
exit;
