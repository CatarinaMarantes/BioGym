<?php
// Administração: validar as certificações dos treinadores
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/certificacao.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('ADMIN');
$separador = 'admin_certificacoes.php';

$error_msg = null;
try {
    $db = getDatabaseConnection();
    $pendentes = getCertificacoesPendentes($db);
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar as certificações.';
}

drawHeader('Validar certificações');
if ($error_msg === null) {
    include __DIR__ . '/templates/admin_certificacoes_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
