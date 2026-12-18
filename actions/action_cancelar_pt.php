<?php
// =====================================================================
// actions/action_cancelar_pt.php: O MEMBRO CANCELA UMA SESSÃO DE PERSONAL TRAINING
// Chamado pelo botão «Cancelar» das próximas sessões em membro_pt.php.
// A sessão não é apagada: passa a ter o estado CANCELADA e aparece no histórico.
// =====================================================================
// O membro cancela uma sessão de personal training
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/sessao_pt.php';

iniciarAction('MEMBRO'); // só por POST, com token CSRF e papel de membro

try {
    $db = getDatabaseConnection();
    // Passa também o id do membro: a função só cancela se a sessão for mesmo deste membro
    $erro = cancelarSessaoMembro($db, postInt('idSessao'), $_SESSION['id']);
} catch (PDOException $e) {
    $erro = 'Não foi possível cancelar a sessão.';
}

terminar($erro, 'Sessão cancelada.', 'membro_pt.php'); // mensagem de sucesso ou erro e volta à página
