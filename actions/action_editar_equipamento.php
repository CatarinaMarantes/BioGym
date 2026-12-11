<?php
// O administrador muda o nome, o estado e a sala de um equipamento
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/equipamento.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

$idEquipamento = postInt('idEquipamento');
$nome          = post('nome');
$estado        = post('estado');
$idSala        = postInt('idSala'); // 0 = armazém (sem sala)
$formulario    = 'admin_espacos.php?editar_equipamento=' . $idEquipamento; // volta ao formulário se houver um erro

$erros = array();
if ($nome === '') $erros[] = 'O nome do equipamento é obrigatório.';
if (!in_array($estado, array('DISPONIVEL', 'EM_MANUTENCAO'))) $erros[] = 'Estado inválido.';
terminarSeErros($erros, $formulario);

try {
    $db = getDatabaseConnection();
    $erro = editarEquipamento($db, $idEquipamento, $nome, $estado, $idSala === 0 ? null : $idSala);
} catch (PDOException $e) {
    $erro = 'Não foi possível guardar o equipamento.';
}

terminar($erro, 'Equipamento atualizado.', $erro === null ? 'admin_espacos.php' : $formulario);
