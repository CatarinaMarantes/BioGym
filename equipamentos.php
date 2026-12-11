<?php
// Estado dos equipamentos do ginásio
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/equipamento.php';
require_once __DIR__ . '/templates/common.php';

requerLogin();

$error_msg = null;
try {
    $db = getDatabaseConnection();
    $equipamentos = getEquipamentos($db);
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar os equipamentos.';
}

drawHeader('Equipamentos');
if ($error_msg === null) {
    include __DIR__ . '/templates/equipamentos_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
