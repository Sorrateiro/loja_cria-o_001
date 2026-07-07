<?php
session_start();
require_once __DIR__ . '/../login/conexao.php';
$id = (int)($_GET['id'] ?? 0);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes do pedido</title>
    <link rel="stylesheet" href="../style/adm.css">
</head>
<body>
    <div class="admin-shell">
        <header class="admin-header">
            <div>
                <h1>Detalhes do pedido</h1>
                <p>Pedido #<?= $id ?></p>
            </div>
            <nav>
                <a href="admin.php">Voltar</a>
            </nav>
        </header>
        <section class="admin-card">
            <p>Os detalhes completos do pedido podem ser implementados aqui.</p>
        </section>
    </div>
</body>
</html>
