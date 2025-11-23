<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isset($_POST['mobile'])) {
        echo "<script>alert('Você precisa aceitar os termos para continuar!'); history.back();</script>";
        exit;
    }

    $nome_restaurante = trim($_POST["nome_restaurante"]);
    $cidade_restaurante = trim($_POST["cidade"]);
    $email_restaurante = trim($_POST["email"]);
    $senha_restaurante = password_hash(trim($_POST["senha"]), PASSWORD_DEFAULT);
    $telefone_restaurante = trim($_POST["telefone"]);
    $horario_restaurante = trim($_POST["horario"]);
    $descricao_restaurante = trim($_POST["descricao"]);
    $cep_restaurante = trim($_POST["cep"]);


$foto_final = "uploads/restaurantes/default_restaurante.png";

if (!empty($_FILES['foto_restaurante']['name'])) {

    $arquivo = $_FILES['foto_restaurante'];
    $pasta = "uploads/restaurantes/";

    if (!is_dir($pasta)) {
        mkdir($pasta, 0777, true);
    }

    $nomeArquivo = uniqid() . "_" . basename($arquivo["name"]);
    $caminhoCompleto = $pasta . $nomeArquivo;

    if (move_uploaded_file($arquivo["tmp_name"], $caminhoCompleto)) {
    $foto_final = $pasta . $nomeArquivo;
}
}



    $tipo = "RESTAURANTE";
    $sqlUser = $conn->prepare("
        INSERT INTO usuarios (nome_usuario, email_usuario, senha_usuario, tipo_usuario)
        VALUES (?, ?, ?, ?)
    ");
    $sqlUser->bind_param("ssss", $nome_restaurante, $email_restaurante, $senha_restaurante, $tipo);

    if (!$sqlUser->execute()) {
        echo "Erro ao criar usuário restaurante: " . $conn->error;
        exit;
    }

    $usuario_id = $conn->insert_id;

    $sqlRest = $conn->prepare("
        INSERT INTO restaurantes (
            nome_restaurante, email_restaurante, senha_restaurante,
            telefone_restaurante, horario_restaurante, cidade_restaurante,
            cep_restaurante, descricao_restaurante, foto_restaurante, usuario_id
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $sqlRest->bind_param(
        "sssssssssi",
        $nome_restaurante, $email_restaurante, $senha_restaurante,
        $telefone_restaurante, $horario_restaurante, $cidade_restaurante,
        $cep_restaurante, $descricao_restaurante, $foto_final, $usuario_id
    );

    if ($sqlRest->execute()) {

        $idRestaurante = $conn->insert_id;

        session_unset();
        session_destroy();
        session_start();

        $_SESSION['logado'] = true;
        $_SESSION['id'] = $usuario_id;
        $_SESSION['id_restaurante'] = $idRestaurante;
        $_SESSION['nome_usuario'] = $nome_restaurante;
        $_SESSION['email_usuario'] = $email_restaurante;
        $_SESSION['tipo_usuario'] = "RESTAURANTE";
        $_SESSION['foto_restaurante'] = $foto_final;

        header("Location: index_restaurante.php");
        exit;

    } else {
        echo "Erro ao cadastrar restaurante: " . $conn->error;
    }
}
?>