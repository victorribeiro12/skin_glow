<?php
session_start();
session_destroy();
echo "Sessão limpa! <a href='produtos.php'>Voltar</a>";
?>