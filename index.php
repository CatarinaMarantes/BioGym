<?php
// Página inicial pública: apresenta o ginásio a quem ainda não tem sessão iniciada.
// Quem já tem sessão vai diretamente para o seu painel.
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/aula.php';
require_once __DIR__ . '/database/modalidade.php';
require_once __DIR__ . '/templates/common.php';

if (isset($_SESSION['id'])) redirecionar('dashboard.php');

$error_msg = null;
try {
    $db = getDatabaseConnection();
    $modalidades = getModalidadesComTotais($db); // traz também a descrição
    $totalTreinadores = count(getTreinadores($db));
    $totalAulas = contarAulasDisponiveis($db);
    $proximasAulas = getAulasDisponiveis($db, array(), 1, 3); // as 3 próximas
    foreach ($proximasAulas as $i => $aula) {
        $proximasAulas[$i]['vagas'] = max(0, $aula['lotacao'] - $aula['totalInscritos']);
    }
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar a página inicial.';
}

drawHeader('Bem-vindo');
if ($error_msg === null) {
    include __DIR__ . '/templates/inicio_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
