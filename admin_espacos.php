<?php

// Página de administração para gerir salas e equipamentos (listar, 
// criar/editar/remover via template/ações).

require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/sala.php';
require_once __DIR__ . '/database/equipamento.php';
require_once __DIR__ . '/templates/common.php';

// Garante que apenas administradores têm acesso a esta página.
requerPapel('ADMIN');

// Marca o separador «Espaços» (admin_espacos.php) como ativo no menu
//  de navegação.
$separador = 'admin_espacos.php';

// Inicializa a variável de erro; se ficar a null, 
// a página carrega o template normal.
$error_msg = null;
try {
    $db = getDatabaseConnection();
    $salas = getSalas($db);
    $equipamentos = getEquipamentos($db);

// Mapeia os estados internos dos equipamentos (na BD) para texto 
// legível no formulário/listagem.
    $estadosEquipamento = array('DISPONIVEL' => 'Disponível', 'EM_MANUTENCAO' => 'Em manutenção');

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
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar as salas e os equipamentos.';
}

drawHeader('Salas e equipamentos');
// Se não houve erro, renderiza o template de gestão de espaços com os 
// dados carregados;
// caso contrário, mostra o template de erro.
if ($error_msg === null) {
    include __DIR__ . '/templates/admin_espacos_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
