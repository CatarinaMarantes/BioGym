<?php
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';

verificarCsrf();

session_destroy();
session_start();
adicionarMensagem('sucesso', 'Sessão terminada.');
redirecionar('index.php');
