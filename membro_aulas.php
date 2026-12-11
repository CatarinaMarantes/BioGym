<?php
// Inscrições do membro: próximas aulas e histórico
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/aula.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('MEMBRO');
$separador = 'membro_aulas.php';
$avaliar = getInt('avaliar'); // id da aula cujo formulário de avaliação está aberto (0 = nenhum)

$error_msg = null;
try {
    $db = getDatabaseConnection();
    $inscricoes = getInscricoesMembro($db, $_SESSION['id']);

    // Próximas: inscrição ativa numa aula que ainda não começou. O resto é histórico.
    $proximas = array();
    $historico = array();
    foreach ($inscricoes as $i) {
        if ($i['estado'] === 'ATIVA' && dataHoraNoFuturo($i['data'], $i['horaInicio'])) {
            $proximas[] = $i;
        } else {
            // Só se avalia uma aula que já terminou e a que o membro esteve presente
            $i['podeAvaliar'] = $i['estado'] === 'ATIVA' && !$i['cancelada'] && $i['presente'] == 1
                && dataHoraJaComecou($i['data'], $i['horaFim']);
            $historico[] = $i;
        }
    }
    $historico = array_reverse($historico); // as mais recentes primeiro
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar as tuas aulas.';
}

drawHeader('As minhas aulas');
if ($error_msg === null) {
    include __DIR__ . '/templates/membro_aulas_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
