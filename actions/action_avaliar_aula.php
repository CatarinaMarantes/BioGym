<?php
// =====================================================================
// actions/action_avaliar_aula.php: O MEMBRO AVALIA UMA AULA
// Recebe o formulário de avaliação de membro_aulas.php: uma nota de 1 a 5 para a aula,
// outra para o treinador e um comentário opcional. As notas e os comentários aparecem
// depois na página pública dos treinadores (treinadores.php).
// =====================================================================
// O membro avalia uma aula a que esteve presente e o seu treinador
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/aula.php';

iniciarAction('MEMBRO'); // só por POST, com token CSRF e papel de membro

// Lê o formulário (postInt devolve 0 se o valor não for um número inteiro positivo)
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
// (?avaliar=ID abre o formulário dessa aula; #aula-ID faz o browser descer até essa linha da tabela)
terminar($erro, 'Obrigado! A tua avaliação foi registada.', $erro === null ? 'membro_aulas.php' : 'membro_aulas.php?avaliar=' . $idAula . '#aula-' . $idAula);