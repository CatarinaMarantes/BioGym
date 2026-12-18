<?php
// =====================================================================
// login.php: PÁGINA DE LOGIN
// Só mostra o formulário (email + palavra-passe). Quem verifica os dados é
// actions/action_login.php, para onde o formulário é enviado (padrão página + action).
// =====================================================================
require_once __DIR__ . '/includes/security.php'; // sessão, CSRF (o formulário leva o token), mensagens
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/templates/common.php'; // funções de HTML (ex.: drawMensagens, que o header usa)

// Quem já tem sessão iniciada não precisa de fazer login outra vez
if (isset($_SESSION['id'])) redirecionar('dashboard.php');

// Esta página não precisa da base de dados: só desenha o HTML
include __DIR__ . '/templates/header_tpl.php';
include __DIR__ . '/templates/login_tpl.php'; // o formulário de login
include __DIR__ . '/templates/footer_tpl.php';
