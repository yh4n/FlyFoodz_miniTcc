<?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome_usuario'] ?? '');
    $email = trim($_POST['email_usuario'] ?? '');
    $senha = trim($_POST['senha_usuario'] ?? '');

    if (empty($nome) || empty($email) || empty($senha)) {
        $_SESSION['erro'] = "Preencha todos os campos!";
        header("Location: cadastrar.php");
        exit;
    }

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT id FROM usuarios WHERE email_usuario = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        $_SESSION['erro'] = "Este e-mail já está cadastrado!";
        header("Location: cadastrar.php");
        exit;
    }

    $sql = $conn->prepare("
        INSERT INTO usuarios (nome_usuario, email_usuario, senha_usuario, tipo_usuario)
        VALUES (?, ?, ?, 'user')
    ");
    $sql->bind_param("sss", $nome, $email, $senhaHash);

    if ($sql->execute()) {

        $idUser = $conn->insert_id;

        $_SESSION['logado'] = true;
        $_SESSION['id'] = $idUser;
        $_SESSION['nome_usuario'] = $nome;
        $_SESSION['email_usuario'] = $email;
        $_SESSION['tipo_usuario'] = "user";

        header("Location: index.php");
        exit;

    } else {
        $_SESSION['erro'] = "Erro ao cadastrar.";
        header("Location: cadastrar.php");
        exit;
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Cadastro</title>

<link href="css/bootstrap.min.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<style>
    body {
        font-family: "Lato", sans-serif;
        background: #f6f7f9;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        margin: 0;
    }


    .box {
        width: 380px;
        background: #fff;
        border-radius: 22px;
        padding: 45px 35px;
        box-shadow: 0 10px 35px rgba(0,0,0,0.08);
        animation: fadeIn .35s ease-in-out;
    }


    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(25px); }
        to { opacity: 1; transform: translateY(0); }
    }


    .logo {
        width: 115px;
        margin: 0 auto 20px;
        display: block;
    }


    h3 {
        text-align: center;
        font-weight: 700;
        font-size: 24px;
        margin-bottom: 25px;
        color: #024d52;
    }


    .input-group-text {
        background: #f1f1f1;
        border: none;
        border-radius: 14px 0 0 14px;
    }


    .form-control {
        height: 52px;
        border-radius: 0 14px 14px 0;
        border: none;
        background: #f1f1f1;
        font-size: 15px;
    }


    .form-control:focus {
        background: #e8e8e8;
        box-shadow: none;
    }


    .btn-main {
        width: 100%;
        height: 52px;
        border-radius: 14px;
        background: #025658;
        color: #fff;
        font-size: 17px;
        font-weight: 700;
        border: none;
        margin-top: 10px;
        transition: .25s;
    }


    .btn-main:hover {
        background: #00767e;
    }


    .alert-custom {
        margin-top: 15px;
        padding: 12px;
        text-align: center;
        border-radius: 14px;
        font-size: 14px;
    }


    .alert-success-custom {
        background: #e5ffe8;
        color: #107a20;
    }


    .alert-error-custom {
        background: #ffe5e5;
        color: #b30000;
    }


    .links {
        text-align: center;
        margin-top: 20px;
    }


    .links a {
        color: #025658;
        font-size: 14px;
        text-decoration: none;
        font-weight: 600;
    }


    .links a:hover {
        text-decoration: underline;
    }
        .box-wrapper {
    margin-top: 200px !important;
}
</style>
</head>
<body>

    <header class="fixed-top" id="mainHeader">
    <div class="container-fluid">
        <div class="row align-items-center">

            <div class="col-md-4 col-sm-4 col-6 d-flex align-items-center">
                <a href="index.php" id="logo" style="text-decoration: none;">
                    <img src="img/Logo_Empresa.png-removebg-preview.png"
                         alt="FlyFoodz"
                         style="height: 85px; width: auto;">
                </a>
            </div>

            <nav class="col-md-8 col-sm-8 col-6 d-flex justify-content-end">

                <div class="main-menu" style="display: flex; gap: 25px; align-items: center;">
                    <ul style="margin: 0; padding: 0; list-style: none; display: flex; gap: 25px;">
                        <li>
                            <a href="index.php" style="text-decoration: none;">Voltar Ao Início</a>
                        </li>
                    </ul>
                </div>

            </nav>

        </div>
    </div>
</header>
<style>
#mainHeader {
    background-color: #024d52ff;
    transition: background-color 0.3s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    padding: 8px 0;
}

#mainHeader ul li a {
    color: black !important;
    font-weight: 600;
    font-size: 17px;
}

#mainHeader ul li a:hover {
    color: #dddddd !important;
}

#mainHeader.scrolled {
    background-color: #00767eff;
}
</style>

<div class="box">


    <img src="img/logo_principal.png" class="logo">


    <h3>Criar sua conta</h3>


    <form action="cadastrar.php" method="POST">


        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" name="nome_usuario" class="form-control" placeholder="Nome completo" required>
        </div>


        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email_usuario" class="form-control" placeholder="E-mail" required>
        </div>


        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" name="senha_usuario" class="form-control" placeholder="Senha" required>
        </div>


        <button type="submit" class="btn-main">
            Criar Conta
        </button>


    </form>


    <div class="links">
        <a href="login.php">Já tenho conta</a>
    </div>


</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

</body>
</html>
