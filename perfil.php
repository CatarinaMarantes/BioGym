<?php
// Perfil de quem tem sessão iniciada
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
require_once __DIR__ . '/database/utilizador.php';
require_once __DIR__ . '/templates/common.php';

requerLogin();

// A palavra-passe só se altera quando a pessoa o pede (perfil.php?alterar_password=1)
$mostrarPassword = getInt('alterar_password') === 1;

$error_msg = null;
try {
    $db = getDatabaseConnection();
    $utilizador = getUtilizadorPorId($db, $_SESSION['id']);
    $temFoto = temFotografia($_SESSION['id']);
    if (temPapel('TREINADOR')) $biografia = getBiografia($db, $_SESSION['id']);
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar o teu perfil.';
}

include __DIR__ . '/templates/header_tpl.php';
if ($error_msg === null) {
    include __DIR__ . '/templates/perfil_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
include __DIR__ . '/templates/footer_tpl.php';
