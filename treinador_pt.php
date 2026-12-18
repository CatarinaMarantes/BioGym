<?php
// Sessões de personal training do treinador
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
require_once __DIR__ . '/database/sessao_pt.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('TREINADOR');
$separador = 'treinador_pt.php';

$error_msg = null;
// busca as sessões deste treinador
try {
    $db = getDatabaseConnection();

    // Por tratar: confirmadas, e pendentes ainda a tempo de serem confirmadas. Resto: histórico.
    // Um pedido pendente cuja hora já passou vai para o histórico como «Sem resposta».
    // Duas consultas: as por tratar da mais próxima para a mais distante (ORDER BY ... ASC)
    // e o histórico com as mais recentes primeiro (ORDER BY ... DESC)
    $ativas = array();
    foreach (getSessoesTreinador($db, $_SESSION['id']) as $s) {
        $semResposta = $s['estado'] === 'PENDENTE' && dataHoraJaComecou($s['data'], $s['horaInicio']);
        if (in_array($s['estado'], array('PENDENTE', 'CONFIRMADA')) && !$semResposta) $ativas[] = $s;
    }
    $historico = array();
    foreach (getSessoesTreinador($db, $_SESSION['id'], true) as $s) {
        $semResposta = $s['estado'] === 'PENDENTE' && dataHoraJaComecou($s['data'], $s['horaInicio']);
        if (!in_array($s['estado'], array('PENDENTE', 'CONFIRMADA')) || $semResposta) $historico[] = $s;
    }
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar as tuas sessões.';
}

include __DIR__ . '/templates/header_tpl.php';
if ($error_msg === null) {
    include __DIR__ . '/templates/treinador_pt_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
include __DIR__ . '/templates/footer_tpl.php';
