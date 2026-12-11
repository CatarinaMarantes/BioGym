<?php
// Planos de treino do treinador (com ?id=, mostra os exercícios de um plano)
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/gestao.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('TREINADOR');
$separador = 'treinador_planos.php';

$error_msg = null;
try {
    $db = getDatabaseConnection();
    // Se vier ?id=, mostra os exercícios desse plano
    $plano = null;
    $itens = array();
    if (getInt('id') > 0) {
        $plano = getPlano($db, getInt('id'), $_SESSION['id']);
        if ($plano) $itens = getItensPlano($db, $plano['id']);
    }

    $planos = getPlanos($db, $_SESSION['id']);
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar os planos de treino.';
}

drawHeader('Planos de treino');
if ($error_msg === null) {
    include __DIR__ . '/templates/treinador_planos_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
