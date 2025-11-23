<?php
session_start();
require 'config.php';

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    echo "<p class='text-danger text-center mt-5'>Você precisa estar logado para entrar.</p>";
    exit;
}

if (
    !isset($_SESSION['tipo_usuario']) ||
    ($_SESSION['tipo_usuario'] !== 'usuario' && $_SESSION['tipo_usuario'] !== 'user')
) {
    echo "<p class='text-danger text-center mt-5'>Você precisa estar logado como usuário para entrar.</p>";
    exit;
}



$id = $_SESSION['id'];

$sql = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
$sql->bind_param("i", $id);
$sql->execute();
$result = $sql->get_result();
$user = $result->fetch_assoc();


if (!$user) {
  echo "<p class='text-danger text-center mt-5'>Usuário não encontrado!</p>";
  exit;
}


$foto = !empty($user['foto_usuario']) ? $user['foto_usuario'] : 'default.png';
$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['salvar_avatar'])) {

  if (!empty($_POST['avatar'])) {
    $avatar = $_POST['avatar'];

    $sqlAvatar = $conn->prepare("UPDATE usuarios SET foto_usuario = ? WHERE id = ?");
    $sqlAvatar->bind_param("si", $avatar, $id);
    $sqlAvatar->execute();

    $_SESSION['foto_usuario'] = $avatar;

    $msg = "Avatar alterado com sucesso!";
    $foto = $avatar;
  }
}


?>
<!DOCTYPE html>
<html lang="pt-BR">


<head>
  <meta charset="UTF-8">
  <title>FlyFoodz - Painel_Usuário</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <link href="css/animate.min.css" rel="stylesheet">
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="css/menu.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <link href="css/responsive.css" rel="stylesheet">
  <link href="css/elegant_font/elegant_font.min.css" rel="stylesheet">
  <link href="css/fontello/css/fontello.min.css" rel="stylesheet">
  <link href="css/magnific-popup.css" rel="stylesheet">
  <link href="css/pop_up.css" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>


  <style>
    body {
      background: #f2f6f9;
    }
    .title {
            color: #046a71;
            font-weight: 700;
            margin-bottom: 18px;
        }

    .perfil-container {
      display: flex;
      flex-wrap: wrap;
      gap: 30px;
      justify-content: center;
      margin-top: 120px;
    }


    .card-google {
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 3px 12px rgba(0, 0, 0, 0.12);
      padding: 25px;
      width: 330px;
      text-align: center;
    }


    .card-google img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid #ccc;
      margin-bottom: 10px;
      cursor: pointer;
    }


    .btn-google {
      background: #024d52ff;
      border: none;
      color: #fff;
      font-weight: bold;
      padding: 10px;
      width: 100%;
      border-radius: 6px;
      transition: 0.2s;
    }


    .btn-google:hover {
      background: #08a7b3ff;
    }


    .avatar-card {
      background: #fff;
      width: 650px;
      padding: 25px;
      border-radius: 18px;
      box-shadow: 0 3px 12px rgba(0, 0, 0, 0.12);
    }


    .avatar-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(90px, 1fr));
      gap: 15px;
    }


    .avatar-option {
      cursor: pointer;
      text-align: center;
    }


    .avatar-option img {
      width: 85px;
      height: 85px;
      border-radius: 50%;
      border: 3px solid transparent;
      object-fit: cover;
      transition: 0.2s;
    }


    .avatar-option input {
      display: none;
    }


    .avatar-option input:checked+img {
      border-color: #024d52ff;
      transform: scale(1.1);
    }


    #mainHeader {
      background: #024d52;
      padding: 10px 0;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 10;
    }


    #mainHeader a {
      color: white !important;
      font-weight: 500;
      margin-right: 15px;
    }
  </style>
</head>


