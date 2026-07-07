<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comida Italiana</title>
    <link rel="stylesheet" href="style/style.css">
    <script src="script/script.js" defer></script>
</head>
<body>
    <header class="site-header">
        <div class="brand">
            <div class="brand-mark">🍝</div>
            <div>
                <h1>Comida Italiana</h1>
                <p>Sabores autênticos em cada prato</p>
            </div>
        </div>
        <nav class="main-nav">
            <a href="index.php">Início</a>
            <a href="historico/historico.php">Meus pedidos</a>
            <?php if(isset($_SESSION['usuario_id'])): ?>
                <a href="login/logout.php">Sair</a>
            <?php else: ?>
                <a href="login/login.php">Entrar</a>
                <a href="novo/register.php">Criar conta</a>
            <?php endif; ?>
            <a href="adm/admin.php">Admin</a>
        </nav>
    </header>

    <main class="page-container">
        <section class="hero">
            <div>
                <h2>Pratos especiais todos os dias</h2>
                <p>Monte seu pedido com massas, pizzas e receitas tradicionais da cozinha italiana.</p>
                <a class="button" href="login/login.php">Faça seu login</a>
            </div>
        </section>

        <section id="pratos-dia">
            <h2>Pratos do Dia</h2>
            <div class="grid">
                <div class="produto">
                    <div class="produto-icon">🍝</div>
                    <h3>Lasanha</h3>
                    <p>Molho especial, queijo e massa fresca.</p>
                    <button type="button">Adicionar ao carrinho</button>
                </div>
                <div class="produto">
                    <div class="produto-icon">🍕</div>
                    <h3>Pizza Margherita</h3>
                    <p>Tomate, muçarela e manjericão.</p>
                    <button type="button">Adicionar ao carrinho</button>
                </div>
                <div class="produto">
                    <div class="produto-icon">🥗</div>
                    <h3>Salada Caprese</h3>
                    <p>Tomate, muçarela e pesto.</p>
                    <button type="button">Adicionar ao carrinho</button>
                </div>
            </div>
        </section>

        <section id="pratos-famosos">
            <h2>Pratos Famosos</h2>
            <div class="grid">
                <div class="produto">
                    <div class="produto-icon">🍝</div>
                    <h3>Espaguete à Bolonhesa</h3>
                    <p>Clássico da tradição italiana.</p>
                </div>
                <div class="produto">
                    <div class="produto-icon">🥟</div>
                    <h3>Ravioli</h3>
                    <p>Recheio de queijo e ervas.</p>
                </div>
                <div class="produto">
                    <div class="produto-icon">🍰</div>
                    <h3>Tiramisu</h3>
                    <p>Sobremesa leve e cremosa.</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <p>CNPJ: 00.000.000/0001-00</p>
        <nav>
            <a href="#">Trabalhe Conosco</a> |
            <a href="#">Sobre Nós</a> |
            <a href="#">Nossas Filiais</a>
        </nav>
    </footer>
</body>
</html>
