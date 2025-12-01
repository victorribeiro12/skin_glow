<?php
$host = 'localhost';
$dbname = 'skin_glow'; // <--- VERIFIQUE SE O NOME DO SEU BANCO É ESSE MESMO
$username = 'root';
$password = ''; // No Laragon a senha padrão costuma ser vazia

try {
    // Cria a conexão e atribui à variável $pdo
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // Configura para o PHP mostrar erros caso o SQL falhe
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // Se der erro ao conectar, para tudo e mostra o erro
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}
?>