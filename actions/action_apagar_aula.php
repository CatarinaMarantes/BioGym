<?php
// O administrador apaga uma aula sem nenhuma inscrição
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/aula.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

try {
    $db = getDatabaseConnection();
    $erro = apagarAula($db, postInt('idAula'));
} catch (PDOException $e) {
    $erro = 'Não foi possível apagar a aula.';
}

terminar($erro, 'Aula apagada.', 'admin_aulas.php');
