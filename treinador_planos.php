<?php
// Planos de treino do treinador (com ?id=, mostra os exercícios de um plano)
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
require_once __DIR__ . '/database/plano.php';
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
        $plano = getPlanoDoTreinador($db, getInt('id'), $_SESSION['id']);
        if ($plano) $itens = getItensPlano($db, $plano['id']);
    }

    // ?editar_plano=1 mostra o formulário com os dados do plano;
    // ?editar_item=ID mostra o formulário já preenchido com esse exercício
    $editarPlano = $plano && getInt('editar_plano') === 1;
    $editarItem = null;
    if ($plano && getInt('editar_item') > 0) {
        $editarItem = getItemPlano($db, getInt('editar_item'), $plano['id']);
    }

    $planos = getPlanos($db, $_SESSION['id']);
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar os planos de treino.';
}

include __DIR__ . '/templates/header_tpl.php';
if ($error_msg === null) {
    include __DIR__ . '/templates/treinador_planos_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
include __DIR__ . '/templates/footer_tpl.php';
