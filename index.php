<?php
// Página inicial pública: apresenta o ginásio a quem ainda não tem sessão iniciada.
require_once __DIR__ . '/includes/security.php'; // inicia a sessão ($_SESSION) e tem o CSRF, as mensagens e o redirecionar()
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php'; // o getDatabaseConnection(), que abre a base de dados.
require_once __DIR__ . '/database/aula.php'; // as consultas SQL das aulas
require_once __DIR__ . '/database/modalidade.php'; // as consultas das modalidades, que a página inicial mostra
require_once __DIR__ . '/templates/common.php'; // as funções que desenham partes do HTML (o cabeçalho e o rodapé são templates/header_tpl.php e footer_tpl.php)

if (isset($_SESSION['id'])) redirecionar('dashboard.php'); // Quem já tem sessão vai diretamente para o seu painel.

$error_msg = null;// começa sem erro
try {
    $db = getDatabaseConnection(); // abre a ligação à base de dados
    $modalidades = getModalidadesComTotais($db); // traz também a descrição
    $totalTreinadores = count(getTreinadores($db));// lista de treinadores e quantos são
    $totalAulas = contarAulasDisponiveis($db); //quantas aulas há disponíveis
    $proximasAulas = getAulasDisponiveis($db, array(), 1, 3); // pagina 1, só 3, ou seja, as 3 próximas
    foreach ($proximasAulas as $i => $aula) { // para cada uma dessas 3 aulas, calcula as vagas
        $proximasAulas[$i]['vagas'] = max(0, $aula['lotacao'] - $aula['totalInscritos']); // O max(0, ...) garante que nunca dá negativo. 
    } // O $i é a posição da aula na lista e serve para guardar as vagas na aula certa.
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar a página inicial.'; // se a base de dados der erro, guarda uma mensagem em $error_msg, que o template mostra.
}

include __DIR__ . '/templates/header_tpl.php';
if ($error_msg === null) {
    include __DIR__ . '/templates/inicio_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
include __DIR__ . '/templates/footer_tpl.php';
