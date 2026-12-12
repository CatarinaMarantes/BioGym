<?php
// Administração: os dados de um utilizador (?id=), com os papéis e a conta
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/utilizador.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('ADMIN');
$separador = 'admin_utilizadores.php'; // fica marcado o separador «Utilizadores»

$error_msg = null;
try {
    $db = getDatabaseConnection();
    $u = getUtilizadorComPapeis($db, getInt('id'));
    if (!$u) $error_msg = 'O utilizador não existe.';
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar o utilizador.';
}

drawHeader('Utilizador');
if ($error_msg === null) {
    include __DIR__ . '/templates/admin_utilizador_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
