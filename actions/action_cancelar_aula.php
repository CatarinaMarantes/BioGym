<?php
// O administrador cancela uma aula futura (as inscrições ativas também são canceladas)
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/aula.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

try {
    $db = getDatabaseConnection();
    $erro = cancelarAula($db, postInt('idAula'));
} catch (PDOException $e) {
    $erro = 'Não foi possível cancelar a aula.';
}

terminar($erro, 'Aula cancelada. As inscrições ativas foram canceladas.', 'admin_aula.php?id=' . postInt('idAula'));
