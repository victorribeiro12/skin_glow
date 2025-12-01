<?php
session_start();

// Limpa o carrinho, pois a "compra" foi feita
if (isset($_SESSION['carrinho'])) {
    unset($_SESSION['carrinho']);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Obrigado - Skin Glow</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fff;
            color: #5d4037;
            text-align: center;
            padding: 50px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 80vh;
        }

        .check-icon {
            width: 80px;
            height: 80px;
            background-color: #27ae60;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin-bottom: 30px;
            box-shadow: 0 10px 20px rgba(39, 174, 96, 0.3);
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            margin-bottom: 20px;
        }

        p {
            font-size: 1.1rem;
            color: #8d6e63;
            max-width: 500px;
            line-height: 1.6;
            margin-bottom: 40px;
        }

        .btn-home {
            background-color: #5d4037;
            color: white;
            padding: 15px 40px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-home:hover {
            background-color: #3e2723;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(93, 64, 55, 0.2);
        }
    </style>
</head>
<body>

    <div class="check-icon">✓</div>
    
    <h1>Pedido Realizado!</h1>
    
    <p>Obrigado por comprar na Skin Glow. Seu pagamento foi aprovado com sucesso e estamos preparando seus produtos com todo carinho.</p>

    <a href="produtos.php" class="btn-home">Continuar Comprando</a>

</body>
</html>