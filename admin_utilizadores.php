<?php
// Administração: utilizadores, papéis e contas
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
require_once __DIR__ . '/database/utilizador.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('ADMIN');
$separador = 'admin_utilizadores.php';

// Pesquisa (email ou telemóvel) e filtro por papel, vindos do URL; um papel inválido é ignorado
$pesquisa = substr(get('q'), 0, 100);
$papel = get('papel');
if (!in_array($papel, array('MEMBRO', 'TREINADOR', 'ADMIN'))) $papel = '';
$temFiltros = $pesquisa !== '' || $papel !== '';
$papeis = array('' => 'Todos os papéis', 'MEMBRO' => 'Membros', 'TREINADOR' => 'Treinadores', 'ADMIN' => 'Administradores');

$error_msg = null;
try {
    $db = getDatabaseConnection();
    $utilizadores = getUtilizadoresComPapeis($db, $pesquisa, $papel);
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar os utilizadores.';
}

include __DIR__ . '/templates/header_tpl.php';
if ($error_msg === null) {
    include __DIR__ . '/templates/admin_utilizadores_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
include __DIR__ . '/templates/footer_tpl.php';
