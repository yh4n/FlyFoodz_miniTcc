<?php session_start(); ?>
<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>FlyFoodz - Login</title>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">


  <style>
    body {
      font-family: "Inter", sans-serif;
      background: linear-gradient(135deg, #ffffff 0%, #f5f7f9 100%);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0;
    }


    .login-wrapper {
      width: 100%;
      max-width: 420px;
      padding: 48px 40px;
      border-radius: 28px;
      background: #ffffffcc;
      backdrop-filter: blur(12px);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
      border: 1px solid rgba(0, 0, 0, 0.05);
      animation: fadeIn 0.35s ease-out;
    }


    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(25px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .login-logo {
      width: 145px;
      display: block;
      margin: 0 auto 15px;
      filter: drop-shadow(0 3px 6px rgba(0, 0, 0, 0.15));
    }

    .login-title {
      text-align: center;
      font-size: 26px;
      font-weight: 700;
      color: #033e40;
      margin-bottom: 28px;
      letter-spacing: -0.5px;
    }

    .form-label {
      font-weight: 600;
      color: #033e40;
      font-size: 14px;
      margin-bottom: 6px;
    }

    .form-control {
      height: 56px;
      border-radius: 14px;
      border: 1.5px solid #d8dde2;
      font-size: 15px;
      padding: 0 16px;
      transition: 0.25s;
      background: #fdfdfd;
    }

    .form-control:focus {
      border-color: #028a8e;
      box-shadow: 0 0 0 4px rgba(2, 138, 142, 0.18);
    }

    .btn-login {
      background: #028a8e;
      border: none;
      height: 56px;
      font-size: 18px;
      color: #fff;
      border-radius: 16px;
      font-weight: 700;
      letter-spacing: 0.2px;
      transition: 0.25s;
      margin-top: 10px;
      box-shadow: 0 4px 15px rgba(2, 138, 142, 0.25);
    }

    .btn-login:hover {
      background: #016b6e;
      box-shadow: 0 6px 22px rgba(2, 138, 142, 0.35);
      transform: translateY(-1px);
    }

    .error-box {
      margin-top: 16px;
      padding: 13px;
      border-radius: 14px;
      background: #ffe3e3;
      color: #a80000;
      border: 1px solid #ffcccc;
      font-size: 14px;
      text-align: center;
      font-weight: 600;
    }

    .links {
      margin-top: 20px;
      text-align: center;
      font-size: 15px;
    }


    .links a {
      color: #026d71;
      text-decoration: none;
      font-weight: 600;
      transition: 0.2s;
    }
    .login-wrapper {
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

<div class="login-wrapper">

    <a href="index.php">
      <img src="img/logo_principal.png" alt="FlyFoodz" class="login-logo">
    </a>


    <h3 class="login-title">Acesso ao Sistema</h3>
    <form action="valida_login.php" method="POST">

      <label class="form-label">E-mail</label>
      <input type="email" name="email_usuario" class="form-control mb-3" placeholder="exemplo@email.com" required>

      <label class="form-label">Senha</label>
      <input type="password" name="senha_usuario" class="form-control mb-3" placeholder="••••••••" required>

      <button type="submit" class="btn btn-login w-100">Entrar</button>


      <?php if (isset($_SESSION['erro'])): ?>
        <div class="error-box">
          <?= $_SESSION['erro']; unset($_SESSION['erro']); ?>
        </div>
      <?php endif; ?>


    </form>


    <!-- Link para cadastro -->
    <div class="links">
      <a href="cadastrar.php">Criar conta</a><br>
    </div>


  </div>

</body>
</html>
