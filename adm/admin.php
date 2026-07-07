<?php
session_start();
require_once __DIR__ . '/../login/conexao.php';

if (!isset($_SESSION['usuario_id']) || ($_SESSION['usuario_nome'] ?? '') !== 'admin') {
    echo "Acesso restrito. Apenas administradores.";
    exit;
}

$sqlProdutos = "SELECT * FROM produtos";
$resultProdutos = $conn->query($sqlProdutos);

$sqlPedidos = "SELECT p.*, u.nome FROM pedidos p 
               JOIN usuarios u ON p.usuario_id = u.id 
               ORDER BY p.data_pedido DESC";
$resultPedidos = $conn->query($sqlPedidos);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo</title>
    <link rel="stylesheet" href="../style/adm.css">
</head>
<body>
    <div class="admin-shell">
        <header class="admin-header">
            <div>
                <h1>Painel Administrativo</h1>
                <p>Gerencie produtos, pedidos e relatórios da loja.</p>
            </div>
            <nav>
                <a href="novoproduto.php">Novo produto</a>
                <a href="dashboard.php">Dashboard</a>
                <a href="relatorio.php">Relatório</a>
                <a href="../index.php">Voltar ao site</a>
            </nav>
        </header>

        <section class="admin-card">
            <h2>Produtos</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th><th>Nome</th><th>Categoria</th><th>Preço</th><th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($produto = $resultProdutos->fetch_assoc()): ?>
                    <tr>
                        <td><?= $produto['id'] ?></td>
                        <td><?= htmlspecialchars($produto['nome']) ?></td>
                        <td><?= htmlspecialchars($produto['categoria']) ?></td>
                        <td>R$ <?= number_format($produto['preco'], 2, ',', '.') ?></td>
                        <td>
                            <a href="editar_produto.php?id=<?= $produto['id'] ?>">Editar</a>
                            <a href="deletar_produto.php?id=<?= $produto['id'] ?>">Excluir</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <p><a class="button" href="novoproduto.php">Adicionar Novo Produto</a></p>
        </section>

        <section class="admin-card">
            <h2>Pedidos</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th><th>Cliente</th><th>Data</th><th>Status</th><th>Total</th><th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($pedido = $resultPedidos->fetch_assoc()): ?>
                    <tr>
                        <td><?= $pedido['id'] ?></td>
                        <td><?= htmlspecialchars($pedido['nome']) ?></td>
                        <td><?= $pedido['data_pedido'] ?></td>
                        <td><?= htmlspecialchars($pedido['status']) ?></td>
                        <td>R$ <?= number_format($pedido['total'], 2, ',', '.') ?></td>
                        <td>
                            <a href="detalhes_pedido.php?id=<?= $pedido['id'] ?>">Ver Detalhes</a>
                            <a href="atualizar_status.php?id=<?= $pedido['id'] ?>">Atualizar Status</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>
    </div>
</body>
</html>
