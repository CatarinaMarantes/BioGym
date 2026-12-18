<?php
// O administrador valida uma certificação de um treinador
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/certificacao.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

try {
    $db = getDatabaseConnection();
    $erro = validarCertificacao($db, postInt('idCertificacao'));
} catch (PDOException $e) {
    $erro = 'Não foi possível atualizar a certificação.';
}

terminar($erro, 'Certificação validada.', 'admin_certificacoes.php');
