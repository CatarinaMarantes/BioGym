<?php
// O treinador regista a presença (presente = 1) ou a falta (presente = 0) de um membro numa aula
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/aula.php';

iniciarAction('TREINADOR'); // só por POST, com token CSRF e papel de treinador

$presente = post('presente') === '1' ? 1 : 0;

try {
    $db = getDatabaseConnection();
    // Regista a presença/falta passando o ID do treinador autenticado ($_SESSION['id']),
    // a aula, o membro e o estado; a função valida permissões/regras 
    $erro = registarPresenca($db, $_SESSION['id'], postInt('idAula'), postInt('idMembro'), $presente);
} catch (PDOException $e) {
    $erro = 'Não foi possível registar a presença.';
}

// Guarda a mensagem correspondente ou o erro na sessão,
// e volta para treinador_aulas.php posicionando o scroll no cartão da aula (#aula-ID).
terminar($erro, $presente ? 'Presença registada.' : 'Falta registada.', 'treinador_aulas.php#aula-' . postInt('idAula'));
