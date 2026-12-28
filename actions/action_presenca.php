<?php
// O treinador marca se o membro veio à aula (1) ou faltou (0)
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/aula.php';

iniciarAction('TREINADOR');

$presente = post('presente') === '1' ? 1 : 0;

try {
    $db = getDatabaseConnection();
    $erro = registarPresenca($db, $_SESSION['id'], postInt('idAula'), postInt('idMembro'), $presente);
} catch (PDOException $e) {
    $erro = 'Não foi possível registar a presença.';
}

// #aula-ID faz a página voltar ao cartão desta aula
terminar($erro, $presente ? 'Presença registada.' : 'Falta registada.', 'treinador_aulas.php#aula-' . postInt('idAula'));
