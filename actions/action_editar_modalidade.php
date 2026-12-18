<?php
// O administrador muda o nome ou a descrição de uma modalidade
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/modalidade.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

$id = postInt('idModalidade');
$nome = post('nome');
$formulario = 'admin_modalidades.php?editar=' . $id; // volta ao formulário se houver um erro

if ($nome === '') terminar('O nome da modalidade é obrigatório.', '', $formulario);

try {
    // Abre a ligação à base de dados e atualiza os dados da modalidade (nome e descrição).
    $db = getDatabaseConnection();
    $erro = editarModalidade($db, $id, $nome, post('descricao'));
} catch (PDOException $e) {
    $erro = 'Não foi possível guardar a modalidade.';
}

// Se correr bem ($erro === null), regressa à listagem de modalidades; se falhar, volta ao formulário de edição.
terminar($erro, 'Modalidade atualizada.', $erro === null ? 'admin_modalidades.php' : $formulario);
