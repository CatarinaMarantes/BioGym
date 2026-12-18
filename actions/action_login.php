<?php
// =====================================================================
// actions/action_login.php: VERIFICA O LOGIN
// Recebe o formulário de login.php (por POST). Não desenha HTML: verifica os dados,
// guarda o id do utilizador na sessão e redireciona (padrão Post/Redirect/Get).
// Os require usam '/../' porque este ficheiro está dentro da pasta actions/.
// =====================================================================
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/utilizador.php'; // consultas dos utilizadores

verify_csrf(); //se o token não bater certo, recusa (o pedido não veio do nosso formulário)

//lê o email (em minúsculas) e a password que vieram do formulário
$email = strtolower(post('email')); // maiúsculas e minúsculas contam como o mesmo email
$password = postPassword('password'); // sem trim(): os espaços fazem parte da palavra-passe

// procura o utilizador pelo email (getUtilizadorPorEmail, com prepared statement)
// (SQL injection) Se a base de dados falhar, volta ao login com um erro.
try {
    $db = getDatabaseConnection();
    $utilizador = getUtilizadorPorEmail($db, $email); // a linha da tabela Utilizador, ou false se não existir
} catch (PDOException $e) {
    terminar('Não foi possível iniciar sessão.', '', 'login.php');
}

// Se o email não existir ou a password não bater com o hash (password_verify) dá erro
// A mesma mensagem nos dois casos, para não revelar que emails existem
// (na BD não está a palavra-passe, só o hash criado com password_hash() no registo)
if (!$utilizador || !password_verify($password, $utilizador['passwordHash'])) {
    adicionarMensagem('erro', 'Email ou palavra-passe incorretos.');
    redirecionar('login.php');
}

// Uma conta desativada pelo administrador não pode entrar
if (!$utilizador['ativo']) {
    adicionarMensagem('erro', 'A conta está desativada. Contacta a administração.');
    redirecionar('login.php');
}

// Novo id de sessão depois do login (como no exemplo das aulas): um id antigo, que alguém
// possa ter conhecido antes do login, deixa de valer
session_regenerate_id(true);
// A partir daqui a pessoa tem login feito: todas as páginas verificam isset($_SESSION['id'])
$_SESSION['id'] = $utilizador['id']; // o nome e os papéis são lidos em atualizarSessao()

adicionarMensagem('sucesso', 'Bem-vindo, ' . $utilizador['nome'] . '!'); // aparece no topo da próxima página
redirecionar('index.php'); // index.php manda quem tem sessão para o dashboard.php
