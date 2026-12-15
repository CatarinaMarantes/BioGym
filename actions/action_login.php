<?php
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/utilizador.php'; // consultas dos utilizadores

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirecionar('login.php');// se o pedido não for POST (alguém escreveu o endereço à mão), volta ao login
verificarCsrf(); //se o token não bater certo, recusa

//lê o email (em minúsculas) e a password que vieram do formulário
$email = strtolower(post('email')); // maiúsculas e minúsculas contam como o mesmo email
$password = postPassword('password');

// procura o utilizador pelo email (getUtilizadorPorEmail, com prepared statement)
// (SQL injection) Se a base de dados falhar, volta ao login com um erro.
try {
    $db = getDatabaseConnection();
    $utilizador = getUtilizadorPorEmail($db, $email);
} catch (PDOException $e) {
    terminar('Não foi possível iniciar sessão.', '', 'login.php');
}

// Se o email não existir ou a password não bater com o hash (password_verify) dá erro
// A mesma mensagem nos dois casos, para não revelar que emails existem
if (!$utilizador || !password_verify($password, $utilizador['passwordHash'])) {
    adicionarMensagem('erro', 'Email ou palavra-passe incorretos.');
    redirecionar('login.php');
}

if (!$utilizador['ativo']) {
    adicionarMensagem('erro', 'A conta está desativada. Contacta a administração.');
    redirecionar('login.php');
}

// Proteção contra roubo de sessão (session fixation): o PHP identifica a sessão por um
// código guardado num cookie. Se um atacante conseguisse pôr no browser da vítima um código
// que ele conhece, ficaria com a sessão da vítima depois de ela entrar. Por isso, ao entrar,
// session_regenerate_id(true) cria um código novo e apaga a sessão antiga.
session_regenerate_id(true);
$_SESSION['id'] = $utilizador['id']; // o nome e os papéis são lidos em atualizarSessao()

adicionarMensagem('sucesso', 'Bem-vindo, ' . $utilizador['nome'] . '!');
redirecionar('index.php');
