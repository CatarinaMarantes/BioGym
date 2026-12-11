<?php
// Administração: modalidades
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/modalidade.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('ADMIN');
$separador = 'admin_modalidades.php';

$error_msg = null;
try {
    $db = getDatabaseConnection();
    $modalidades = getModalidadesComTotais($db);
    // ?editar=ID mostra o formulário já preenchido com essa modalidade
    $editar = null;
    if (getInt('editar') > 0) {
        $editar = getModalidade($db, getInt('editar'));
    }
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar as modalidades.';
}

drawHeader('Modalidades');
if ($error_msg === null) {
    include __DIR__ . '/templates/admin_modalidades_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
