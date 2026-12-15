<?php
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/utilizador.php';

// Cookie de sessão HttpOnly (slides de segurança): o último argumento (true) impede
// que o cookie seja lido por JavaScript, por isso um ataque XSS não consegue roubar a sessão
session_set_cookie_params(0, '/', '', false, true);
session_start();
date_default_timezone_set('Europe/Lisbon'); // para date() dar a hora de Portugal

// Proteção contra CSRF (como nos slides de segurança): cada sessão recebe um token
// aleatório, que vai escondido em todos os formulários. Um site atacante não conhece
// o token, por isso não consegue fazer pedidos em nome do utilizador.
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

// Termina o pedido se o token CSRF enviado não coincidir com o da sessão
function verificarCsrf() {
    if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        http_response_code(403);
        die('Pedido inválido.');
    }
}

// Guarda uma mensagem para mostrar na próxima página ('sucesso' ou 'erro')
function adicionarMensagem($tipo, $texto) {
    $_SESSION['mensagens'][] = array('tipo' => $tipo, 'texto' => $texto);
}

// Redireciona para outra página e termina o script.
// $url é relativo à raiz do projeto (ex.: 'login.php'). Os ficheiros da pasta
// string position. Procura um pedaço de texto dentro de outro e devolve a posição onde o encontrou, ou false se não o encontrar.
// $_SERVER['SCRIPT_NAME'] é o caminho do ficheiro PHP que está a correr.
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

    $utilizador = getUtilizadorPorId(getDatabaseConnection(), $_SESSION['id']);
    if (!$utilizador || !$utilizador['ativo']) {
        unset($_SESSION['id'], $_SESSION['nome'], $_SESSION['papeis'], $_SESSION['temFoto']);
        // A sessão deixa de ser de um utilizador: muda-se o identificador da sessão
        // (ver o comentário em actions/action_login.php)
        session_regenerate_id(true);
        adicionarMensagem('erro', 'A tua sessão terminou: a conta já não está ativa.');
        return;
    }

    $_SESSION['nome'] = $utilizador['nome'];
    $_SESSION['papeis'] = getPapeis(getDatabaseConnection(), $utilizador['id']);
    // Para o cabeçalho saber se mostra a fotografia ou as iniciais
    $_SESSION['temFoto'] = temFotografia(getDatabaseConnection(), $utilizador['id']);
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

// Arranque comum a todas as actions: só POST, token CSRF e papel exigido
function iniciarAction($papel) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirecionar('index.php');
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

// ---------------------------------------------------------------------
// Leitura e validação de dados
// ---------------------------------------------------------------------

// Texto enviado por POST, sem espaços nas pontas ('' se não existir ou não for texto)
function post($nome) {
    $valor = isset($_POST[$nome]) ? $_POST[$nome] : '';
    return is_string($valor) ? trim($valor) : '';
}

// Inteiro positivo enviado por POST (0 se for inválido)
function postInt($nome) {
    $valor = post($nome);
    return ctype_digit($valor) ? (int) $valor : 0;
}

// Palavra-passe enviada por POST: sem trim(), porque os espaços fazem parte dela
function postPassword($nome) {
    return isset($_POST[$nome]) && is_string($_POST[$nome]) ? $_POST[$nome] : '';
}

// O mesmo que post() e postInt(), mas para valores que vêm no URL (GET)
function get($nome) {
    $valor = isset($_GET[$nome]) ? $_GET[$nome] : '';
    return is_string($valor) ? trim($valor) : '';
}

function getInt($nome) {
    $valor = get($nome);
    return ctype_digit($valor) ? (int) $valor : 0;
}

// Número decimal (aceita vírgula). Devolve null se for inválido.
function lerNumero($valor) {
    $valor = str_replace(',', '.', trim($valor));
    return is_numeric($valor) ? (float) $valor : null;
}

// true se $data tem o formato AAAA-MM-DD e é uma data que existe (não aceita 2026-02-30).
// date() volta a escrever a data lida por strtotime(): se não for igual, a data não existe.
function dataValida($data) {
    if (!preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $data)) return false;
    return date('Y-m-d', strtotime($data)) === $data;
}

function horaValida($hora) {
    return (bool) preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/', $hora);
}

// true se a data e hora (Y-m-d, H:i) ainda não aconteceram
function dataHoraNoFuturo($data, $hora) {
    return $data . ' ' . $hora > date('Y-m-d H:i');
}

// true se a data e hora (Y-m-d, H:i) já aconteceram ou estão a acontecer
function dataHoraJaComecou($data, $hora) {
    return !dataHoraNoFuturo($data, $hora);
}

// Lê e valida os campos do formulário de uma aula (usado ao criar e ao editar).
// Devolve array(campos, erros). As regras que precisam da base de dados
// (sala livre, certificação, lotação, ...) são verificadas em validarAula (database/aula.php).
function lerFormularioAula() {
    $campos = array(
        'idModalidade' => postInt('idModalidade'),
        'idSala'       => postInt('idSala'),
        'idTreinador'  => postInt('idTreinador'),
        'data'         => post('data'),
        'inicio'       => post('horaInicio'),
        'fim'          => post('horaFim'),
        'nivel'        => post('nivel'),
        'lotacao'      => postInt('lotacao')
    );
    $erros = array();
    if ($campos['idModalidade'] === 0 || $campos['idSala'] === 0 || $campos['idTreinador'] === 0) {
        $erros[] = 'Preencha a modalidade, a sala e o treinador.';
    }
    if (!dataValida($campos['data'])) {
        $erros[] = 'Data inválida.';
    } elseif ($campos['data'] > date('Y-m-d', strtotime('+1 year'))) {
        $erros[] = 'Só se podem agendar aulas com, no máximo, 1 ano de antecedência.';
    }
    if (!horaValida($campos['inicio']) || !horaValida($campos['fim'])) {
        $erros[] = 'Hora inválida.';
    } elseif ($campos['fim'] <= $campos['inicio']) {
        $erros[] = 'A hora de fim tem de ser depois da hora de início.';
    }
    if (!in_array($campos['nivel'], array('INICIANTE', 'INTERMEDIO', 'AVANCADO'))) $erros[] = 'Nível inválido.';
    return array($campos, $erros);
}

// Guarda o que foi escrito no formulário de aula (depois de um erro) para o repor, em vez de o
// administrador ter de preencher tudo outra vez. $idAula = 0 se for uma aula nova.
function guardarFormAula($campos, $idAula) {
    $_SESSION['formAula'] = $campos;
    $_SESSION['formAula']['idAula'] = $idAula;
}

// Lê uma medição opcional enviada por POST (vazio = não medida, devolve null).
// Se o valor for inválido (não é número, <= 0 ou > $maximo), acrescenta um erro a $erros
// ($erros é passado por referência, com &, para a função o poder alterar).
function lerMedicao($nome, $rotulo, $maximo, &$erros) {
    $texto = post($nome);
    if ($texto === '') return null;
    $valor = lerNumero($texto);
    if ($valor === null || $valor <= 0 || $valor > $maximo) {
        $erros[] = $rotulo . ' inválido.';
        return null;
    }
    return $valor;
}
