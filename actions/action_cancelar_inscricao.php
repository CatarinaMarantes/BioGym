<?php
// O membro cancela a sua inscrição numa aula
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/aula.php';

iniciarAction('MEMBRO'); // só por POST, com token CSRF e papel de membro

try {
    $db = getDatabaseConnection();
    // Cancela a inscrição do membro autenticado ($_SESSION['id']) na aula indicada por POST (idAula).
    $erro = cancelarInscricao($db, $_SESSION['id'], postInt('idAula'));
} catch (PDOException $e) {
    // Em caso de falha técnica na base de dados
    $erro = 'Não foi possível cancelar a inscrição.';
}

// Volta à página de onde veio
$destino = post('origem') === 'minhas_aulas' ? 'membro_aulas.php' : 'aulas.php';
terminar($erro, 'Inscrição cancelada.', $destino);
