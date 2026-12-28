<?php
// O treinador confirma um pedido de sessão de personal training
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/sessao_pt.php';

iniciarAction('TREINADOR');

try {
    $db = getDatabaseConnection();
    $erro = confirmarSessaoPT($db, postInt('idSessao'), $_SESSION['id']);
} catch (PDOException $e) {
    $erro = 'Não foi possível atualizar a sessão.';
}

terminar($erro, 'Sessão confirmada.', 'treinador_pt.php');
