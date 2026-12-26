<?php
// O administrador desativa uma modalidade, cancelando as aulas futuras dela sem inscritos
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/modalidade.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

try {
    $db = getDatabaseConnection();
    $erro = desativarModalidade($db, postInt('idModalidade'));
} catch (PDOException $e) {
    $erro = 'Não foi possível desativar a modalidade.';
}

terminar($erro, 'Modalidade desativada. As aulas futuras sem inscritos foram canceladas.', 'admin_modalidades.php');