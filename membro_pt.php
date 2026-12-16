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

// Semana escolhida (no URL, ex.: membro_pt.php?semana=1). O treinador é sempre o do membro.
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

    // O treinador (PT) do membro, sorteado quando se registou. Se ainda não tiver
    // (não havia treinadores nessa altura), garantirTreinador() sorteia um agora.
    // $treinador fica false se o ginásio não tiver nenhum treinador ativo.
    $treinador = garantirTreinador($db, $_SESSION['id']);
    $idTreinador = $treinador ? $treinador['id'] : 0;

    // O calendário só aparece se o membro tiver treinador
    $mostrarCalendario = $treinador !== false;

    if ($mostrarCalendario) {
        list($dias, $calendario) = getCalendarioSemana($db, $idTreinador, $_SESSION['id'], $semana);
    }
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar as tuas sessões.';
}

drawHeader();
if ($error_msg === null) {
    include __DIR__ . '/templates/membro_pt_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
