<?php
// O administrador dá ou retira o papel de treinador ou de administrador
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/utilizador.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

$destino = 'admin_utilizadores.php';
$idAlvo  = postInt('idUtilizador');
$acao    = post('acao');
if ($acao !== 'adicionar' && $acao !== 'remover') terminar('Ação inválida.', '', $destino);

try {
    $db = getDatabaseConnection();
    $erro = alterarPapel($db, $idAlvo, post('papel'), $acao === 'adicionar', $_SESSION['id']);
} catch (PDOException $e) {
    $erro = 'Não foi possível alterar os papéis.';
}

// Os papéis de quem tem sessão são relidos em cada pedido (atualizarSessao em utils/session.php)
terminar($erro, 'Papéis atualizados.', $destino);
