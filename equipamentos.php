<?php

// Página para consultar o estado atual dos equipamentos do ginásio 
// (utilizadores autenticados).
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
require_once __DIR__ . '/database/equipamento.php';
require_once __DIR__ . '/database/sala.php';
require_once __DIR__ . '/templates/common.php';

// Exige apenas que o utilizador esteja autenticado
requerLogin();

// Filtros da lista de equipamentos (no URL), como nas outras pesquisas do site;
// os valores inválidos são ignorados
$estadosEquipamento = array('DISPONIVEL' => 'Disponível', 'EM_MANUTENCAO' => 'Em manutenção');
$filtroEstado = get('estado');
if (!isset($estadosEquipamento[$filtroEstado])) $filtroEstado = '';
$filtroSala = getInt('sala');
$temFiltros = $filtroEstado !== '' || $filtroSala > 0;

$error_msg = null;
try {
    $db = getDatabaseConnection();
    // Vai buscar a lista completa de equipamentos 
    // (com respetivos estados, salas, etc. conforme definido na query).
    $equipamentos = getEquipamentos($db, $filtroEstado, $filtroSala);
    // As salas para preencher o filtro
    $salas = getSalas($db);
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar os equipamentos.';
}

include __DIR__ . '/templates/header_tpl.php';

// Se não houve erro, renderiza o template dos equipamentos passando $equipamentos;
// caso contrário, mostra o template de erro com $error_msg.
if ($error_msg === null) {
    include __DIR__ . '/templates/equipamentos_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
include __DIR__ . '/templates/footer_tpl.php';
