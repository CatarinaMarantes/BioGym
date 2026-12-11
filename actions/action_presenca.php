<?php
// O treinador regista a presença (presente = 1) ou a falta (presente = 0) de um membro numa aula
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/aula.php';

iniciarAction('TREINADOR'); // só por POST, com token CSRF e papel de treinador

$presente = post('presente') === '1' ? 1 : 0;

try {
    $db = getDatabaseConnection();
    $erro = registarPresenca($db, $_SESSION['id'], postInt('idAula'), postInt('idMembro'), $presente);
} catch (PDOException $e) {
    $erro = 'Não foi possível registar a presença.';
}

terminar($erro, $presente ? 'Presença registada.' : 'Falta registada.', 'treinador_aulas.php#aula-' . postInt('idAula'));
