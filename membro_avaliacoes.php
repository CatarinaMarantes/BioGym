<?php
// Avaliações físicas do membro
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/avaliacao.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('MEMBRO');
$separador = 'membro_avaliacoes.php';

$error_msg = null;
try {
    $db = getDatabaseConnection();
    $avaliacoes = getAvaliacoesMembro($db, $_SESSION['id']);
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar as tuas avaliações físicas.';
}

drawHeader('Avaliações físicas');
if ($error_msg === null) {
    include __DIR__ . '/templates/membro_avaliacoes_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
