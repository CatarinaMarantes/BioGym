<?php
// O membro cancela uma marcação de avaliação física
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/sessao_pt.php';

iniciarAction('MEMBRO'); // só por POST, com token CSRF e papel de membro

try {
    $db = getDatabaseConnection();
    $erro = cancelarSessaoMembro($db, postInt('idSessao'), $_SESSION['id']);
} catch (PDOException $e) {
    $erro = 'Não foi possível cancelar a avaliação.';
}

terminar($erro, 'Avaliação cancelada.', 'membro_avaliacoes.php');
