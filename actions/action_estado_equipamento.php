<?php
// O administrador muda o estado de um equipamento (disponível ou em manutenção)
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/gestao.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

$destino = 'admin_espacos.php';
$estado  = post('estado');
if (!in_array($estado, array('DISPONIVEL', 'EM_MANUTENCAO'))) terminar('Estado inválido.', '', $destino);

try {
    $db = getDatabaseConnection();
    $erro = atualizarEstadoEquipamento($db, postInt('idEquipamento'), $estado);
} catch (PDOException $e) {
    $erro = 'Não foi possível atualizar o equipamento.';
}

terminar($erro, 'Estado do equipamento atualizado.', $destino);
