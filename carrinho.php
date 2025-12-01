<?php
session_start();

// --- 1. CONEXÃO ROBUSTA (Igual aos outros arquivos) ---
if (file_exists('conexao.php')) {
    require_once 'conexao.php';
} elseif (file_exists('config/conexao.php')) {
    require_once 'config/conexao.php';
} elseif (file_exists('../conexao.php')) {
    require_once '../conexao.php';
} else {
    die("Erro: Arquivo de conexão não encontrado.");
}

// Verifica se o carrinho já existe na sessão, se não, cria um array vazio
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = array();
}

// --- LÓGICA DE ADICIONAR / REMOVER ---

// 1. Adicionar Item
if (isset($_GET['acao']) && $_GET['acao'] == 'add' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Se já tem o produto, aumenta a quantidade. Se não, adiciona 1.
    if (isset($_SESSION['carrinho'][$id])) {
        $_SESSION['carrinho'][$id]++;
    } else {
        $_SESSION['carrinho'][$id] = 1;
    }
    // Redireciona para limpar a URL
    header("Location: carrinho.php");
    exit;
}

// 2. Remover Item
if (isset($_GET['acao']) && $_GET['acao'] == 'del' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if (isset($_SESSION['carrinho'][$id])) {
        unset($_SESSION['carrinho'][$id]);
    }
    header("Location: carrinho.php");
    exit;
}

// --- LÓGICA DE EXIBIÇÃO ---

$produtos_no_carrinho = array();
$total_geral = 0;

// Se o carrinho não estiver vazio, busca os produtos no banco
if (count($_SESSION['carrinho']) > 0) {
    // Pega as chaves (IDs) do array de sessão
    $ids = implode(',', array_keys($_SESSION['carrinho']));
    
    // Busca só os produtos que estão no carrinho
    $sql = "SELECT * FROM produtos WHERE id IN ($ids)";
    $stmt = $pdo->query($sql);
    $produtos_no_carrinho = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Carrinho - Skin Glow</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        /* --- CSS GERAL (Mesmo padrão do Produtos) --- */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fff;
            color: #5d4037;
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

        .logo span { font-family: 'Playfair Display'; font-weight: bold; font-size: 1.5rem; color: #5d4037; }

        nav a {
            text-decoration: none;
            color: #8d6e63;
            margin: 0 15px;
            font-weight: 400;
            transition: color 0.3s;
        }
        nav a:hover { color: #5d4037; }

        /* CONTEÚDO PRINCIPAL */
        .main-container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 0 20px;
            flex: 1;
            width: 100%;
        }

        h1.page-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: #5d4037;
            margin-bottom: 30px;
            text-align: center;
        }

        /* TABELA DE CARRINHO */
        .cart-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            padding: 30px;
            border: 1px solid #fce4ec;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th {
            text-align: left;
            padding: 15px;
            color: #5d4037;
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            border-bottom: 2px solid #fce4ec;
        }

        td {
            padding: 20px 15px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        /* Estilização dos textos da tabela */
        .prod-nome { font-weight: 600; font-size: 1.05rem; }
        .prod-preco { color: #8d6e63; }
        .prod-subtotal { font-weight: bold; color: #5d4037; }

        /* Botão Remover (Discreto) */
        .btn-remover {
            color: #e57373;
            text-decoration: none;
            font-size: 0.9rem;
            border: 1px solid #e57373;
            padding: 5px 10px;
            border-radius: 20px;
            transition: 0.3s;
        }
        .btn-remover:hover {
            background: #e57373;
            color: white;
        }

        /* ÁREA DE TOTAIS E AÇÕES */
        .cart-footer {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .total-box {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: #5d4037;
        }

        .actions {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 25px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
            display: inline-block;
        }

        .btn-outline {
            border: 1px solid #5d4037;
            color: #5d4037;
        }
        .btn-outline:hover { background: #fce4ec; border-color: #fce4ec; }

        .btn-primary {
            background-color: #5d4037;
            color: white;
            box-shadow: 0 4px 10px rgba(93, 64, 55, 0.2);
        }
        .btn-primary:hover {
            background-color: #3e2723;
            transform: translateY(-2px);
        }

        /* CARRINHO VAZIO */
        .empty-cart {
            text-align: center;
            padding: 50px;
        }
        .empty-cart p {
            color: #8d6e63;
            font-size: 1.2rem;
            margin-bottom: 20px;
        }

        /* RODAPÉ (Igual ao produtos.php) */
        footer {
            background-color: #fce4ec;
            padding: 40px 20px;
            margin-top: auto;
            text-align: center;
            color: #8d6e63;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <header>
        <div class="logo">
            <span>Skin Glow</span>
        </div>
        <nav>
            <a href="index.php">Home</a>
            <a href="produtos.php">Produtos</a>
            <a href="#">Sobre</a>
        </nav>
    </header>

    <div class="main-container">
        <h1 class="page-title">Seu Carrinho de Compras</h1>

        <?php if (empty($produtos_no_carrinho)): ?>
            
            <div class="cart-card empty-cart">
                <p>Seu carrinho está vazio no momento.</p>
                <a href="produtos.php" class="btn btn-primary">Voltar às Compras</a>
            </div>

        <?php else: ?>

            <div class="cart-card">
                <table>
                    <thead>
                        <tr>
                            <th width="40%">Produto</th>
                            <th width="15%">Preço</th>
                            <th width="10%">Qtd</th>
                            <th width="20%">Subtotal</th>
                            <th width="15%">Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produtos_no_carrinho as $prod): ?>
                            <?php
                                $id = $prod['id'];
                                $qtd = $_SESSION['carrinho'][$id];
                                $subtotal = $prod['preco'] * $qtd;
                                $total_geral += $subtotal;
                            ?>
                            <tr>
                                <td>
                                    <span class="prod-nome"><?php echo htmlspecialchars($prod['nome']); ?></span>
                                </td>
                                
                                <td class="prod-preco">
                                    R$ <?php echo number_format($prod['preco'], 2, ',', '.'); ?>
                                </td>
                                
                                <td>
                                    <span style="background: #f4f4f9; padding: 5px 12px; border-radius: 10px; font-weight:bold;">
                                        <?php echo $qtd; ?>
                                    </span>
                                </td>
                                
                                <td class="prod-subtotal">
                                    R$ <?php echo number_format($subtotal, 2, ',', '.'); ?>
                                </td>
                                
                                <td>
                                    <a href="carrinho.php?acao=del&id=<?php echo $id; ?>" class="btn-remover" title="Remover item">
                                        Remover
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="cart-footer">
                    <div class="total-box">
                        Total: <strong>R$ <?php echo number_format($total_geral, 2, ',', '.'); ?></strong>
                    </div>

                    <div class="actions">
                        <a href="produtos.php" class="btn btn-outline">Continuar Comprando</a>
                        <a href="./checkout.php" class="btn btn-primary">Finalizar Compra</a>
                    </div>
                </div>
            </div>

        <?php endif; ?>
    </div>

    <footer>
        &copy; 2025 Skin Glow. Todos os direitos reservados.
    </footer>

</body>
</html>