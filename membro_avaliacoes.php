<?php
// Avaliações físicas do membro: marcação num calendário semanal e medições registadas
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/utilizador.php';
require_once __DIR__ . '/database/horario.php';
require_once __DIR__ . '/database/avaliacao.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('MEMBRO');
$separador = 'membro_avaliacoes.php';

// Semana escolhida (no URL, ex.: membro_avaliacoes.php?semana=1). O treinador é sempre o do membro.
$semana = getInt('semana');
if ($semana > 3) $semana = 0; // só se pode marcar com 4 semanas de antecedência

$error_msg = null;
try {
    $db = getDatabaseConnection();
    $avaliacoes = getAvaliacoesMembro($db, $_SESSION['id']);

    // Marcações: as próximas (pendentes ou confirmadas que ainda não começaram) e o histórico
    $proximas = array();
    $historico = array();
    foreach (getMarcacoesMembro($db, $_SESSION['id']) as $s) {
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
    $error_msg = 'Não foi possível carregar as tuas avaliações físicas.';
}

drawHeader();
if ($error_msg === null) {
    include __DIR__ . '/templates/membro_avaliacoes_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
