
<?php
session_start();

// 1. Tenta carregar a conexão (mesma lógica do cadastro para não dar erro)
if (file_exists('conexao.php')) {
    require_once 'conexao.php';
} elseif (file_exists('config/conexao.php')) {
    require_once 'config/conexao.php';
} else {
    die("Erro fatal: Arquivo de conexão não encontrado.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Recebe e limpa os dados
    $email = trim($_POST['email']);
    $senha_postada = trim($_POST['senha']);

    // Verifica se campos estão vazios
    if (empty($email) || empty($senha_postada)) {
        header("Location: login.php?erro=Preencha e-mail e senha.");
        exit;
    }

    try {
        // 2. Busca o usuário no banco pelo E-MAIL
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        // 3. Verifica se achou o usuário E se a senha bate com o hash
        if ($usuario && password_verify($senha_postada, $usuario['senha'])) {
            
            // --- SUCESSO: LOGIN REALIZADO ---

            // Salva os dados na sessão para usar em outras páginas (index, perfil, etc)
            $_SESSION['loggedin'] = true;
            $_SESSION['id_usuario'] = $usuario['id'];
            $_SESSION['nome_usuario'] = $usuario['nome'];
            $_SESSION['email_usuario'] = $usuario['email'];
            
            // Garante que a foto tenha um valor, mesmo se for null no banco
            $_SESSION['foto_usuario'] = !empty($usuario['foto_perfil']) ? $usuario['foto_perfil'] : 'default.png';

            // Redireciona para a página principal
            header("Location: index.php");
            exit;
            
        } else {
            // --- FALHA: SENHA OU E-MAIL INCORRETOS ---
            header("Location: login.php?erro=E-mail ou senha inválidos.");
            exit;
        }

    } catch (PDOException $e) {
        // Erro técnico de conexão
        header("Location: login.php?erro=Erro ao conectar no banco.");
        exit;
    }
} else {
    // Se tentar acessar o arquivo direto pela URL
    header("Location: login.php");
    exit;
}
?>
