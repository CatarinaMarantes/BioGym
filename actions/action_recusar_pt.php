<?php
// O treinador recusa um pedido ou cancela uma sessão de personal training confirmada
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/sessao_pt.php';

iniciarAction('TREINADOR');

try {
    $db = getDatabaseConnection();
    $erro = recusarSessaoPT($db, postInt('idSessao'), $_SESSION['id']);
} catch (PDOException $e) {
    $erro = 'Não foi possível atualizar a sessão.';
}

terminar($erro, 'Sessão cancelada.', 'treinador_pt.php');
