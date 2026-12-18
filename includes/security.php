<?php
// Sessão e segurança (como includes/security.php do exemplo das aulas):
// sessão segura, e() contra XSS, token CSRF, mensagens, redirecionamentos e permissões.
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/utilizador.php';

// Começa (ou continua) a sessão: é o que deixa usar $_SESSION.
// Antes, define o cookie da sessão com os parâmetros de config.php (httponly: o JavaScript não o lê)
function start_secure_session() {
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params(
            SESSION_COOKIE_LIFETIME,
            SESSION_COOKIE_PATH,
            SESSION_COOKIE_DOMAIN,
            SESSION_COOKIE_SECURE,
            SESSION_COOKIE_HTTPONLY
        );
        session_start();
    }
}

start_secure_session();
date_default_timezone_set(FUSO_HORARIO); // para date() dar a hora de Portugal

// Troca os caracteres perigosos por "códigos" que o browser mostra como texto em vez de os executar (XSS)
function e($texto) {
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// CSRF: cada sessão recebe um código aleatório (token), que vai escondido em todos
// os formulários (drawCsrf). Outro site não conhece o token, por isso não consegue
// enviar formulários em nome do utilizador.
if (!isset($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

// Se o token enviado não for igual ao da sessão, o pedido não veio do nosso site.
// hash_equals compara os dois textos sempre no mesmo tempo (como no exemplo das aulas)
function verificarCsrf() {
    if (!isset($_POST['csrf']) || !is_string($_POST['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        die('Pedido inválido.');
    }
}

// Guarda uma mensagem para mostrar na próxima página ('sucesso' ou 'erro')
function adicionarMensagem($tipo, $texto) {
    $_SESSION['mensagens'][] = array('tipo' => $tipo, 'texto' => $texto);
}

// Redireciona para outra página e termina o script.
// $url é relativo à raiz do projeto (ex.: 'login.php'). As actions estão na pasta actions/,
// por isso, quando é uma action a redirecionar, acrescenta-se '../' ao início do $url.
// $_SERVER['SCRIPT_NAME'] é o caminho do ficheiro PHP que está a correr (ex.: /actions/action_login.php)
// e strpos() procura nele o texto '/actions/' (devolve a posição, ou false se não o encontrar).
function redirecionar($url) {
    if (strpos($_SERVER['SCRIPT_NAME'], '/actions/') !== false) {
        $url = '../' . $url;
    }
    header('Location: ' . $url);
    die();
}

// ---------------------------------------------------------------------
// Permissões
// ---------------------------------------------------------------------

// Em cada pedido, volta a ler da base de dados o nome e os papéis de quem tem
// sessão iniciada. Assim, uma alteração de papéis feita por um administrador
// vale logo, e uma conta desativada deixa de ter acesso.
function atualizarSessao() {
    if (!isset($_SESSION['id'])) return;

    $db = getDatabaseConnection(); // uma só ligação à base de dados para as consultas seguintes
    $utilizador = getUtilizadorPorId($db, $_SESSION['id']);
    if (!$utilizador || !$utilizador['ativo']) {
        unset($_SESSION['id'], $_SESSION['nome'], $_SESSION['papeis']);
        adicionarMensagem('erro', 'A tua sessão terminou: a conta já não está ativa.');
        return;
    }

    $_SESSION['nome'] = $utilizador['nome'];
    $_SESSION['papeis'] = getPapeis($db, $utilizador['id']);
}

try {
    atualizarSessao();
} catch (PDOException $e) {
    die('Não foi possível ligar à base de dados.');
}

function temPapel($papel) {
    return isset($_SESSION['papeis']) && in_array($papel, $_SESSION['papeis']);
}

// Obriga a ter sessão iniciada
function requerLogin() {
    if (!isset($_SESSION['id'])) {
        adicionarMensagem('erro', 'Tens de iniciar sessão.');
        redirecionar('login.php');
    }
}

// Obriga a ter sessão iniciada e o papel indicado ('MEMBRO', 'TREINADOR' ou 'ADMIN')
function requerPapel($papel) {
    requerLogin();
    if (!temPapel($papel)) {
        adicionarMensagem('erro', 'Não tens permissão para aceder a essa página.');
        redirecionar('dashboard.php');
    }
}

// Arranque comum a todas as actions: token CSRF e papel exigido
function iniciarAction($papel) {
    verificarCsrf();
    requerPapel($papel);
}

// Guarda o resultado de uma operação (null = correu bem) e volta para $destino
function terminar($erro, $sucesso, $destino) {
    if ($erro === null) {
        adicionarMensagem('sucesso', $sucesso);
    } else {
        adicionarMensagem('erro', $erro);
    }
    redirecionar($destino);
}

// Guarda uma lista de erros de validação e volta para $destino (se houver erros)
function terminarSeErros($erros, $destino) {
    if (empty($erros)) return;
    foreach ($erros as $erro) adicionarMensagem('erro', $erro);
    redirecionar($destino);
}
