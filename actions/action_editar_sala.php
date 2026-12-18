<?php
// O administrador muda o nome ou a capacidade de uma sala
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/sala.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

$idSala     = postInt('idSala');
$nome       = post('nome');
$capacidade = postInt('capacidade');
$formulario = 'admin_espacos.php?editar_sala=' . $idSala; // volta ao formulário se houver um erro

// Valida os inputs antes de aceder à base de dados.

$erros = array();
if ($nome === '') $erros[] = 'O nome da sala é obrigatório.';
if ($capacidade < 1) $erros[] = 'A capacidade deve ser pelo menos 1.';
// Se houver erros de validação, guarda-os na sessão e volta diretamente ao formulário de edição.
terminarSeErros($erros, $formulario);

try {
    // Abre a ligação à base de dados e atualiza os dados da sala (pode também validar regras na função,
    // como não reduzir a capacidade abaixo da lotação de aulas já agendadas).
    $db = getDatabaseConnection();
    $erro = editarSala($db, $idSala, $nome, $capacidade);
} catch (PDOException $e) {
    $erro = 'Não foi possível guardar a sala.';
}

// Se correr bem ($erro === null), regressa à listagem de espaços; se falhar, volta ao formulário da sala.
terminar($erro, 'Sala atualizada.', $erro === null ? 'admin_espacos.php' : $formulario);
