<?php
// Página de login
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/templates/common.php';

if (isset($_SESSION['id'])) redirecionar('dashboard.php');

include __DIR__ . '/templates/header_tpl.php';
include __DIR__ . '/templates/login_tpl.php';
include __DIR__ . '/templates/footer_tpl.php';
