<?php
// O membro cancela uma sessão de personal training
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/sessao_pt.php';

iniciarAction('MEMBRO'); // só por POST, com token CSRF e papel de membro

try {
    $db = getDatabaseConnection();
    $erro = cancelarSessaoMembro($db, postInt('idSessao'), $_SESSION['id']);
} catch (PDOException $e) {
    $erro = 'Não foi possível cancelar a sessão.';
}

terminar($erro, 'Sessão cancelada.', 'membro_pt.php');
