<?php
// =====================================================================
// membro_avaliacoes.php: «AVALIAÇÕES FÍSICAS» (área de membro)
// Tem 3 partes:
//   - um calendário semanal com as horas livres do treinador do membro, para marcar uma avaliação;
//   - as próximas avaliações marcadas (pendentes ou confirmadas) e o histórico de marcações;
//   - as medições registadas pelo treinador (peso, altura, IMC, gordura, ...).
// Funciona como membro_pt.php: o calendário é o mesmo (templates/calendario_pt_tpl.php).
// =====================================================================

// Avaliações físicas do membro: marcação num calendário semanal e medições registadas
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
require_once __DIR__ . '/database/utilizador.php'; // garantirTreinador (o treinador do membro)
require_once __DIR__ . '/database/horario.php'; // getCalendarioSemana (que horas estão livres ou ocupadas)
require_once __DIR__ . '/database/avaliacao.php'; // as avaliações e as marcações
require_once __DIR__ . '/templates/common.php';

requerPapel('MEMBRO'); // só membros
$separador = 'membro_avaliacoes.php'; // separador ativo no menu da área de membro

// Semana escolhida (no URL, ex.: membro_avaliacoes.php?semana=1). O treinador é sempre o do membro.
// 0 = esta semana, 1 = a próxima, ... 3 = daqui a 3 semanas
$semana = getInt('semana');
if ($semana > 3) $semana = 0; // só se pode marcar com 4 semanas de antecedência

$error_msg = null;
try {
    $db = getDatabaseConnection();
    $avaliacoes = getAvaliacoesMembro($db, $_SESSION['id']); // as medições

    // Marcações: as próximas (pendentes ou confirmadas que ainda não começaram) e o histórico
    // (duas consultas: as próximas por ordem de data e o histórico com as mais recentes primeiro)
    $proximas = array();
    foreach (getMarcacoesMembro($db, $_SESSION['id']) as $s) {
        if (in_array($s['estado'], array('PENDENTE', 'CONFIRMADA')) && dataHoraNoFuturo($s['data'], $s['horaInicio'])) $proximas[] = $s;
    }
    // Histórico: canceladas, recusadas, realizadas, ou que já passaram
    $historico = array();
    foreach (getMarcacoesMembro($db, $_SESSION['id'], true) as $s) {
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
    $error_msg = 'Não foi possível carregar as tuas avaliações físicas.';
}

include __DIR__ . '/templates/header_tpl.php';
if ($error_msg === null) {
    include __DIR__ . '/templates/membro_avaliacoes_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
include __DIR__ . '/templates/footer_tpl.php';
