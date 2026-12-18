<?php
// =====================================================================
// registo.php: PÁGINA DE REGISTO DE UM NOVO MEMBRO
// Mostra o formulário de registo. Quem valida e cria a conta é actions/action_registo.php.
// Quem se regista fica sempre com o papel MEMBRO (treinadores e admins são definidos pelo admin).
// =====================================================================
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/templates/common.php';

// Quem já tem sessão iniciada não precisa de criar conta
if (isset($_SESSION['id'])) redirecionar('dashboard.php');

// Se houve um erro, action_registo.php guardou o que foi escrito, para não se perder
// Por defeito os campos começam vazios
$valores = array('nome' => '', 'email' => '', 'telemovel' => '', 'dataNascimento' => '');
if (isset($_SESSION['formRegisto'])) {
    $valores = $_SESSION['formRegisto']; // repõe o que a pessoa tinha escrito
    unset($_SESSION['formRegisto']); // e apaga-o da sessão, para não aparecer outra vez se recarregar a página
}

// O template usa $valores para preencher o value="" de cada campo
include __DIR__ . '/templates/header_tpl.php';
include __DIR__ . '/templates/registo_tpl.php';
include __DIR__ . '/templates/footer_tpl.php';
