<?php
// O administrador cria uma modalidade
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/modalidade.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

$destino = 'admin_modalidades.php';
$nome = post('nome');

// Se o nome vier vazio, guarda logo a mensagem de erro na sessão e redireciona 
if ($nome === '') terminar('O nome da modalidade é obrigatório.', '', $destino);

try {
    $db = getDatabaseConnection();
    // Abre a ligação à base de dados e cria a modalidade com a descrição enviada por POST (pode ser vazia).
    $erro = criarModalidade($db, $nome, post('descricao'));
} catch (PDOException $e) {
    $erro = 'Não foi possível criar a modalidade.';
}
// Guarda a mensagem de sucesso ou erro na sessão e redireciona para admin_modalidades.php.
terminar($erro, 'Modalidade criada.', $destino);
