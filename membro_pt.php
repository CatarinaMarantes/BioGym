<?php
// Sessões de personal training do membro e calendário de marcação
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/utilizador.php';
require_once __DIR__ . '/database/horario.php';
require_once __DIR__ . '/database/sessao_pt.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('MEMBRO');
$separador = 'membro_pt.php';

// Treinador e semana escolhidos (no URL, ex.: membro_pt.php?treinador=2&semana=1)
$idTreinador = getInt('treinador');
$semana = getInt('semana');
if ($semana > 3) $semana = 0; // só se pode marcar com 4 semanas de antecedência

$error_msg = null;
try {
    $db = getDatabaseConnection();
    $sessoes = getSessoesMembro($db, $_SESSION['id']);

    // Próximas: pendentes ou confirmadas que ainda não começaram. O resto é histórico.
    $proximas = array();
    $historico = array();
    foreach ($sessoes as $s) {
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
    $error_msg = 'Não foi possível carregar as tuas sessões.';
}

drawHeader('Personal Training');
if ($error_msg === null) {
    include __DIR__ . '/templates/membro_pt_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
