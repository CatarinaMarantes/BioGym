<?php
// =====================================================================
// actions/action_cancelar_avaliacao.php: O MEMBRO CANCELA UMA AVALIAÇÃO FÍSICA MARCADA
// Chamado pelo botão «Cancelar» das próximas avaliações em membro_avaliacoes.php.
// A marcação não é apagada: passa a CANCELADA e aparece no histórico.
// =====================================================================
// O membro cancela uma marcação de avaliação física
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/avaliacao.php';

iniciarAction('MEMBRO'); // só por POST, com token CSRF e papel de membro

try {
    $db = getDatabaseConnection();
    // Passa também o id do membro: a função só cancela se a marcação for mesmo deste membro
    $erro = cancelarAvaliacaoMembro($db, postInt('idAvaliacao'), $_SESSION['id']);
} catch (PDOException $e) {
    $erro = 'Não foi possível cancelar a avaliação.';
}

terminar($erro, 'Avaliação cancelada.', 'membro_avaliacoes.php'); // mensagem e volta à página
