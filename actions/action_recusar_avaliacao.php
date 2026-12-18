<?php
// O treinador recusa um pedido ou cancela uma avaliação física marcada que ainda não começou
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/avaliacao.php';

iniciarAction('TREINADOR'); // só por POST, com token CSRF e papel de treinador

try {
    $db = getDatabaseConnection();
    $erro = atualizarAvaliacaoTreinador($db, postInt('idAvaliacao'), $_SESSION['id'], 'recusar');
} catch (PDOException $e) {
    $erro = 'Não foi possível atualizar a avaliação.';
}

terminar($erro, 'Avaliação cancelada.', 'treinador_avaliacoes.php');
