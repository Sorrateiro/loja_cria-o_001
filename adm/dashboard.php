<?php
session_start();
require_once __DIR__ . '/../login/conexao.php';

if (!isset($_SESSION['usuario_id']) || ($_SESSION['usuario_nome'] ?? '') !== 'admin') {
    echo "Acesso restrito.";
    exit;
}

$sql = "SELECT MONTH(data_pedido) AS mes, SUM(total) AS total_vendas 
        FROM pedidos 
        GROUP BY MONTH(data_pedido)";
$result = $conn->query($sql);

$vendas = [];
while ($row = $result->fetch_assoc()) {
    $vendas[$row['mes']] = $row['total_vendas'];
}

$sql2 = "SELECT p.nome, SUM(i.quantidade) AS qtd 
         FROM itens_pedido i 
         JOIN produtos p ON i.produto_id = p.id 
         GROUP BY p.nome 
         ORDER BY qtd DESC LIMIT 5";
$result2 = $conn->query($sql2);

$produtos = [];
$qtds = [];
while ($row = $result2->fetch_assoc()) {
    $produtos[] = $row['nome'];
    $qtds[] = $row['qtd'];
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrativo</title>
    <link rel="stylesheet" href="../style/adm.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="admin-shell">
        <header class="admin-header">
            <div>
                <h1>Dashboard Administrativo</h1>
                <p>Resumo rápido das vendas e produtos mais vendidos.</p>
            </div>
            <nav>
                <a href="admin.php">Voltar</a>
            </nav>
        </header>

        <section class="admin-card">
            <h2>Vendas por Mês</h2>
            <canvas id="graficoVendas"></canvas>
        </section>

        <section class="admin-card">
            <h2>Top 5 Produtos Mais Vendidos</h2>
            <canvas id="graficoProdutos"></canvas>
        </section>

        <script>
            const ctx1 = document.getElementById('graficoVendas').getContext('2d');
            new Chart(ctx1, {
                type: 'line',
                data: {
                    labels: [<?php echo implode(",", array_keys($vendas)); ?>],
                    datasets: [{
                        label: 'Vendas (R$)',
                        data: [<?php echo implode(",", array_values($vendas)); ?>],
                        borderColor: '#b22222',
                        fill: false
                    }]
                }
            });

            const ctx2 = document.getElementById('graficoProdutos').getContext('2d');
            new Chart(ctx2, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode($produtos); ?>,
                    datasets: [{
                        label: 'Quantidade Vendida',
                        data: <?php echo json_encode($qtds); ?>,
                        backgroundColor: '#2e8b57'
                    }]
                }
            });
        </script>
    </div>
</body>
</html>
