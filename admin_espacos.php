<?php

// Página de administração para gerir salas e equipamentos (listar, 
// criar/editar/remover via template/ações).

require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
require_once __DIR__ . '/database/sala.php';
require_once __DIR__ . '/database/equipamento.php';
require_once __DIR__ . '/templates/common.php';

// Garante que apenas administradores têm acesso a esta página.
requerPapel('ADMIN');

// Marca o separador «Espaços» (admin_espacos.php) como ativo no menu
//  de navegação.
$separador = 'admin_espacos.php';

// Filtros da lista de equipamentos (no URL), como nas outras pesquisas do site;
// os valores inválidos são ignorados
$estadosEquipamento = array('DISPONIVEL' => 'Disponível', 'EM_MANUTENCAO' => 'Em manutenção');
$filtroEstado = get('estado');
if (!isset($estadosEquipamento[$filtroEstado])) $filtroEstado = '';
$filtroSala = getInt('sala');
$temFiltros = $filtroEstado !== '' || $filtroSala > 0;

// Inicializa a variável de erro; se ficar a null, 
// a página carrega o template normal.
$error_msg = null;
try {
    $db = getDatabaseConnection();
    $salas = getSalas($db);
    $equipamentos = getEquipamentos($db, $filtroEstado, $filtroSala);

    // $estadosEquipamento (estados da BD -> texto legível) está definido em cima, junto aos filtros

    // ?editar_sala=ID mostra o formulário já preenchido com essa sala
    $editarSala = null;
    if (getInt('editar_sala') > 0) {
        $editarSala = getSala($db, getInt('editar_sala'));
    }

    // ?editar_equipamento=ID mostra o formulário já preenchido com esse equipamento
    $editarEquipamento = null;
    // Se vier ?editar_equipamento=ID com um inteiro válido maior que 0, carrega os dados desse equipamento
    // para o formulário aparecer preenchido no template.
    if (getInt('editar_equipamento') > 0) {
        $editarEquipamento = getEquipamento($db, getInt('editar_equipamento'));
    }

    // ?nova_sala=1 e ?novo_equipamento=1 abrem o formulário de criação
    // (como o botão «+ Nova aula» em admin_aulas.php)
    $novaSala = getInt('nova_sala') === 1;
    $novoEquipamento = getInt('novo_equipamento') === 1;
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar as salas e os equipamentos.';
}

include __DIR__ . '/templates/header_tpl.php';
// Se não houve erro, renderiza o template de gestão de espaços com os 
// dados carregados;
// caso contrário, mostra o template de erro.
if ($error_msg === null) {
    include __DIR__ . '/templates/admin_espacos_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
include __DIR__ . '/templates/footer_tpl.php';
