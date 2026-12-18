<?php
// =====================================================================
// actions/action_logout.php: TERMINA A SESSÃO
// Chamado pelo botão «Sair» do cabeçalho (templates/header_tpl.php).
// É um formulário POST com token CSRF, e não um simples link, para que outro site
// não consiga fazer logout de alguém sem ele querer.
// =====================================================================
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';

verify_csrf(); // recusa o pedido se o token não for o da sessão

session_destroy(); // apaga a sessão inteira (o id, o nome, os papéis, ...)
session_start(); // começa uma sessão nova e vazia, só para guardar a mensagem seguinte
adicionarMensagem('sucesso', 'Sessão terminada.');
redirecionar('index.php'); // volta à página inicial pública
