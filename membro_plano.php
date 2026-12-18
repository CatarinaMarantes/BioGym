<?php
// Plano de treino atual do membro
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
require_once __DIR__ . '/database/plano.php';
require_once __DIR__ . '/database/avaliacao.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('MEMBRO');
$separador = 'membro_plano.php';

$error_msg = null;
try {
    $db = getDatabaseConnection();
    // O plano atual é o da avaliação física mais recente (a primeira da lista)
    $plano = null;
    $exercicios = array();
    $avaliacoes = getAvaliacoesMembro($db, $_SESSION['id']);
    if (!empty($avaliacoes)) {
        $plano = getPlano($db, $avaliacoes[0]['idPlanoTreino']);
        $exercicios = getItensPlano($db, $plano['id']);
    }
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar o teu plano de treino.';
}

include __DIR__ . '/templates/header_tpl.php';
if ($error_msg === null) {
    include __DIR__ . '/templates/membro_plano_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
include __DIR__ . '/templates/footer_tpl.php';
