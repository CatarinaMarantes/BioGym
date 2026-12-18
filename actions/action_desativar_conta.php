<?php
// O administrador desativa uma conta (o utilizador deixa de conseguir entrar)
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/utilizador.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

try {
    $db = getDatabaseConnection();
    $erro = alterarEstadoConta($db, postInt('idUtilizador'), false, $_SESSION['id']);
} catch (PDOException $e) {
    $erro = 'Não foi possível alterar a conta.';
}

terminar($erro, 'Conta desativada.', 'admin_utilizador.php?id=' . postInt('idUtilizador'));