<body>
<?php include 'navbar.php'; ?>

  <div class="perfil-container">

    <div class="card-google">

  <img src="uploads/usuarios/<?php echo htmlspecialchars($foto); ?>" 
       id="fotoPerfil"
       style="cursor:pointer; border-radius:50%; width:120px; height:120px; object-fit:cover;">

  <h4><?php echo htmlspecialchars($user['nome_usuario']); ?></h4>
  <p class="text-muted mb-0">E-mail: <?php echo htmlspecialchars($user['email_usuario']); ?></p>
  <p class="text-muted">Nível: <strong><?php echo htmlspecialchars($user['tipo_usuario']); ?></strong></p>

  <hr>

  <button class="btn-google mt-3" data-bs-toggle="modal" data-bs-target="#modalAlterarSenha">
    Mudar Informações
  </button>
  <br><br>
  <a href="logout.php" class="btn-google mt-3" style="background:#d9534f;">
    Sair da conta
  </a>
</div>


    <div class="avatar-card">
      <h5 class="mb-3"><b>Escolher Avatar</b></h5>

      <form action="" method="POST">
        <div class="avatar-grid">

          <?php
          $files = glob("uploads/usuarios/*.{png,jpg,jpeg}", GLOB_BRACE);
          $bloqueados = ["foto_admin.png", "foto_motorista.png", "foto_restaurante.png"];

          foreach ($files as $file):
            $fn = basename($file);

          if (in_array($fn, $bloqueados)) continue;
          ?>
    <label class="avatar-option">
        <input type="radio" name="avatar" value="<?php echo $fn; ?>">
        <img src="uploads/usuarios/<?php echo $fn; ?>">
    </label>
        <?php endforeach; ?>
        </div>

        <button class="btn-google mt-3" name="salvar_avatar">Salvar Avatar</button>
      </form>
    </div>

  </div>

  </div>

  <div class="modal fade" id="modalAlterarSenha" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">

        <form action="usuario_atualizar.php" method="POST" id="formSenha">

          <div class="modal-header">
            <h5 class="modal-title"><h3 class="title">Alterar Informações</h3></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body">

            <label class="form-label">Novo nome:</label>
            <input type="text" class="form-control mb-2" name="novo_nome"
              value="<?= htmlspecialchars($user['nome_usuario']) ?>" required>


            <label class="form-label">Nova senha:</label>
            <input type="password" class="form-control" name="nova_senha" id="nova_senha" minlength="6">


            <label class="form-label mt-2">Confirmar senha:</label>
            <input type="password" class="form-control" id="confirmar_senha" minlength="6">


            <small id="erroSenha" class="text-danger" style="display:none;">
              As senhas não coincidem.
            </small>

          </div>

          <button type="submit" class="btn-google mt-3"
          style="max-width: 300px; width: 100%; display: flex; justify-content: center; margin-left: auto; margin-right: auto;">
          Salvar alterações
          </button>
          <br>

        </form> 

      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


  <script>
    document.getElementById("formSenha").addEventListener("submit", function(e) {
      let senha = document.getElementById("nova_senha").value;
      let confirmar = document.getElementById("confirmar_senha").value;


      if (senha !== confirmar) {
        e.preventDefault();
        document.getElementById("erroSenha").style.display = "block";
      }
    });

    let cropper = null;

    document.getElementById("fotoPerfil").addEventListener("click", function() {
      let modalFoto = new bootstrap.Modal(document.getElementById("modalFoto"));
      modalFoto.show();
    });

    document.getElementById("inputFoto").addEventListener("change", function(event) {
      const file = event.target.files[0];
      if (!file) return;


      const img = document.getElementById("imagemCrop");
      img.style.display = "block";
      img.src = URL.createObjectURL(file);


      if (cropper) cropper.destroy();


      cropper = new Cropper(img, {
        aspectRatio: 1,
        viewMode: 1,
        dragMode: "move",
        background: false,
        guides: false,
        zoomable: true
      });
    });

    document.getElementById("btnSalvarCrop").addEventListener("click", function() {
      if (!cropper) return;


      cropper.getCroppedCanvas({
        width: 500,
        height: 500
      }).toBlob(function(blob) {


        const formData = new FormData();
        formData.append("foto_cortada", blob, "perfil.png");


        fetch("upload_perfil_crop.php", {
            method: "POST",
            body: formData
          })
          .then(res => res.text())
          .then(data => {
            alert("Foto atualizada com sucesso!");
            location.reload();
          });
      });
    });
  </script>
</body>
</html>