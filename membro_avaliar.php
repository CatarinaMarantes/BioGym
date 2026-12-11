<?php
// Formulário para o membro avaliar uma aula a que esteve presente (?aula=ID)
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/aula.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('MEMBRO');
$separador = 'membro_aulas.php';
$idAula = getInt('aula');

$error_msg = null;
try {
    $db = getDatabaseConnection();

    // Procura a aula nas inscrições do membro
    $aula = null;
    foreach (getInscricoesMembro($db, $_SESSION['id']) as $i) {
        if ($i['idAula'] == $idAula) $aula = $i;
    }
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar a aula.';
}

// Só se avalia uma vez, uma aula que já terminou e a que o membro esteve presente
// (a mesma regra é verificada outra vez em avaliarAula, quando o formulário é enviado)
if ($error_msg === null) {
    $podeAvaliar = $aula !== null && $aula['estado'] === 'ATIVA' && !$aula['cancelada']
        && $aula['presente'] == 1 && $aula['notaAula'] === null
        && dataHoraJaComecou($aula['data'], $aula['horaFim']);
    if (!$podeAvaliar) {
        adicionarMensagem('erro', 'Esta aula não pode ser avaliada.');
        redirecionar('membro_aulas.php');
    }
}

drawHeader('Avaliar aula');
if ($error_msg === null) {
    include __DIR__ . '/templates/membro_avaliar_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
