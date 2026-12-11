<?php
// O administrador muda o nome ou a descrição de uma modalidade
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/modalidade.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

$id = postInt('idModalidade');
$nome = post('nome');
$formulario = 'admin_modalidades.php?editar=' . $id; // volta ao formulário se houver um erro
if ($nome === '') terminar('O nome da modalidade é obrigatório.', '', $formulario);

try {
    $db = getDatabaseConnection();
    $erro = editarModalidade($db, $id, $nome, post('descricao'));
} catch (PDOException $e) {
    $erro = 'Não foi possível guardar a modalidade.';
}

terminar($erro, 'Modalidade atualizada.', $erro === null ? 'admin_modalidades.php' : $formulario);
