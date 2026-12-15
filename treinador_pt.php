<?php
// Sessões de personal training do treinador
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/sessao_pt.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('TREINADOR');
$separador = 'treinador_pt.php';

$error_msg = null;
// busca as sessões deste treinador
try {
    $db = getDatabaseConnection();
    $sessoes = getSessoesTreinador($db, $_SESSION['id']);

    // Por tratar: confirmadas, e pendentes ainda a tempo de serem confirmadas. Resto: histórico.
    // Um pedido pendente cuja hora já passou vai para o histórico como «Sem resposta».
    $ativas = array();
    $historico = array();
    foreach ($sessoes as $s) {
        $semResposta = $s['estado'] === 'PENDENTE' && dataHoraJaComecou($s['data'], $s['horaInicio']);
        if (in_array($s['estado'], array('PENDENTE', 'CONFIRMADA')) && !$semResposta) {
            $ativas[] = $s;
        } else {
            $historico[] = $s;
        }
    }
    $historico = array_reverse($historico);
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar as tuas sessões.';
}

drawHeader();
if ($error_msg === null) {
    include __DIR__ . '/templates/treinador_pt_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
