<?php
// Planos de treino do treinador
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
    $planos = getPlanos($db, $_SESSION['id']);

    // com ?id= mostra-se só esse plano e os seus exercícios
    $plano = getPlanoDoTreinador($db, getInt('id'), $_SESSION['id']);
    $itens = array();
    if ($plano) $itens = getItensPlano($db, $plano['id']);

    // ?editar=ID: exercício que o treinador quer mudar
    $editarItem = null;
    foreach ($itens as $item) {
        if ($item['id'] == getInt('editar')) $editarItem = $item;
    }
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
