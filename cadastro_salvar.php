<?php
session_start();
require_once './conexao.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Recebe os dados do formulário e limpa espaços extras
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);

    // 2. Validação básica: verifica se está vazio
    if (empty($nome) || empty($email) || empty($senha)) {
        header("Location: cadastro.php?erro=Preencha todos os campos.");
        exit;
    }

    try {
        // 3. Verifica se o E-mail JÁ EXISTE no banco
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            // Se encontrou, volta com erro
            header("Location: cadastro.php?erro=Este e-mail já está cadastrado.");
            exit;
        }

        // 4. Criptografa a senha (NUNCA salve senha pura no banco)
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        // Define uma foto padrão (já que o form não tem upload agora)
        $foto_padrao = 'default.png'; 

        // 5. Insere o novo usuário no banco
        $sql = "INSERT INTO usuarios (nome, email, senha, foto_perfil) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$nome, $email, $senha_hash, $foto_padrao])) {
            // SUCESSO: Manda para o LOGIN com mensagem verde
            header("Location: login.php?sucesso=Cadastro realizado! Faça login.");
            exit;
        } else {
            // ERRO GENÉRICO DO BANCO
            header("Location: cadastro.php?erro=Erro ao salvar no banco de dados.");
            exit;
        }

    } catch (PDOException $e) {
        // Erro técnico (pode ser conexão ou SQL errado)
        // Para debug, você pode usar: echo $e->getMessage();
        header("Location: cadastro.php?erro=Erro interno do sistema. Tente novamente.");
        exit;
    }

} else {
    // Se tentar abrir o arquivo direto sem enviar o form
    header("Location: cadastro.php");
    exit;
}
?>