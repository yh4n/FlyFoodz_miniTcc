<?php 
session_start();
require 'config.php';

if(!isset($_SESSION['id_motorista'])) {
    header("Location: login.php");
    exit;
}

$id_motorista = $_SESSION['id_motorista'];

$stmt = $conn->prepare("SELECT nome_motorista, email_motorista, telefone_motorista, transporte_motorista, status_motorista 
                        FROM motoristas WHERE id_motorista = ?");
$stmt->bind_param("i", $id_motorista);
$stmt->execute();
$result = $stmt->get_result();
$m = $result->fetch_assoc();
$stmt->close();

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">

 <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>FlyFoodz - Painel_Motorista</title>

    <link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon">

    <link href="css/animate.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/menu.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/responsive.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">

<style>
body { background:#eef2f2; font-family:Arial; }

.card {
    margin:40px auto;
    width:90%;
    max-width:750px;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 3px 10px rgba(0,0,0,.15);
}

.avatar {
    width:85px;
    height:85px;
    border-radius:999px;
    border:3px solid #046a71;
    object-fit:cover;
}

.status-btn {
    padding:10px 18px;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
    border:none;
    margin-top:10px;
}
.online { background:#00c853; color:white; }
.offline { background:#e53935; color:white; }

.btn-gray {
    background:#6c757d;
    color:white;
    padding:10px 18px;
    border-radius:8px;
    font-weight:bold;
    border:none;
}
.btn-gray:hover { background:#5a6268; }

.btn-red {
    background:#e53935;
    color:white;
    padding:10px 18px;
    border-radius:8px;
    font-weight:bold;
    border:none;
}
.btn-red:hover { background:#c62828; }

.status-badge {
    padding:6px 14px;
    border-radius:20px;
    font-size:14px;
    font-weight:bold;
    margin-top:8px;
    display:inline-block;
}
.badge-online { background:#00c853; color:white; }
.badge-offline { background:#e53935; color:white; }

</style>

</head>
<body>

<?php include 'navbar.php'; ?>

<div class="card" style="margin-top:120px;"> 
    
    <div style="display:flex; align-items:center; gap:20px;">
        <img src="uploads/usuarios/foto_motorista.png" class="avatar">

        <div>
            <h2 style="margin:0; color:#024d52;"><?= $m['nome_motorista'] ?></h2>
            <p><strong>Transporte:</strong> <?= $m['transporte_motorista'] ?></p>

            <?php if($m['status_motorista'] === "online"): ?>
                <span style="padding:6px 12px; background:#00c853; color:white; border-radius:6px; font-weight:bold;">
                    ● Online
                </span>
            <?php else: ?>
                <span style="padding:6px 12px; background:#e53935; color:white; border-radius:6px; font-weight:bold;">
                    ● Offline
                </span>
            <?php endif; ?>
        </div>
    </div>

    <hr>

    <div style="display:flex; justify-content:space-between; align-items:center;">

    <div style="display:flex; gap:10px;">
        <a href="motorista_editar.php?id=<?= $id_motorista ?>" 
           class="status-btn" 
           style="background:#0277bd; color:white;">Editar</a>

        <form action="motorista_excluir.php" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir sua conta?')">
    <input type="hidden" name="id_motorista" value="<?= $id_motorista ?>">
    <button type="submit" class="status-btn" style="background:#b71c1c; color:white;">
        Excluir
    </button>
</form>


        <a href="logout.php" 
           class="status-btn" 
           style="background:#6d6d6d; color:white;">Sair da Conta</a>
    </div>

    <form method="POST" action="motorista_status.php">
        <input type="hidden" name="id_motorista" value="<?= $id_motorista ?>">

        <?php if($m['status_motorista'] === "online"): ?>
            <button class="status-btn offline" name="status" value="offline">
                Ficar Offline
            </button>
        <?php else: ?>
            <button class="status-btn online" name="status" value="online">
                Ficar Online
            </button>
        <?php endif; ?>
    </form>

</div>


</div>


<?php include 'footer.php'; ?>

</body>
</html>
