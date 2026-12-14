<?php

// Página do membro com as suas inscrições: separa aulas futuras ativas do restante histórico
// e marca quais aulas do histórico podem ser avaliadas.
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/aula.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('MEMBRO');
$separador = 'membro_aulas.php';
// Lê o id da aula a avaliar (se vier ?avaliar=ID no URL); 
// se não vier ou for inválido, fica a 0.
$avaliar = getInt('avaliar'); 
$error_msg = null;
try {
    $db = getDatabaseConnection();
    // Vai buscar todas as inscrições do membro autenticado 
    // (com dados da aula, horários, presença, etc.).
    $inscricoes = getInscricoesMembro($db, $_SESSION['id']);

    // Próximas: inscrição ativa numa aula que ainda não começou. O resto é histórico.
    $proximas = array();
    $historico = array();
    foreach ($inscricoes as $i) {
        // Separa as inscrições em dois grupos para o template mostrar em blocos distintos.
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
// Se não houve erro, entrega $proximas, $historico e $avaliar ao template;
// se deu erro na BD, carrega o template de erro.
if ($error_msg === null) {
    include __DIR__ . '/templates/membro_aulas_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
