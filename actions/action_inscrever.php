<?php
// O membro inscreve-se numa aula
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/aula.php';

iniciarAction('MEMBRO'); // só por POST, com token CSRF e papel de membro

try {
    $db = getDatabaseConnection();
    $erro = inscreverMembro($db, $_SESSION['id'], postInt('idAula'));
} catch (PDOException $e) {
    $erro = 'Não foi possível fazer a inscrição.';
}

terminar($erro, 'Inscrição efetuada com sucesso.', 'aulas.php');
