<?php
// Atualiza o perfil de quem tem sessão iniciada
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/utilizador.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirecionar('perfil.php');
verificarCsrf();
requerLogin();

$nome = post('nome');
$telemovel = post('telemovel');
$biografia = post('biografia'); // só os treinadores têm este campo

$erros = array();
if ($nome === '') $erros[] = 'O nome é obrigatório.';
if (!preg_match('/^9[0-9]{8}$/', $telemovel)) $erros[] = 'O telemóvel deve ter 9 dígitos e começar por 9.';
if (strlen($biografia) > 500) $erros[] = 'A biografia não pode ter mais de 500 caracteres.';

// Fotografia (opcional): só JPEG, até 1 MB (verificarFotografia, em database/utilizador.php)
$erroFoto = verificarFotografia();
if ($erroFoto !== null) $erros[] = $erroFoto;

terminarSeErros($erros, 'perfil.php');

$erro = null;
try {
    $db = getDatabaseConnection();
    atualizarPerfil($db, $_SESSION['id'], $nome, $telemovel);
    if (temPapel('TREINADOR')) atualizarBiografia($db, $_SESSION['id'], $biografia);
} catch (PDOException $e) {
    $erro = 'Não foi possível atualizar o perfil.';
}

// A fotografia é um ficheiro na pasta images/utilizadores (não está na base de dados)
if ($erro === null) {
    if (post('removerFoto') === '1') removerFotografia($_SESSION['id']);
    guardarFotografia($_SESSION['id']); // não faz nada se não foi enviada uma fotografia nova
}

terminar($erro, 'Perfil atualizado.', 'perfil.php');
