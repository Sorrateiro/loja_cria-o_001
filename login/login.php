<?php
session_start();
require_once __DIR__ . '/conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    $sql = "SELECT * FROM usuarios WHERE email = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $usuario = $result->fetch_assoc();

        if (password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            header("Location: ../index.php");
            exit;
        } else {
            $erro = "Senha incorreta!";
        }
    } else {
        $erro = "Usuário não encontrado!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Comida Italiana</title>
    <link rel="stylesheet" href="../style/login.css">
</head>
<body>
    <div class="auth-card">
        <h2>Entrar</h2>
        <?php if (isset($erro)) echo "<p class='error'>$erro</p>"; ?>
        <form method="POST" action="">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" required>

            <label for="senha">Senha</label>
            <input id="senha" type="password" name="senha" required>

            <button type="submit">Entrar</button>
        </form>
        <p><a href="../novo/register.php">Criar nova conta</a></p>
        <p><a href="../index.php">Voltar à página inicial</a></p>
    </div>
</body>
</html>
