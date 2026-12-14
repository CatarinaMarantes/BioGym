<?php
// Administração: os dados de uma aula (?id=), com os inscritos e as ações
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/aula.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('ADMIN');
$separador = 'admin_aulas.php'; // fica marcado o separador «Aulas»

$error_msg = null;
try {
    $db = getDatabaseConnection();
    $a = getAulaPorId($db, getInt('id'));
    if (!$a) {
        $error_msg = 'A aula não existe.';
    } else {
        $inscritos = getInscritosAula($db, $a['id']);
    }
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar a aula.';
}

drawHeader('Aula');
if ($error_msg === null) {
    include __DIR__ . '/templates/admin_aula_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();