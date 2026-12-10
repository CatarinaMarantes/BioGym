<?php
// Registo de um novo membro
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/templates/common.php';

if (isset($_SESSION['id'])) redirecionar('dashboard.php');

// Se houve um erro, action_registo.php guardou o que foi escrito, para não se perder
$valores = array('nome' => '', 'email' => '', 'telemovel' => '', 'dataNascimento' => '');
if (isset($_SESSION['formRegisto'])) {
    $valores = $_SESSION['formRegisto'];
    unset($_SESSION['formRegisto']);
}

drawHeader('Registar');
include __DIR__ . '/templates/registo_tpl.php';
drawFooter();
