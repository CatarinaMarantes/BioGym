<?php
// Sessões de personal training do membro e calendário de marcação
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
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
    // Próximas: pendentes ou confirmadas que ainda não começaram, da mais próxima para a mais distante
    $proximas = array();
    foreach (getSessoesMembro($db, $_SESSION['id']) as $s) {
        if (in_array($s['estado'], array('PENDENTE', 'CONFIRMADA')) && dataHoraNoFuturo($s['data'], $s['horaInicio'])) $proximas[] = $s;
    }
    // Histórico: o resto, com as mais recentes primeiro (segunda consulta, com ORDER BY ... DESC)
    $historico = array();
    foreach (getSessoesMembro($db, $_SESSION['id'], true) as $s) {
        if (!in_array($s['estado'], array('PENDENTE', 'CONFIRMADA')) || !dataHoraNoFuturo($s['data'], $s['horaInicio'])) $historico[] = $s;
    }

    // O treinador (PT) do membro, sorteado quando se registou. Se ainda não tiver
    // (não havia treinadores nessa altura), garantirTreinador() sorteia um agora.
    // $treinador fica false se o ginásio não tiver nenhum treinador ativo.
    $treinador = garantirTreinador($db, $_SESSION['id']);
    $idTreinador = $treinador ? $treinador['id'] : 0;

    // O calendário só aparece se o membro tiver treinador
    $mostrarCalendario = $treinador !== false;

    if ($mostrarCalendario) {
        // getCalendarioSemana devolve array(dias, calendario)
        $semanaEscolhida = getCalendarioSemana($db, $idTreinador, $_SESSION['id'], $semana);
        $dias = $semanaEscolhida[0];
        $calendario = $semanaEscolhida[1];
    }
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar as tuas sessões.';
}

include __DIR__ . '/templates/header_tpl.php';
if ($error_msg === null) {
    include __DIR__ . '/templates/membro_pt_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
include __DIR__ . '/templates/footer_tpl.php';
