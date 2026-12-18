<?php
// =====================================================================
// actions/action_cancelar_inscricao.php: O MEMBRO CANCELA UMA INSCRIÇÃO
// Há dois botões que chamam esta action: «Cancelar inscrição» em aulas.php e «Cancelar»
// em membro_aulas.php. O campo escondido 'origem' diz de onde veio, para voltar à mesma página.
// A inscrição não é apagada: fica com o estado CANCELADA (e a vaga fica livre).
// =====================================================================
// O membro cancela a sua inscrição numa aula
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/aula.php';

iniciarAction('MEMBRO'); // só por POST, com token CSRF e papel de membro

try {
    $db = getDatabaseConnection();
    // Cancela a inscrição do membro autenticado ($_SESSION['id']) na aula indicada por POST (idAula).
    // Devolve null se correu bem, ou o texto do erro (ex.: a aula já começou)
    $erro = cancelarInscricao($db, $_SESSION['id'], postInt('idAula'));
} catch (PDOException $e) {
    // Em caso de falha técnica na base de dados
    $erro = 'Não foi possível cancelar a inscrição.';
}

// Volta à página de onde veio
// (operador ternário: condição ? valor se for verdade : valor se for falso)
$destino = post('origem') === 'minhas_aulas' ? 'membro_aulas.php' : 'aulas.php';
terminar($erro, 'Inscrição cancelada.', $destino);
