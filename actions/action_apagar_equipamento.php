<?php
// O administrador apaga um equipamento
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/equipamento.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

$destino = 'admin_espacos.php';

try {
    $db = getDatabaseConnection();
    $erro = apagarEquipamento($db, postInt('idEquipamento'));
} catch (PDOException $e) {
    $erro = 'Não foi possível apagar o equipamento.';
}

terminar($erro, 'Equipamento apagado.', $destino);
