<?php
// O administrador muda um equipamento de sala (ou para o armazém)
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/gestao.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

$idSala = postInt('idSala'); // 0 = armazém (sem sala)

try {
    $db = getDatabaseConnection();
    $erro = mudarSalaEquipamento($db, postInt('idEquipamento'), $idSala === 0 ? null : $idSala);
} catch (PDOException $e) {
    $erro = 'Não foi possível mover o equipamento.';
}

terminar($erro, 'Equipamento movido.', 'admin_espacos.php');
