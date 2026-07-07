<?php
session_start();
require_once __DIR__ . '/../login/conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    $sql = "SELECT id FROM usuarios WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $erro = "Este email já está cadastrado!";
    } else {
        $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $nome, $email, $senhaHash);

        if ($stmt->execute()) {
            $_SESSION['usuario_id'] = $stmt->insert_id;
            $_SESSION['usuario_nome'] = $nome;
            header("Location: ../index.php");
            exit;
        } else {
            $erro = "Erro ao cadastrar. Tente novamente.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Comida Italiana</title>
    <link rel="stylesheet" href="../style/novo.css">
</head>
<body>
    <div class="auth-card">
        <h2>Cadastro</h2>
        <?php if (isset($erro)) echo "<p class='error'>$erro</p>"; ?>
        <form method="POST" action="">
            <label for="nome">Nome</label>
            <input id="nome" type="text" name="nome" required>

            <label for="email">Email</label>
            <input id="email" type="email" name="email" required>

            <label for="senha">Senha</label>
            <input id="senha" type="password" name="senha" required>

            <button type="submit">Cadastrar</button>
        </form>
        <p><a href="../login/login.php">Já tem conta? Faça login</a></p>
        <p><a href="../index.php">Voltar à página inicial</a></p>
    </div>
</body>
</html>
