<?php
// =====================================================================
// actions/action_inscrever.php: O MEMBRO INSCREVE-SE NUMA AULA
// Chamado pelo botão «Inscrever-me» de cada aula em aulas.php.
// O botão envia só o id da aula (campo escondido idAula); o id do membro vem da sessão,
// por isso ninguém consegue inscrever outra pessoa.
// =====================================================================
// O membro inscreve-se numa aula
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/aula.php';

iniciarAction('MEMBRO'); // só por POST, com token CSRF e papel de membro

try {
    $db = getDatabaseConnection();
    // Inscreve o membro autenticado ($_SESSION['id']) na aula indicada por POST;
    // valida regras como vagas disponíveis, aula futura e inscrição duplicada.
    // Devolve null se correu bem, ou o texto do erro (ex.: 'A aula está lotada.')
    $erro = inscreverMembro($db, $_SESSION['id'], postInt('idAula'));
} catch (PDOException $e) {
    $erro = 'Não foi possível fazer a inscrição.';
}

// Guarda a mensagem de sucesso ou erro na sessão e volta para aulas.php.
terminar($erro, 'Inscrição efetuada com sucesso.', 'aulas.php');
