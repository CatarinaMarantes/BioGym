<?php
// O administrador apaga uma sala (só se nunca teve aulas)
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/sala.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador
// Destino do redirecionamento após a operação.
$destino = 'admin_espacos.php';

try {
    $db = getDatabaseConnection();
    // Lê idSala por POST, tenta apagar a sala e guarda o erro (se houver).
    $erro = apagarSala($db, postInt('idSala'));
} catch (PDOException $e) {
    $erro = 'Não foi possível apagar a sala.';
}

terminar($erro, 'Sala apagada.', $destino);
