<?php
// O membro cancela uma marcação de avaliação física
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/avaliacao.php';

iniciarAction('MEMBRO'); // só por POST, com token CSRF e papel de membro

try {
    $db = getDatabaseConnection();
    $erro = cancelarAvaliacaoMembro($db, postInt('idAvaliacao'), $_SESSION['id']);
} catch (PDOException $e) {
    $erro = 'Não foi possível cancelar a avaliação.';
}

terminar($erro, 'Avaliação cancelada.', 'membro_avaliacoes.php');
