<?php
// O administrador apaga um equipamento
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/equipamento.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

$destino = 'admin_espacos.php';
// Página de destino após processar a ação.
try {
    $db = getDatabaseConnection();
    // Lê idEquipamento por POST, tenta apagar o equipamento e guarda o erro (se houver).
    $erro = apagarEquipamento($db, postInt('idEquipamento'));
} catch (PDOException $e) {
    $erro = 'Não foi possível apagar o equipamento.';
}

terminar($erro, 'Equipamento apagado.', $destino);
