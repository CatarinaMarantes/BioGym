<?php
// Aulas do treinador: próximas e já realizadas, com os inscritos e o registo de presenças
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/aula.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('TREINADOR');
$separador = 'treinador_aulas.php';
$editar = getInt('editar'); // id da aula cujo formulário de edição está aberto (0 = nenhum)
// Presença à espera de confirmação: depois de marcada não pode ser retirada
$confirmarAula   = getInt('confirmarAula');
$confirmarMembro = getInt('confirmarMembro');

$error_msg = null;
try {
    $db = getDatabaseConnection();
    $aulas = getAulasTreinador($db, $_SESSION['id']);

    // Próximas primeiro (por ordem de data), depois as que já decorreram
    $proximas = array();
    $passadas = array();
    foreach ($aulas as $aula) {
        if (aulaJaComecou($aula)) {
            $passadas[] = $aula;
        } else {
            $proximas[] = $aula;
        }
    }
    $proximas = array_reverse($proximas);
    $grupos = array('Próximas aulas' => $proximas, 'Aulas já realizadas' => $passadas);

    // Os membros inscritos em cada aula (o template não vai à base de dados)
    $inscritosPorAula = array();
    foreach ($aulas as $aula) {
        $inscritosPorAula[$aula['id']] = getInscritosAula($db, $aula['id']);
    }
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar as tuas aulas.';
}

drawHeader('Minhas aulas');
if ($error_msg === null) {
    include __DIR__ . '/templates/treinador_aulas_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
