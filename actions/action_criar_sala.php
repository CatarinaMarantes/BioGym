<?php
// O administrador cria uma sala
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/gestao.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

$destino    = 'admin_espacos.php';
$nome       = post('nome');
$capacidade = postInt('capacidade');

$erros = array();
if ($nome === '') $erros[] = 'O nome da sala é obrigatório.';
if ($capacidade < 1) $erros[] = 'A capacidade deve ser pelo menos 1.';
terminarSeErros($erros, $destino);

try {
    $db = getDatabaseConnection();
    $erro = criarSala($db, $nome, $capacidade);
} catch (PDOException $e) {
    $erro = 'Não foi possível criar a sala.';
}

terminar($erro, 'Sala criada.', $destino);
