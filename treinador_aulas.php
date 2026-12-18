<?php
// Página do treinador com as suas aulas (futuras e já iniciadas/realizadas),
// lista de inscritos por aula e controlo para edição ou confirmação de presença.

require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
require_once __DIR__ . '/database/aula.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('TREINADOR');
$separador = 'treinador_aulas.php';
$editar = getInt('editar'); // id da aula cujo formulário de edição está aberto (0 = nenhum)

// Guarda os ids de aula e membro quando o treinador clica para marcar presença
// e o sistema pede confirmação (porque depois de registada não se pode anular).
$confirmarAula   = getInt('confirmarAula');
$confirmarMembro = getInt('confirmarMembro');

$error_msg = null;
try {
    $db = getDatabaseConnection();
    // Próximas: as que ainda não começaram, da mais próxima para a mais distante (ORDER BY ... ASC)
    $proximas = array();
    foreach (getAulasTreinador($db, $_SESSION['id']) as $aula) {
        if (!aulaJaComecou($aula)) $proximas[] = $aula;
    }
    // Já realizadas: as que já começaram, da mais recente para a mais antiga (ORDER BY ... DESC)
    $passadas = array();
    foreach (getAulasTreinador($db, $_SESSION['id'], true) as $aula) {
        if (aulaJaComecou($aula)) $passadas[] = $aula;
    }
    $grupos = array('Próximas aulas' => $proximas, 'Aulas já realizadas' => $passadas);

    // Os membros inscritos em cada aula (o template não vai à base de dados)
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
