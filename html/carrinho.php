<?php
session_start();
require 'config.php';

if (
    !isset($_SESSION['logado']) ||
    $_SESSION['logado'] !== true ||
    !in_array($_SESSION['tipo_usuario'], ['USER', 'user','usuario','USUARIO'])
) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

if (isset($_POST['id_item'])) {
    $item = [
        'id_item' => $_POST['id_item'],
        'nome_item' => $_POST['nome_item'],
        'preco_item' => $_POST['preco_item'],
        'quantidade' => $_POST['quantidade']
    ];
    $_SESSION['carrinho'][] = $item;

    header("Location: carrinho.php");
    exit;
}

if (isset($_GET['remover'])) {
    $id = $_GET['remover'];
    unset($_SESSION['carrinho'][$id]);
    $_SESSION['carrinho'] = array_values($_SESSION['carrinho']);
    header("Location: carrinho.php");
    exit;
}
?>
