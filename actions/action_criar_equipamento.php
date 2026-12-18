<?php
// O administrador acrescenta um equipamento numa sala
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/equipamento.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

$destino = 'admin_espacos.php';
$nome    = post('nome');
$estado  = post('estado');
$idSala  = postInt('idSala');
// Valida os campos obrigatórios/permitidos antes de tocar na base de dados.
$erros = array();
if ($nome === '') $erros[] = 'O nome do equipamento é obrigatório.';
if (!in_array($estado, array('DISPONIVEL', 'EM_MANUTENCAO'))) $erros[] = 'Estado inválido.';
if ($idSala < 1) $erros[] = 'Escolhe a sala do equipamento.';
// Se houver erros de validação, guarda-os na sessão e redireciona logo para $destino.
terminarSeErros($erros, 'admin_espacos.php?novo_equipamento=1');

try {
    $db = getDatabaseConnection();
    $erro = criarEquipamento($db, $nome, $estado, $idSala);
} catch (PDOException $e) {
    $erro = 'Não foi possível acrescentar o equipamento.';
}
// Guarda mensagem de feedback na sessão e redireciona para admin_espacos.php.
terminar($erro, 'Equipamento adicionado.', $erro === null ? $destino : 'admin_espacos.php?novo_equipamento=1');
