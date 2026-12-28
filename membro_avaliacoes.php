<?php
// =====================================================================
// membro_avaliacoes.php: «AVALIAÇÕES FÍSICAS» (área de membro)
// Tem 3 partes:
//  a escolha do dia e de uma hora livre do treinador do membro, para marcar uma avaliação;
//  as próximas avaliações marcadas (pendentes ou confirmadas) e o histórico de marcações;
//  as medições registadas pelo treinador (peso, altura, IMC, gordura, ...).
// Funciona como membro_pt.php: os formulários para marcar são os mesmos (templates/marcar_tpl.php).
// =====================================================================

require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
require_once __DIR__ . '/database/utilizador.php'; // garantirTreinador (o treinador do membro)
require_once __DIR__ . '/database/horario.php'; // getHorasLivres
require_once __DIR__ . '/database/avaliacao.php'; // as avaliações e as marcações
require_once __DIR__ . '/templates/common.php';

requerPapel('MEMBRO'); // só membros
$separador = 'membro_avaliacoes.php'; // separador ativo no menu da área de membro

// Dia escolhido (no URL, ex.: membro_avaliacoes.php?data=2026-12-29). Só se pode marcar de hoje
// até daqui a 4 semanas; se não vier nenhum dia, ou for outro, $data fica '' e pede-se o dia.
$hoje = date('Y-m-d');
$limite = date('Y-m-d', strtotime('+4 weeks'));
$data = get('data');
if (!dataValida($data) || $data < $hoje || $data > $limite) $data = '';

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

    // As horas livres só aparecem se o membro tiver treinador e já tiver escolhido o dia
    if ($treinador && $data !== '') $horasLivres = getHorasLivres($db, $treinador['id'], $_SESSION['id'], $data);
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
