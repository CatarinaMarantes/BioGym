<?php
// O membro avalia uma aula a que esteve presente e o seu treinador
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/aula.php';

iniciarAction('MEMBRO'); // só por POST, com token CSRF e papel de membro

$idAula        = postInt('idAula');
$notaAula      = postInt('notaAula');
$notaTreinador = postInt('notaTreinador');
$comentario    = post('comentario');

try {
    $db = getDatabaseConnection();
    // Tenta guardar a avaliação para o membro autenticado ($_SESSION['id']);
    // a função valida se a aula já terminou, se teve presença e se as notas são válidas, devolvendo null ou mensagem de erro.
    $erro = avaliarAula($db, $_SESSION['id'], $idAula, $notaAula, $notaTreinador, $comentario);
} catch (PDOException $e) {
    $erro = 'Não foi possível registar a avaliação.';
}

// Se der erro, volta a abrir o formulário da mesma aula
terminar($erro, 'Obrigado! A tua avaliação foi registada.', $erro === null ? 'membro_aulas.php' : 'membro_aulas.php?avaliar=' . $idAula . '#aula-' . $idAula);