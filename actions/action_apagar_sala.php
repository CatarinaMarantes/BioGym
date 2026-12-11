<?php
// O administrador apaga uma sala (só se nunca teve aulas)
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/sala.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

$destino = 'admin_espacos.php';

try {
    $db = getDatabaseConnection();
    $erro = apagarSala($db, postInt('idSala'));
} catch (PDOException $e) {
    $erro = 'Não foi possível apagar a sala.';
}

terminar($erro, 'Sala apagada.', $destino);
