<?php
// O treinador confirma um pedido de avaliação física
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/sessao_pt.php';

iniciarAction('TREINADOR'); // só por POST, com token CSRF e papel de treinador

try {
    $db = getDatabaseConnection();
    $erro = atualizarSessaoTreinador($db, postInt('idSessao'), $_SESSION['id'], 'confirmar');
} catch (PDOException $e) {
    $erro = 'Não foi possível atualizar a avaliação.';
}

terminar($erro, 'Avaliação confirmada.', 'treinador_avaliacoes.php');
