<?php
session_start();
require 'config.php';

if (!isset($_SESSION['id']) || $_SESSION['tipo_usuario'] !== 'user') {
    header("Location: login.php");
    exit;
}

$usuario_id = intval($_SESSION['id']);

$stmt = $conn->prepare("
    SELECT c.id AS carrinho_id, i.id_item, i.nome_item, i.preco_item, i.restaurante_id, c.quantidade
    FROM carrinho c
    JOIN itens_cardapio i ON c.item_id = i.id_item
    WHERE c.usuario_id = ?
");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$res = $stmt->get_result();
$cart_items = $res->fetch_all(MYSQLI_ASSOC);

if (empty($cart_items)) {
    die("Carrinho vazio.");
}

$cliente = $_SESSION['cliente_temp'] ?? [];

$nome_pedido = $cliente['nome'] ?? '';
$telefone_pedido = $cliente['telefone'] ?? '';
$cep_pedido = $cliente['cep'] ?? '';
$ponto_referencia = '';
$observacao = $cliente['observacao'] ?? '';
$origem = '';
$destino = $cliente['endereco'] ?? '';
$created_at = date('Y-m-d H:i:s');

if (empty($nome_pedido) || empty($telefone_pedido) || empty($destino)) {
    die("Preencha nome, telefone e endereço antes de finalizar.");
}

$groups = [];
foreach ($cart_items as $it) {
    $rid = $it['restaurante_id'];
    if (!isset($groups[$rid])) $groups[$rid] = [];
    $groups[$rid][] = $it;
}

$conn->begin_transaction();

try {
    $created_order_ids = [];

    foreach ($groups as $restaurante_id => $items) {

        $valor = 0.0;
        foreach ($items as $it) {
            $valor += floatval($it['preco_item']) * intval($it['quantidade']);
        }

        $valor_final = $valor + 5.00;

        $status = 'EM PREPARACAO';
        $motorista_id = NULL;
        $status_motorista = 'offline';

        $stmt = $conn->prepare("
            INSERT INTO pedidos 
            (nome_pedido, telefone_pedido, cep_pedido, observacao, status, usuario_id, restaurante_id, motorista_id, status_motorista, destino, valor, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "sssssiiisdds",
            $nome_pedido,
            $telefone_pedido,
            $cep_pedido,
            $observacao,
            $status,
            $usuario_id,
            $restaurante_id,
            $motorista_id,
            $status_motorista,
            $destino,
            $valor_final,
            $created_at
        );

        $stmt->execute();
        $pedido_id = $stmt->insert_id;
        $created_order_ids[] = $pedido_id;

        $ins = $conn->prepare("
            INSERT INTO itens_pedido 
            (pedido_id, nome_item_pedido, preco_item_pedido, quantidade_item_pedido) 
            VALUES (?, ?, ?, ?)
        ");

        foreach ($items as $it) {
            $nome_item_pedido = $it['nome_item'];
            $preco_item_pedido = $it['preco_item'];
            $quantidade_item_pedido = $it['quantidade'];

            $ins->bind_param("isdi", $pedido_id, $nome_item_pedido, $preco_item_pedido, $quantidade_item_pedido);
            $ins->execute();
        }
    }

    $del = $conn->prepare("DELETE FROM carrinho WHERE usuario_id = ?");
    $del->bind_param("i", $usuario_id);
    $del->execute();

    $conn->commit();

    $_SESSION['last_pedidos'] = $created_order_ids;

    $first = $created_order_ids[0] ?? 0;
    header("Location: card3.php?id=" . intval($first));
    exit;

} catch (Exception $e) {
    $conn->rollback();
    die("Erro ao salvar pedido: " . $e->getMessage());
}
