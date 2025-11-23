<?php 
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome_motorista'] ?? '');
    $senha = trim($_POST['senha_motorista'] ?? '');
    $email = trim($_POST['email_motorista'] ?? '');
    $telefone = trim($_POST['telefone_motorista'] ?? '');
    $transporte = strtoupper(trim($_POST['transporte'] ?? ''));

    if (empty($nome) || empty($senha) || empty($email) || empty($telefone) || empty($transporte)) {
        echo "<script>alert('Preencha todos os campos.'); history.back();</script>";
        exit;
    }

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    $u = $conn->prepare("
        INSERT INTO usuarios (nome_usuario, email_usuario, senha_usuario, tipo_usuario)
        VALUES (?, ?, ?, 'MOTORISTA')
    ");
    $u->bind_param("sss", $nome, $email, $senhaHash);

    if (!$u->execute()) {
        if ($conn->errno === 1062) {
            echo "<script>alert('Este e-mail já está em uso!!'); history.back();</script>";
        } else {
            echo "<script>alert('[ERRO] Não foi possível criar o usuário motorista.'); history.back();</script>";
        }
        exit;
    }

    $novo_usuario_id = $u->insert_id;
    $u->close();

    $m = $conn->prepare("
        INSERT INTO motoristas 
        (nome_motorista, senha_motorista, email_motorista, telefone_motorista, transporte_motorista, usuario_id)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $m->bind_param("sssssi", $nome, $senhaHash, $email, $telefone, $transporte, $novo_usuario_id);
    $m->execute();

    $idMotorista = $m->insert_id;
    $m->close();

    if ($idMotorista > 0) {

        session_unset();
        session_destroy();
        session_start();

        $_SESSION['logado'] = true;
        $_SESSION['id'] = $novo_usuario_id;
        $_SESSION['id_motorista'] = $idMotorista;
        $_SESSION['nome_usuario'] = $nome;
        $_SESSION['email_usuario'] = $email;
        $_SESSION['tipo_usuario'] = "motorista";

        echo "<script>
                alert('Motorista cadastrado com sucesso!');
                window.location.href='index_motorista.php';
              </script>";
        exit;
    }

    echo "<script>alert('[ERRO] Não foi possível cadastrar o motorista.'); history.back();</script>";
}
?>
