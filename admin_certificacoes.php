<?php
// Administração: validar as certificações dos treinadores
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
require_once __DIR__ . '/database/certificacao.php';
require_once __DIR__ . '/database/modalidade.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('ADMIN');
$separador = 'admin_certificacoes.php';

// Filtro da lista de validadas: ?modalidade=ID (0 = todas)
$filtroModalidade = getInt('modalidade');

$error_msg = null;
try {
    $db = getDatabaseConnection();
    $pendentes = getCertificacoesPendentes($db);
    // As já validadas continuam visíveis: quem está certificado em cada modalidade
    $validadas = getCertificacoesValidadas($db, $filtroModalidade);
    $modalidades = getModalidades($db);
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar as certificações.';
}

include __DIR__ . '/templates/header_tpl.php';
if ($error_msg === null) {
    include __DIR__ . '/templates/admin_certificacoes_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
include __DIR__ . '/templates/footer_tpl.php';
