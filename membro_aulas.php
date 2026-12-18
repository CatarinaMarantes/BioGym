<?php
// =====================================================================
// membro_aulas.php: «AS MINHAS AULAS» (área de membro)
// Mostra as aulas em que o membro está inscrito, divididas em duas tabelas:
//   - Próximas: inscrições ativas em aulas que ainda não começaram (pode cancelar);
//   - Histórico: tudo o resto (aulas passadas, inscrições canceladas, aulas canceladas).
// No histórico, as aulas a que o membro esteve presente podem ser avaliadas (notas de 1 a 5).
// =====================================================================

// Página do membro com as suas inscrições: separa aulas futuras ativas do restante histórico
// e marca quais aulas do histórico podem ser avaliadas.
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
require_once __DIR__ . '/database/aula.php';
require_once __DIR__ . '/templates/common.php';

// Só membros podem ver esta página. Se não tiver sessão vai para o login;
// se tiver sessão mas não for membro, vai para o dashboard com uma mensagem de erro.
requerPapel('MEMBRO');
$separador = 'membro_aulas.php'; // para o menu da área de membro saber que separador está ativo (sublinhado)
// Lê o id da aula a avaliar (se vier ?avaliar=ID no URL);
// se não vier ou for inválido, fica a 0.
// Quando é > 0, o template abre o formulário de avaliação dessa aula.
$avaliar = getInt('avaliar');
$error_msg = null;
try {
    $db = getDatabaseConnection();
    // As inscrições do membro autenticado (com dados da aula, horários, presença, etc.), em duas consultas:
    // Próximas: inscrição ativa numa aula que ainda não começou, da mais próxima para a mais distante.
    $proximas = array();
    foreach (getInscricoesMembro($db, $_SESSION['id']) as $i) {
        if ($i['estado'] === 'ATIVA' && dataHoraNoFuturo($i['data'], $i['horaInicio'])) $proximas[] = $i; // $proximas[] = ... acrescenta ao fim da lista
    }
    // Histórico: o resto, com as mais recentes primeiro (ORDER BY ... DESC)
    // (o true no fim pede à função a ordem do mais recente para o mais antigo)
    $historico = array();
    foreach (getInscricoesMembro($db, $_SESSION['id'], true) as $i) {
        if ($i['estado'] === 'ATIVA' && dataHoraNoFuturo($i['data'], $i['horaInicio'])) continue; // é uma das próximas
        // Só se avalia uma aula que já terminou e a que o membro esteve presente
        // (inscrição ativa, aula não cancelada, presença marcada pelo treinador e a hora de fim já passou)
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
