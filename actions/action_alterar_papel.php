<?php
// O administrador dá ou retira o papel de treinador ou de administrador
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/utilizador.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

$idAlvo  = postInt('idUtilizador');
$destino = 'admin_utilizador.php?id=' . $idAlvo; // volta à página desse utilizador
$acao    = post('acao');
if ($acao !== 'adicionar' && $acao !== 'remover') terminar('Ação inválida.', '', $destino);

try {
    $db = getDatabaseConnection();
    $erro = alterarPapel($db, $idAlvo, post('papel'), $acao === 'adicionar', $_SESSION['id']);
} catch (PDOException $e) {
    $erro = 'Não foi possível alterar os papéis.';
}

// Os papéis de quem tem sessão são relidos em cada pedido (atualizarSessao em includes/security.php)
terminar($erro, 'Papéis atualizados.', $destino);
