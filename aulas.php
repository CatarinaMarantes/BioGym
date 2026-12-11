<?php
// Aulas disponíveis, com filtros e paginação
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/aula.php';
require_once __DIR__ . '/database/modalidade.php';
require_once __DIR__ . '/templates/common.php';

// Filtros escolhidos (no URL); os valores inválidos são ignorados
$niveis = array('INICIANTE', 'INTERMEDIO', 'AVANCADO');
$filtros = array(
    'modalidade' => getInt('modalidade'),
    'treinador'  => getInt('treinador'),
    'nivel'      => get('nivel'),
    'data'       => get('data')
);
if (!in_array($filtros['nivel'], $niveis)) $filtros['nivel'] = '';
if (!dataValida($filtros['data'])) $filtros['data'] = '';

// Só os filtros preenchidos, para os manter nas ligações da paginação
$filtrosAtivos = array();
foreach ($filtros as $nome => $valor) {
    if ($valor) $filtrosAtivos[$nome] = $valor;
}

$ehMembro = temPapel('MEMBRO');
$veioDosTreinadores = get('origem') === 'treinadores'; // para o botão «Voltar»
$porPagina = 9; // 3 linhas de 3 cartões

$error_msg = null;
try {
    $db = getDatabaseConnection();
    $modalidades = getModalidades($db);
    $treinadores = getTreinadores($db);

    $totalAulas = contarAulasDisponiveis($db, $filtros);
    $totalPaginas = (int) ceil($totalAulas / $porPagina);
    $pagina = paginaAtual($totalPaginas);
    $aulas = getAulasDisponiveis($db, $filtros, $pagina, $porPagina);

    // Acrescenta a cada aula o que o template precisa de saber
    $estados = $ehMembro ? getEstadosInscricao($db, $_SESSION['id']) : array();
    foreach ($aulas as $i => $aula) {
        $aulas[$i]['vagas'] = max(0, $aula['lotacao'] - $aula['totalInscritos']);
        $aulas[$i]['inscrito'] = isset($estados[$aula['id']]) && $estados[$aula['id']] === 'ATIVA';
        $aulas[$i]['leciona'] = isset($_SESSION['id']) && $aula['idTreinador'] == $_SESSION['id'];
    }
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar as aulas.';
}

drawHeader('Aulas');
if ($error_msg === null) {
    include __DIR__ . '/templates/aulas_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
