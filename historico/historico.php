<?php
session_start();
require_once __DIR__ . '/../login/conexao.php';

if(!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY data_pedido DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['usuario_id']);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Histórico de Compras</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
    <h2>Histórico de Pedidos</h2>
    <?php while($pedido = $result->fetch_assoc()): ?>
        <div class="pedido">
            <p>Pedido #<?= $pedido['id'] ?> - <?= $pedido['status'] ?> - <?= $pedido['data_pedido'] ?></p>
            <p>Total: R$ <?= number_format($pedido['total'], 2, ',', '.') ?></p>
            
            <?php
            $sqlItens = "SELECT i.*, p.nome FROM itens_pedido i 
                         JOIN produtos p ON i.produto_id = p.id 
                         WHERE pedido_id = ?";
            $stmtItens = $conn->prepare($sqlItens);
            $stmtItens->bind_param("i", $pedido['id']);
            $stmtItens->execute();
            $resultItens = $stmtItens->get_result();
            ?>
            <ul>
                <?php while($item = $resultItens->fetch_assoc()): ?>
                    <li><?= $item['nome'] ?> - <?= $item['quantidade'] ?>x (R$ <?= number_format($item['preco_unitario'], 2, ',', '.') ?>)</li>
                <?php endwhile; ?>
            </ul>
        </div>
    <?php endwhile; ?>
</body>
</html>
