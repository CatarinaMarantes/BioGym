<?php
// Avaliações físicas do membro: marcação num calendário semanal e medições registadas
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/utilizador.php';
require_once __DIR__ . '/database/horario.php';
require_once __DIR__ . '/database/sessao_pt.php';
require_once __DIR__ . '/database/avaliacao.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('MEMBRO');
$separador = 'membro_avaliacoes.php';

// Treinador e semana escolhidos (no URL, ex.: membro_avaliacoes.php?treinador=2&semana=1)
$idTreinador = getInt('treinador');
$semana = getInt('semana');
if ($semana > 3) $semana = 0; // só se pode marcar com 4 semanas de antecedência

$error_msg = null;
try {
    $db = getDatabaseConnection();
    $avaliacoes = getAvaliacoesMembro($db, $_SESSION['id']);

    // Marcações: as próximas (pendentes ou confirmadas que ainda não começaram) e o histórico
    $proximas = array();
    $historico = array();
    foreach (getSessoesMembro($db, $_SESSION['id'], 'AVALIACAO') as $s) {
        if (in_array($s['estado'], array('PENDENTE', 'CONFIRMADA')) && dataHoraNoFuturo($s['data'], $s['horaInicio'])) {
            $proximas[] = $s;
        } else {
            $historico[] = $s;
        }
    }
    $historico = array_reverse($historico); // as mais recentes primeiro

    // Treinadores à escolha (sem o próprio, que pode ser treinador e membro)
    $treinadores = getTreinadores($db, $_SESSION['id']);

    // O calendário só aparece se o treinador do URL for um dos da lista
    $mostrarCalendario = false;
    foreach ($treinadores as $t) {
        if ($t['id'] == $idTreinador) $mostrarCalendario = true;
    }
    if ($mostrarCalendario) {
        list($dias, $calendario) = getCalendarioSemana($db, $idTreinador, $_SESSION['id'], $semana);
    }
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar as tuas avaliações físicas.';
}

drawHeader('Avaliações físicas');
if ($error_msg === null) {
    include __DIR__ . '/templates/membro_avaliacoes_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
