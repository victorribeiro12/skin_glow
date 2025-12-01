<?php
session_start();
require_once 'conexao.php';

// Busca todos os produtos do banco
$stmt = $pdo->query("SELECT * FROM produtos");
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Produtos - Skin Glow</title>
    <link rel="stylesheet" href="css/login-style.css">
    <style>
        .container { max-width: 900px; margin: 0 auto; padding: 20px; }
        .grid-produtos { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
        .card { background: white; padding: 20px; border-radius: 10px; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .preco { color: #6c5ce7; font-weight: bold; font-size: 1.2em; }
        .btn-comprar { background: #6c5ce7; color: white; padding: 10px; display: block; text-decoration: none; border-radius: 5px; margin-top: 10px; }
        .btn-comprar:hover { background: #5649c0; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    </style>
</head>
<body>

<div class="container">
    <div class="top-bar">
        <h1>Nossos Produtos</h1>
        <a href="carrinho.php">🛒 Ver Carrinho</a>
    </div>

    <div class="grid-produtos">
        <?php foreach ($produtos as $prod): ?>
            <div class="card">
                <img src="img/<?php echo $prod['imagem']; ?>" alt="Produto" style="width:100px; height:100px; object-fit:contain;"> 
                <h3><?php echo htmlspecialchars($prod['nome']); ?></h3>
                <p><?php echo $prod['descricao']; ?></p>
                <p class="preco">R$ <?php echo number_format($prod['preco'], 2, ',', '.'); ?></p>
                
                <a href="carrinho.php?acao=add&id=<?php echo $prod['id']; ?>" class="btn-comprar">
                    Adicionar ao Carrinho
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>