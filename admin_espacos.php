<?php
// Administração: salas e equipamentos
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/sala.php';
require_once __DIR__ . '/database/equipamento.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('ADMIN');
$separador = 'admin_espacos.php';

$error_msg = null;
try {
    $db = getDatabaseConnection();
    $salas = getSalas($db);
    $equipamentos = getEquipamentos($db);

    $estadosEquipamento = array('DISPONIVEL' => 'Disponível', 'EM_MANUTENCAO' => 'Em manutenção');

    // ?editar_sala=ID mostra o formulário já preenchido com essa sala
    $editarSala = null;
    if (getInt('editar_sala') > 0) {
        $editarSala = getSala($db, getInt('editar_sala'));
    }

    // ?editar_equipamento=ID mostra o formulário já preenchido com esse equipamento
    $editarEquipamento = null;
    if (getInt('editar_equipamento') > 0) {
        $editarEquipamento = getEquipamento($db, getInt('editar_equipamento'));
    }
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar as salas e os equipamentos.';
}

drawHeader('Salas e equipamentos');
if ($error_msg === null) {
    include __DIR__ . '/templates/admin_espacos_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
