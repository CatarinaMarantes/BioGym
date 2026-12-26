<?php
// Página pública dos perfis dos treinadores, com pesquisa por texto, 
// filtro por modalidade e ordenação. 

require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
require_once __DIR__ . '/database/utilizador.php';
require_once __DIR__ . '/database/aula.php';
require_once __DIR__ . '/database/modalidade.php';
require_once __DIR__ . '/database/certificacao.php';
require_once __DIR__ . '/templates/common.php';

// Pesquisa e filtros escolhidos (no URL); os valores inválidos são ignorados
$pesquisa = substr(get('q'), 0, 100);
$idModalidade = getInt('modalidade');
$ordem = get('ordem') === 'avaliacao' ? 'avaliacao' : 'nome';

// Indica se o utilizador aplicou alguma pesquisa, filtro ou ordenação diferente do padrão
$temFiltros = $pesquisa !== '' || $idModalidade > 0 || $ordem !== 'nome';

$error_msg = null;
try {
    $db = getDatabaseConnection();
    // Vai buscar os perfis dos treinadores já filtrados e ordenados segundo os critérios escolhidos.
    $treinadores = getPerfisTreinadores($db, $pesquisa, $idModalidade, $ordem);
    // Carrega todas as modalidades para preencher o filtro/select no template.
    $modalidades = getModalidadesAtivas($db);

    // Acrescenta a cada treinador os 2 comentários mais recentes
    foreach ($treinadores as $i => $t) {
        $treinadores[$i]['comentarios'] = getComentariosTreinador($db, $t['id'], 2);
        // e as certificações validadas (as por validar não aparecem ao público)
        $treinadores[$i]['certificacoes'] = getCertificacoesValidadasTreinador($db, $t['id']);
    }
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar os treinadores.';
}

include __DIR__ . '/templates/header_tpl.php';
if ($error_msg === null) {
    include __DIR__ . '/templates/treinadores_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
include __DIR__ . '/templates/footer_tpl.php';
