<?php
session_start();
require_once __DIR__ . '/../login/conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST['nome'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $preco = (float)($_POST['preco'] ?? 0);
    $imagem = trim($_POST['imagem'] ?? '');

    $sql = "INSERT INTO produtos (nome, categoria, preco, imagem) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssds", $nome, $categoria, $preco, $imagem);

    if ($stmt->execute()) {
        $mensagem = "Produto cadastrado com sucesso!";
    } else {
        $mensagem = "Erro ao cadastrar produto.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Produto</title>
    <link rel="stylesheet" href="../style/adm.css">
</head>
<body>
    <div class="admin-shell">
        <header class="admin-header">
            <div>
                <h1>Novo Produto</h1>
                <p>Cadastre novos itens para a loja.</p>
            </div>
            <nav>
                <a href="admin.php">Voltar</a>
            </nav>
        </header>

        <section class="admin-card">
            <?php if (isset($mensagem)) echo "<p class='success'>$mensagem</p>"; ?>
            <form method="POST" class="form-grid">
                <label>Nome</label>
                <input type="text" name="nome" required>

                <label>Categoria</label>
                <input type="text" name="categoria" required>

                <label>Preço</label>
                <input type="number" step="0.01" name="preco" required>

                <label>Imagem (URL)</label>
                <input type="text" name="imagem">

                <button type="submit">Cadastrar Produto</button>
            </form>
        </section>
    </div>
</body>
</html>
