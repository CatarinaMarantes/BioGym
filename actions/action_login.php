<?php
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/utilizador.php'; // consultas dos utilizadores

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

// Novo id de sessão depois do login (como no exemplo das aulas): um id antigo, que alguém
// possa ter conhecido antes do login, deixa de valer
session_regenerate_id(true);
$_SESSION['id'] = $utilizador['id']; // o nome e os papéis são lidos em atualizarSessao()

adicionarMensagem('sucesso', 'Bem-vindo, ' . $utilizador['nome'] . '!');
redirecionar('index.php');
