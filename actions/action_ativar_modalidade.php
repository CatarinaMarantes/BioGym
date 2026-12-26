<?php
// O administrador volta a ativar uma modalidade desativada
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/modalidade.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

try {
    $db = getDatabaseConnection();
    $erro = ativarModalidade($db, postInt('idModalidade'));
} catch (PDOException $e) {
    $erro = 'Não foi possível ativar a modalidade.';
}

terminar($erro, 'Modalidade ativada.', 'admin_modalidades.php');