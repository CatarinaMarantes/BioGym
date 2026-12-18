<?php

// Página do membro com as suas inscrições: separa aulas futuras ativas do restante histórico
// e marca quais aulas do histórico podem ser avaliadas.
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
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
    // As inscrições do membro autenticado (com dados da aula, horários, presença, etc.), em duas consultas:
    // Próximas: inscrição ativa numa aula que ainda não começou, da mais próxima para a mais distante.
    $proximas = array();
    foreach (getInscricoesMembro($db, $_SESSION['id']) as $i) {
        if ($i['estado'] === 'ATIVA' && dataHoraNoFuturo($i['data'], $i['horaInicio'])) $proximas[] = $i;
    }
    // Histórico: o resto, com as mais recentes primeiro (ORDER BY ... DESC)
    $historico = array();
    foreach (getInscricoesMembro($db, $_SESSION['id'], true) as $i) {
        if ($i['estado'] === 'ATIVA' && dataHoraNoFuturo($i['data'], $i['horaInicio'])) continue; // é uma das próximas
        // Só se avalia uma aula que já terminou e a que o membro esteve presente
        $i['podeAvaliar'] = $i['estado'] === 'ATIVA' && !$i['cancelada'] && $i['presente'] == 1
            && dataHoraJaComecou($i['data'], $i['horaFim']);
        $historico[] = $i;
    }
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar as tuas aulas.';
}

include __DIR__ . '/templates/header_tpl.php';
// Se não houve erro, entrega $proximas, $historico e $avaliar ao template;
// se deu erro na BD, carrega o template de erro.
if ($error_msg === null) {
    include __DIR__ . '/templates/membro_aulas_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
include __DIR__ . '/templates/footer_tpl.php';
