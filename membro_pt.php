<?php
// =====================================================================
// membro_pt.php: «PERSONAL TRAINING» (área de membro)
// O membro marca sessões de 1 hora com o seu treinador num calendário semanal
// (só aparecem como livres as horas em que nem o treinador nem o membro estão ocupados).
// Também mostra as próximas sessões (pode cancelá-las) e o histórico.
// Uma sessão marcada fica PENDENTE até o treinador a confirmar (em treinador_pt.php).
// =====================================================================

// Sessões de personal training do membro e calendário de marcação
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
require_once __DIR__ . '/database/utilizador.php'; // garantirTreinador (o treinador do membro)
require_once __DIR__ . '/database/horario.php'; // getCalendarioSemana (horas livres e ocupadas)
require_once __DIR__ . '/database/sessao_pt.php'; // as sessões de PT
require_once __DIR__ . '/templates/common.php';

requerPapel('MEMBRO'); // só membros
$separador = 'membro_pt.php'; // separador ativo no menu da área de membro

// Semana escolhida (no URL, ex.: membro_pt.php?semana=1). O treinador é sempre o do membro.
// 0 = esta semana, 1 = a próxima, ... 3 = daqui a 3 semanas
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
        // $dias: os 7 dias da semana escolhida; $calendario: para cada dia e hora, se está livre ou ocupado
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
