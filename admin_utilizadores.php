<?php
// Administração: utilizadores, papéis e contas
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/utilizador.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('ADMIN');
$separador = 'admin_utilizadores.php';

$error_msg = null;
try {
    $db = getDatabaseConnection();
    $utilizadores = getUtilizadoresComPapeis($db);
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar os utilizadores.';
}

drawHeader('Utilizadores');
if ($error_msg === null) {
    include __DIR__ . '/templates/admin_utilizadores_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
