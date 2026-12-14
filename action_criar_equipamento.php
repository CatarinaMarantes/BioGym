<?php
// O administrador acrescenta um equipamento (numa sala ou em armazém)
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/equipamento.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

$destino = 'admin_espacos.php';
$nome    = post('nome');
$estado  = post('estado');
$idSala  = postInt('idSala'); // 0 = armazém (sem sala)
~
// Valida os campos obrigatórios/permitidos antes de tocar na base de dados.
$erros = array();
if ($nome === '') $erros[] = 'O nome do equipamento é obrigatório.';
if (!in_array($estado, array('DISPONIVEL', 'EM_MANUTENCAO'))) $erros[] = 'Estado inválido.';
// Se houver erros de validação, guarda-os na sessão e redireciona logo para $destino.
terminarSeErros($erros, $destino);

try {
    $db = getDatabaseConnection();
    // se idSala for 0, passa null para representar que está no armazém.
    $erro = criarEquipamento($db, $nome, $estado, $idSala === 0 ? null : $idSala);
} catch (PDOException $e) {
    $erro = 'Não foi possível acrescentar o equipamento.';
}
// Guarda mensagem de feedback na sessão e redireciona para admin_espacos.php.
terminar($erro, 'Equipamento adicionado.', $destino);
