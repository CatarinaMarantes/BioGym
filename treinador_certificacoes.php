<?php
// Certificações do treinador
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/modalidade.php';
require_once __DIR__ . '/database/certificacao.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('TREINADOR');
$separador = 'treinador_certificacoes.php';

$error_msg = null;
try {
    $db = getDatabaseConnection();
    $certificacoes = getCertificacoesTreinador($db, $_SESSION['id']);
    $modalidades = getModalidades($db);
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar as certificações.';
}

drawHeader('Certificações');
if ($error_msg === null) {
    include __DIR__ . '/templates/treinador_certificacoes_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
