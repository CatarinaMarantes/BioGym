<?php
// Avaliações físicas: marcações dos membros e avaliações registadas pelo treinador
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
require_once __DIR__ . '/database/plano.php';
require_once __DIR__ . '/database/avaliacao.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('TREINADOR');
$separador = 'treinador_avaliacoes.php';

$error_msg = null;
try {
    $db = getDatabaseConnection();
    // Só planos com exercícios podem ser atribuídos numa avaliação
    $planos = array();
    foreach (getPlanos($db, $_SESSION['id']) as $p) {
        if ($p['totalExercicios'] > 0) $planos[] = $p;
    }
    $avaliacoes = getAvaliacoesRegistadasPor($db, $_SESSION['id']);

    // Marcações por tratar: confirmadas, e pendentes ainda a tempo de serem confirmadas.
    // As marcações concluídas, canceladas ou sem resposta já não aparecem aqui.
    $marcacoes = array();
    foreach (getMarcacoesTreinador($db, $_SESSION['id']) as $s) {
        $semResposta = $s['estado'] === 'PENDENTE' && dataHoraJaComecou($s['data'], $s['horaInicio']);
        if (in_array($s['estado'], array('PENDENTE', 'CONFIRMADA')) && !$semResposta) $marcacoes[] = $s;
    }

    // ?avaliacao=ID: marcação confirmada (que já começou) cujas medições o treinador vai registar
    $marcacaoEscolhida = null;
    foreach ($marcacoes as $s) {
        if ($s['id'] == getInt('avaliacao') && $s['estado'] === 'CONFIRMADA' && dataHoraJaComecou($s['data'], $s['horaInicio'])) {
            $marcacaoEscolhida = $s;
        }
    }
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar as avaliações físicas.';
}

include __DIR__ . '/templates/header_tpl.php';
if ($error_msg === null) {
    include __DIR__ . '/templates/treinador_avaliacoes_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
include __DIR__ . '/templates/footer_tpl.php';
