<?php
session_start();

// --- 1. LÓGICA DE CONEXÃO (CORRIGIDA) ---
// Tenta achar o arquivo de conexão em vários lugares para não dar erro
if (file_exists('conexao.php')) {
    require_once 'conexao.php';
} elseif (file_exists('config/conexao.php')) {
    require_once 'config/conexao.php';
} elseif (file_exists('../conexao.php')) {
    require_once '../conexao.php';
} else {
    // Se não achar, para tudo e avisa
    die("Erro Crítico: O arquivo de conexão com o banco não foi encontrado.");
}

// --- 2. BUSCA PRODUTOS NO BANCO ---
try {
    // Se a pessoa digitou algo na busca
    $termoBusca = isset($_GET['busca']) ? trim($_GET['busca']) : '';

    if ($termoBusca) {
        $stmt = $pdo->prepare("SELECT * FROM produtos WHERE nome LIKE ? OR descricao LIKE ?");
        $stmt->execute(["%$termoBusca%", "%$termoBusca%"]);
    } else {
        $stmt = $pdo->query("SELECT * FROM produtos");
    }
    
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erro ao carregar produtos: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nossos Produtos - Skin Glow</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        /* --- CSS BASEADO NO SEU LAYOUT --- */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fff;
            color: #5d4037; /* Tom marrom/escuro do texto */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* CABEÇALHO */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 50px;
            background: #fff;
            box-shadow: 0 1px 5px rgba(0,0,0,0.05);
        }

        .logo img { height: 40px; } /* Ajuste conforme seu logo */

        nav a {
            text-decoration: none;
            color: #8d6e63;
            margin: 0 15px;
            font-weight: 400;
        }

        .header-actions { display: flex; align-items: center; gap: 20px; }
        
        .btn-login {
            background-color: #5d4037;
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: 500;
        }

        /* ÁREA PRINCIPAL */
        .hero-section {
            text-align: center;
            padding: 60px 20px;
        }

        h1.titulo-principal {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            color: #5d4037;
            margin-bottom: 10px;
        }

        p.subtitulo {
            color: #e57373; /* Tom rosado/salmão do subtítulo */
            font-size: 1.1rem;
            margin-bottom: 40px;
        }

        /* BARRA DE BUSCA */
        .search-container {
            max-width: 600px;
            margin: 0 auto 50px auto;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 15px 20px;
            border: 1px solid #ddd;
            border-radius: 30px;
            font-size: 1rem;
            outline: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        }

        /* GRID DE PRODUTOS */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px 80px 20px;
            flex: 1;
        }

        .grid-produtos {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
        }

        .card {
            background: white;
            border: 1px solid #fce4ec;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            transition: transform 0.3s;
        }

        .card:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }

        .card img {
            width: 100%;
            height: 200px;
            object-fit: contain;
            margin-bottom: 15px;
        }

        .card h3 {
            font-family: 'Playfair Display', serif;
            color: #5d4037;
            font-size: 1.2rem;
            margin-bottom: 5px;
        }

        .card p.desc { font-size: 0.9rem; color: #888; margin-bottom: 15px; }
        
        .card .preco {
            display: block;
            font-size: 1.3rem;
            color: #5d4037;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .btn-comprar {
            display: inline-block;
            background-color: #5d4037;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
        }
        .btn-comprar:hover { background-color: #3e2723; }

        /* RODAPÉ (FOOTER) */
        footer {
            background-color: #fce4ec; /* Rosa claro igual da foto */
            padding: 60px 20px;
            margin-top: auto;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 40px;
            text-align: left;
        }

        .footer-col h4 {
            font-family: 'Playfair Display', serif;
            color: #5d4037;
            margin-bottom: 20px;
            font-size: 1.2rem;
        }

        .footer-col ul { list-style: none; }
        .footer-col ul li { margin-bottom: 10px; }
        .footer-col a { text-decoration: none; color: #5d4037; }
        .footer-col p { color: #8d6e63; }

        .copyright {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #f8bbd0;
            color: #8d6e63;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <header>
        <div class="logo">
            <span style="font-family: 'Playfair Display'; font-weight: bold; font-size: 1.5rem;">Skin Glow</span>
        </div>
        <nav>
            <a href="index.php">Home</a>
            <a href="produtos.php" style="font-weight: bold;">Produtos</a>
            <a href="#">Sobre</a>
        </nav>
        <div class="header-actions">
            <a href="carrinho.php" style="color: #5d4037; font-size: 1.2rem;">🛒</a>
            
            <?php if(isset($_SESSION['loggedin'])): ?>
                <a href="index.php" class="btn-login">Minha Conta</a>
            <?php else: ?>
                <a href="login.php" class="btn-login">Login</a>
            <?php endif; ?>
        </div>
    </header>

    <main>
        <div class="hero-section">
            <h1 class="titulo-principal">Nossos Produtos</h1>
            <p class="subtitulo">Descubra a linha completa para uma pele radiante e saudável.</p>

            <form action="produtos.php" method="GET" class="search-container">
                <input type="text" name="busca" class="search-input" placeholder="Buscar por nome ou descrição..." value="<?php echo isset($_GET['busca']) ? $_GET['busca'] : ''; ?>">
            </form>
        </div>

        <div class="container">
            <div class="grid-produtos">
                <?php if (count($produtos) > 0): ?>
                    
                    <?php foreach ($produtos as $prod): ?>
                        <div class="card">
                            <img src="img/<?php echo $prod['imagem']; ?>" 
                                 alt="<?php echo htmlspecialchars($prod['nome']); ?>"
                                 onerror="this.src='https://via.placeholder.com/300x300/fce4ec/5d4037?text=Skin+Glow'">
                            
                            <h3><?php echo htmlspecialchars($prod['nome']); ?></h3>
                            <p class="desc"><?php echo htmlspecialchars($prod['descricao']); ?></p>
                            <span class="preco">R$ <?php echo number_format($prod['preco'], 2, ',', '.'); ?></span>
                            
                            <a href="carrinho.php?acao=add&id=<?php echo $prod['id']; ?>" class="btn-comprar">Comprar</a>
                        </div>
                    <?php endforeach; ?>

                <?php else: ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #888;">
                        <h3>Nenhum produto encontrado.</h3>
                        <p>Verifique o banco de dados ou tente outra busca.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-col">
                <h4>Skin Glow</h4>
                <p>Sua pele, radiante e saudável.</p>
            </div>
            <div class="footer-col">
                <h4>Navegação</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="produtos.php">Produtos</a></li>
                    <li><a href="index.php">Minha Conta</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Siga-nos</h4>
                <ul>
                    <li><a href="#">Instagram</a></li>
                    <li><a href="#">TikTok</a></li>
                    <li><a href="#">Facebook</a></li>
                </ul>
            </div>
        </div>
        <div class="copyright">
            &copy; 2025 Skin Glow. Todos os direitos reservados.
        </div>
    </footer>

</body>
</html>