<?php
// O membro cancela a sua inscrição numa aula
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/aula.php';

iniciarAction('MEMBRO'); // só por POST, com token CSRF e papel de membro

try {
    $db = getDatabaseConnection();
    $erro = cancelarInscricao($db, $_SESSION['id'], postInt('idAula'));
} catch (PDOException $e) {
    $erro = 'Não foi possível cancelar a inscrição.';
}

// Volta à página de onde veio
$destino = post('origem') === 'minhas_aulas' ? 'membro_aulas.php' : 'aulas.php';
terminar($erro, 'Inscrição cancelada.', $destino);
