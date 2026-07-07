<?php
session_start();
require_once __DIR__ . '/../login/conexao.php';

if(!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Exemplo: carrinho armazenado em sessão
$carrinho = $_SESSION['carrinho'] ?? [];

if(empty($carrinho)) {
    echo "Seu carrinho está vazio!";
    exit;
}

// Calcula total
$total = 0;
foreach($carrinho as $item) {
    $total += $item['preco'] * $item['quantidade'];
}

// Cria pedido
$sql = "INSERT INTO pedidos (usuario_id, total) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("id", $_SESSION['usuario_id'], $total);
$stmt->execute();
$pedido_id = $stmt->insert_id;

// Insere itens
foreach($carrinho as $item) {
    $sql = "INSERT INTO itens_pedido (pedido_id, produto_id, quantidade, preco_unitario) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiid", $pedido_id, $item['id'], $item['quantidade'], $item['preco']);
    $stmt->execute();
}

// Limpa carrinho
unset($_SESSION['carrinho']);

echo "Pedido realizado com sucesso! <a href='historico.php'>Ver histórico</a>";
?>
