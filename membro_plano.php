<?php
// =====================================================================
// membro_plano.php: «O MEU PLANO» (área de membro)
// Mostra o plano de treino atual do membro e a lista de exercícios.
// O membro não escolhe o plano: o treinador atribui um plano em cada avaliação física,
// por isso o plano atual é o da avaliação mais recente. O membro só consulta (não altera nada).
// =====================================================================

// Plano de treino atual do membro
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
require_once __DIR__ . '/database/plano.php'; // getPlano, getItensPlano
require_once __DIR__ . '/database/avaliacao.php'; // getAvaliacoesMembro
require_once __DIR__ . '/templates/common.php';

requerPapel('MEMBRO'); // só membros
$separador = 'membro_plano.php'; // separador ativo no menu da área de membro

$error_msg = null;
try {
    $db = getDatabaseConnection();
    // O plano atual é o da avaliação física mais recente (a primeira da lista)
    // Se o membro ainda não fez nenhuma avaliação, $plano fica null e o template diz que ainda não há plano
    $plano = null;
    $exercicios = array();
    $avaliacoes = getAvaliacoesMembro($db, $_SESSION['id']); // ordenadas da mais recente para a mais antiga
    if (!empty($avaliacoes)) {
        $plano = getPlano($db, $avaliacoes[0]['idPlanoTreino']); // [0] = a primeira = a mais recente
        $exercicios = getItensPlano($db, $plano['id']); // os exercícios do plano (séries, repetições, ...)
    }
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar o teu plano de treino.';
}

include __DIR__ . '/templates/header_tpl.php';
if ($error_msg === null) {
    include __DIR__ . '/templates/membro_plano_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
include __DIR__ . '/templates/footer_tpl.php';
