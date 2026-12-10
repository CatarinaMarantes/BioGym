<?php
// Painel inicial, com uma secção por papel
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/utilizador.php';
require_once __DIR__ . '/database/gestao.php';
require_once __DIR__ . '/templates/common.php';

requerLogin();

$error_msg = null;
try {
    $db = getDatabaseConnection();
    // Resumo da atividade (só para membros)
    $resumo = null;
    $plano = null;
    if (temPapel('MEMBRO')) {
        $resumo = getResumoMembro($db, $_SESSION['id']);

        // O plano atual é o da avaliação física mais recente (a primeira da lista)
        $avaliacoes = getAvaliacoesMembro($db, $_SESSION['id']);
        if (!empty($avaliacoes)) $plano = getPlano($db, $avaliacoes[0]['idPlanoTreino']);
    }
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar o painel.';
}

drawHeader('Início');
if ($error_msg === null) {
    include __DIR__ . '/templates/dashboard_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
