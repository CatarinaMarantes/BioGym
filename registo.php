<?php
// Registo de um novo membro
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/templates/common.php';

if (isset($_SESSION['id'])) redirecionar('dashboard.php');

// Se houve um erro, action_registo.php guardou o que foi escrito, para não se perder
$valores = array('nome' => '', 'email' => '', 'telemovel' => '', 'dataNascimento' => '');
if (isset($_SESSION['formRegisto'])) {
    $valores = $_SESSION['formRegisto'];
    unset($_SESSION['formRegisto']);
}

include __DIR__ . '/templates/header_tpl.php';
include __DIR__ . '/templates/registo_tpl.php';
include __DIR__ . '/templates/footer_tpl.php';
