<?php
// O treinador confirma um pedido de avaliação física
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/avaliacao.php';

iniciarAction('TREINADOR'); // só por POST, com token CSRF e papel de treinador

try {
    $db = getDatabaseConnection();
    $erro = atualizarAvaliacaoTreinador($db, postInt('idAvaliacao'), $_SESSION['id'], 'confirmar');
} catch (PDOException $e) {
    $erro = 'Não foi possível atualizar a avaliação.';
}

terminar($erro, 'Avaliação confirmada.', 'treinador_avaliacoes.php');
