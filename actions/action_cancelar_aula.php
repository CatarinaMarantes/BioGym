<?php
// O administrador cancela uma aula futura (as inscrições ativas também são canceladas)
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/aula.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

try {
    $db = getDatabaseConnection();
    // Lê idAula por POST, tenta cancelar a aula (e inscrições ativas) e guarda o erro, se houver.
    $erro = cancelarAula($db, postInt('idAula'));
} catch (PDOException $e) {
    $erro = 'Não foi possível cancelar a aula.';
}
// Guarda mensagem na sessão e volta para a página da aula (?id=...) para mostrar o estado atualizado.
terminar($erro, 'Aula cancelada. As inscrições ativas foram canceladas.', 'admin_aula.php?id=' . postInt('idAula'));
