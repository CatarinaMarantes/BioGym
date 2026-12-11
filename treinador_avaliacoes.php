<?php
// Avaliações físicas registadas pelo treinador
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/plano.php';
require_once __DIR__ . '/database/avaliacao.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('TREINADOR');
$separador = 'treinador_avaliacoes.php';

$error_msg = null;
try {
    $db = getDatabaseConnection();
    $membros = getMembros($db, $_SESSION['id']);
    // Só planos com exercícios podem ser atribuídos numa avaliação
    $planos = array();
    foreach (getPlanos($db, $_SESSION['id']) as $p) {
        if ($p['totalExercicios'] > 0) $planos[] = $p;
    }
    $avaliacoes = getAvaliacoesRegistadasPor($db, $_SESSION['id']);
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar as avaliações físicas.';
}

drawHeader('Avaliações físicas');
if ($error_msg === null) {
    include __DIR__ . '/templates/treinador_avaliacoes_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
