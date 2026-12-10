<?php
// constante nativa do PHP que indica que o script está a ser executado no terminal
if (PHP_SAPI !== 'cli') {
    http_response_code(403); // Forbidden
    exit('Acesso proibido.'); // impede que um visitante apague e reinicie a base de dados do site
}

$path = __DIR__ . '/biogym.db'; // garante que o script funciona independentemente da pasta de onde o comando é chamado
if (file_exists($path)) unlink($path); // Se o ficheiro biogym.db já existir, unlink($path) apaga-o do disco para garantir uma criação limpa sem dados residuais

require_once __DIR__ . '/connection.php';
$db = getDatabaseConnection(); // como o ficheiro foi apagado, cria a base de dados de novo (ver connection.php)

echo 'Base de dados criada. Utilizadores: ' . $db->query('SELECT COUNT(*) FROM Utilizador')->fetchColumn(); // extrai diretamente o valor da primeira coluna da primeira linha (o número total de utilizadores) e imprime a mensagem de confirmação no terminal.