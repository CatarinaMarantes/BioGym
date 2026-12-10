<?php
// Página de login
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/templates/common.php';

if (isset($_SESSION['id'])) redirecionar('dashboard.php');

drawHeader('Entrar');
include __DIR__ . '/templates/login_tpl.php';
drawFooter();
