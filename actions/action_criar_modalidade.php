<?php
// O administrador cria uma modalidade
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/modalidade.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

$destino = 'admin_modalidades.php';
$nome = post('nome');
if ($nome === '') terminar('O nome da modalidade é obrigatório.', '', $destino);

try {
    $db = getDatabaseConnection();
    $erro = criarModalidade($db, $nome, post('descricao'));
} catch (PDOException $e) {
    $erro = 'Não foi possível criar a modalidade.';
}

terminar($erro, 'Modalidade criada.', $destino);
