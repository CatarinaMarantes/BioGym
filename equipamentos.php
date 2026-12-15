<?php

// Página para consultar o estado atual dos equipamentos do ginásio 
// (utilizadores autenticados).
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/equipamento.php';
require_once __DIR__ . '/templates/common.php';

// Exige apenas que o utilizador esteja autenticado
requerLogin();

$error_msg = null;
try {
    $db = getDatabaseConnection();
    // Vai buscar a lista completa de equipamentos 
    // (com respetivos estados, salas, etc. conforme definido na query).
    $equipamentos = getEquipamentos($db);
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar os equipamentos.';
}

drawHeader('Equipamentos');

// Se não houve erro, renderiza o template dos equipamentos passando $equipamentos;
// caso contrário, mostra o template de erro com $error_msg.
if ($error_msg === null) {
    include __DIR__ . '/templates/equipamentos_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
