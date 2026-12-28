<?php
// Aulas do treinador, com os inscritos e as presenças
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
require_once __DIR__ . '/database/aula.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('TREINADOR');
$separador = 'treinador_aulas.php';
$editar = getInt('editar'); // aula com o formulário de edição aberto

// presença à espera de confirmação (depois de registada já não se tira)
$confirmarAula   = getInt('confirmarAula');
$confirmarMembro = getInt('confirmarMembro');

$error_msg = null;
try {
    $db = getDatabaseConnection();
    // as mesmas funções da página do admin, só com as aulas deste treinador
    $filtros = array('treinador' => $_SESSION['id']);
    $grupos = array(
        'Próximas aulas'      => getProximasAulas($db, $filtros),
        'Aulas já concluídas' => getAulasPassadas($db, $filtros)
    );

    // inscritos de cada aula: a chave do array é o id da aula
    $inscritosPorAula = array();
    foreach ($grupos as $lista) {
        foreach ($lista as $aula) {
            $inscritosPorAula[$aula['id']] = getInscritosAula($db, $aula['id']);
        }
    }
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar as tuas aulas.';
}

include __DIR__ . '/templates/header_tpl.php';
if ($error_msg === null) {
    include __DIR__ . '/templates/treinador_aulas_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
include __DIR__ . '/templates/footer_tpl.php';
