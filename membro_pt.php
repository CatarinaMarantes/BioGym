<?php
// =====================================================================
// membro_pt.php: «PERSONAL TRAINING» (área de membro)
// O membro marca sessões de 1 hora com o seu treinador: escolhe o dia e depois uma das horas livres
// (só aparecem as horas em que nem o treinador nem o membro estão ocupados).
// Também mostra as próximas sessões (pode cancelá-las) e o histórico.
// Uma sessão marcada fica PENDENTE até o treinador a confirmar (em treinador_pt.php).
// =====================================================================

require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
require_once __DIR__ . '/database/utilizador.php'; // garantirTreinador (o treinador do membro)
require_once __DIR__ . '/database/horario.php'; // getHorasLivres
require_once __DIR__ . '/database/sessao_pt.php'; // as sessões de PT
require_once __DIR__ . '/templates/common.php';

requerPapel('MEMBRO'); // só membros
$separador = 'membro_pt.php'; // separador ativo no menu da área de membro

// Dia escolhido (no URL, ex.: membro_pt.php?data=2026-12-29). Só se pode marcar de hoje
// até daqui a 4 semanas; se não vier nenhum dia, ou for outro, $data fica '' e pede-se o dia.
$hoje = date('Y-m-d');
$limite = date('Y-m-d', strtotime('+4 weeks'));
$data = get('data');
if (!dataValida($data) || $data < $hoje || $data > $limite) $data = '';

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

    // As horas livres só aparecem se o membro tiver treinador e já tiver escolhido o dia
    if ($treinador && $data !== '') $horasLivres = getHorasLivres($db, $treinador['id'], $_SESSION['id'], $data);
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
