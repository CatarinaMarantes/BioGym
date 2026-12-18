<?php
// Certificações do treinador
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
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

include __DIR__ . '/templates/header_tpl.php';
if ($error_msg === null) {
    include __DIR__ . '/templates/treinador_certificacoes_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
include __DIR__ . '/templates/footer_tpl.php';
