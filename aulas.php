<?php

// Página de aulas disponíveis para consulta, com filtros por URL e
//  paginação.
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
require_once __DIR__ . '/database/aula.php';
require_once __DIR__ . '/database/modalidade.php';
require_once __DIR__ . '/templates/common.php';

// Filtros escolhidos (no URL); os valores inválidos são ignorados
$niveis = array('INICIANTE', 'INTERMEDIO', 'AVANCADO');
// Lê os filtros passados por GET/URL e valida cada um antes de os usar
$filtros = array(
    'modalidade' => getInt('modalidade'),
    'treinador'  => getInt('treinador'),
    'nivel'      => get('nivel'),
    'data'       => get('data')
);

// Se o nível não pertencer à lista válida, limpa o filtro para não filtrar por lixo.
if (!in_array($filtros['nivel'], $niveis)) $filtros['nivel'] = '';

// Se a data não tiver um formato/valor válido, também a limpa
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

    // Carrega modalidades e treinadores para preencher os
    //  dropdowns/filtros no template.
    $modalidades = getModalidades($db);
    $treinadores = getTreinadores($db);

    // Conta o total de aulas que correspondem aos filtros ativos e calcula o número de páginas
    $totalAulas = contarAulasDisponiveis($db, $filtros);
    $totalPaginas = (int) ceil($totalAulas / $porPagina);
    $pagina = paginaAtual($totalPaginas);
    $aulas = getAulasDisponiveis($db, $filtros, $pagina, $porPagina);

    // Acrescenta a cada aula o que o template precisa de saber
    // Se for membro, vai buscar o estado das inscrições deste utilizador para saber em que aulas já está inscrito.
    $estados = $ehMembro ? getEstadosInscricao($db, $_SESSION['id']) : array();
    foreach ($aulas as $i => $aula) {
        // Vagas restantes nunca abaixo de 0 (mesmo que haja algum desacerto).
        $aulas[$i]['vagas'] = max(0, $aula['lotacao'] - $aula['totalInscritos']);
        // Indica se o membro tem inscrição ATIVA nesta aula.
        $aulas[$i]['inscrito'] = isset($estados[$aula['id']]) && $estados[$aula['id']] === 'ATIVA';
        // Indica se o utilizador atual é o treinador responsável por esta aula.
        $aulas[$i]['leciona'] = isset($_SESSION['id']) && $aula['idTreinador'] == $_SESSION['id'];
    }
} catch (PDOException $e) {
    // Em caso de falha na base de dados, guarda uma mensagem limpa em vez de expor o erro.
    $error_msg = 'Não foi possível carregar as aulas.';
}

include __DIR__ . '/templates/header_tpl.php';
if ($error_msg === null) {
    include __DIR__ . '/templates/aulas_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
include __DIR__ . '/templates/footer_tpl.php';
