<?php
// ARQUIVO: busca.php
header('Content-Type: application/json; charset=utf-8');

// Tenta incluir a conexão corretamente
if (file_exists('conexao.php')) {
    require_once 'conexao.php';
} elseif (file_exists('../conexao.php')) {
    require_once '../conexao.php';
} else {
    echo json_encode([]); // Retorna vazio se não conectar
    exit;
}

// Pega o termo digitado na URL (ex: busca.php?q=serum)
$termo = isset($_GET['q']) ? $_GET['q'] : '';

$lista_produtos = [];

try {
    // Se tiver conexão PDO ativa
    if (isset($pdo)) {
        
        // SQL Adaptado para a tabela que criamos (sem 'ativo' e sem 'estoque' por enquanto, para não dar erro)
        // Se você já adicionou coluna 'estoque' no banco, pode colocar de volta.
        $sql = "SELECT * FROM produtos WHERE nome LIKE ? OR descricao LIKE ?";
        
        $stmt = $pdo->prepare($sql);
        
        // O PDO usa execute com array para substituir os '?'
        $termo_busca = "%" . $termo . "%";
        $stmt->execute([$termo_busca, $termo_busca]);
        
        // Pega todos os resultados
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($resultados as $row) {
            
            // Tratamento da imagem (mesma lógica do produtos.php)
            // Se o campo imagem estiver vazio, usa placeholder
            $nome_imagem = !empty($row['imagem']) ? $row['imagem'] : 'sem-imagem.jpg';
            
            // Verifica se é URL completa ou apenas nome do arquivo
            if (strpos($nome_imagem, 'http') === 0) {
                $caminho_final = $nome_imagem;
            } else {
                // ATENÇÃO: Aqui definimos a pasta 'img/' que criamos
                $caminho_final = 'img/' . $nome_imagem;
            }

            $lista_produtos[] = [
                'id' => $row['id'],
                'nome' => $row['nome'],
                'descricao' => $row['descricao'],
                'preco' => (float)$row['preco'], // Garante que é número
                'imagem' => $caminho_final
            ];
        }
    }
} catch (PDOException $e) {
    // Em produção, não mostre o erro exato, retorne vazio ou erro genérico
    // echo json_encode(['erro' => $e->getMessage()]);
}

// Retorna o JSON limpo para o JavaScript
echo json_encode($lista_produtos);
?>