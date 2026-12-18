<?php
// Administração: os dados de um utilizador (?id=), com os papéis e a conta
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
require_once __DIR__ . '/database/utilizador.php';
require_once __DIR__ . '/database/certificacao.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('ADMIN');
$separador = 'admin_utilizadores.php'; // fica marcado o separador «Utilizadores»

$error_msg = null;
try {
    $db = getDatabaseConnection();
    $u = getUtilizadorComPapeis($db, getInt('id'));
    if (!$u) $error_msg = 'O utilizador não existe.';
    // Se for treinador, mostra também as certificações validadas dele
    // (as por validar só aparecem depois de o administrador as validar)
    $certificacoes = ($u && $u['treinador']) ? getCertificacoesValidadasTreinador($db, $u['id']) : array();
    // Se for membro, mostra também o seu treinador (PT); false se não tiver
    $pt = ($u && $u['membro']) ? getTreinadorDoMembro($db, $u['id']) : false;
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar o utilizador.';
}

include __DIR__ . '/templates/header_tpl.php';
if ($error_msg === null) {
    include __DIR__ . '/templates/admin_utilizador_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
include __DIR__ . '/templates/footer_tpl.php';
