<?php
// O administrador muda o nome ou a capacidade de uma sala
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/gestao.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

$idSala     = postInt('idSala');
$nome       = post('nome');
$capacidade = postInt('capacidade');
$formulario = 'admin_espacos.php?editar_sala=' . $idSala; // volta ao formulário se houver um erro

$erros = array();
if ($nome === '') $erros[] = 'O nome da sala é obrigatório.';
if ($capacidade < 1) $erros[] = 'A capacidade deve ser pelo menos 1.';
terminarSeErros($erros, $formulario);

try {
    $db = getDatabaseConnection();
    $erro = editarSala($db, $idSala, $nome, $capacidade);
} catch (PDOException $e) {
    $erro = 'Não foi possível guardar a sala.';
}

terminar($erro, 'Sala atualizada.', $erro === null ? 'admin_espacos.php' : $formulario);
