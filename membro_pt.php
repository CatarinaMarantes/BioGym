<?php
// Sessões de personal training do membro e calendário de marcação
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/utilizador.php';
require_once __DIR__ . '/database/horario.php';
require_once __DIR__ . '/database/sessao_pt.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('MEMBRO');
$separador = 'membro_pt.php';

// Treinador e semana escolhidos (no URL, ex.: membro_pt.php?treinador=2&semana=1)
$idTreinador = getInt('treinador');
$semana = getInt('semana');
if ($semana > 3) $semana = 0; // só se pode marcar com 4 semanas de antecedência

$error_msg = null;
try {
    $db = getDatabaseConnection();
    $sessoes = getSessoesMembro($db, $_SESSION['id']);

    // Próximas: pendentes ou confirmadas que ainda não começaram. O resto é histórico.
    $proximas = array();
    $historico = array();
    foreach ($sessoes as $s) {
        if (in_array($s['estado'], array('PENDENTE', 'CONFIRMADA')) && dataHoraNoFuturo($s['data'], $s['horaInicio'])) {
            $proximas[] = $s;
        } else {
            $historico[] = $s;
        }
    }
    $historico = array_reverse($historico); // as mais recentes primeiro

    // Treinadores à escolha (sem o próprio, que pode ser treinador e membro)
    $treinadores = getTreinadores($db, $_SESSION['id']);

    // O calendário só aparece se o treinador do URL for um dos da lista
    $mostrarCalendario = false;
    foreach ($treinadores as $t) {
        if ($t['id'] == $idTreinador) $mostrarCalendario = true;
    }

    if ($mostrarCalendario) {
        // Os 7 dias da semana escolhida, a começar na segunda-feira
        $nomesDias = array('Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom');
        $segunda = strtotime('monday this week +' . ($semana * 7) . ' days');
        $dias = array();
        for ($d = 0; $d < 7; $d++) {
            $dias[] = array('nome' => $nomesDias[$d], 'data' => date('Y-m-d', strtotime('+' . $d . ' days', $segunda)));
        }

        // $calendario[hora][data] = estado do bloco de 1 hora (das 8h às 21h)
        $calendario = array();
        for ($h = 8; $h < 21; $h++) {
            // 8 → '08:00' (com um zero à esquerda antes das 10h)
            $inicio = ($h < 10 ? '0' : '') . $h . ':00';
            $fim = ($h + 1 < 10 ? '0' : '') . ($h + 1) . ':00';
            foreach ($dias as $dia) {
                $data = $dia['data'];
                if (!dataHoraNoFuturo($data, $inicio)) {
                    $estado = 'passado';
                } elseif (treinadorOcupado($db, $idTreinador, $data, $inicio, $fim)) {
                    $estado = 'ocupado';
                } elseif (membroOcupado($db, $_SESSION['id'], $data, $inicio, $fim)) {
                    $estado = 'membro_ocupado';
                } else {
                    $estado = 'livre';
                }
                $calendario[$inicio][$data] = $estado;
            }
        }
    }
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar as tuas sessões.';
}

drawHeader('Personal Training');
if ($error_msg === null) {
    include __DIR__ . '/templates/membro_pt_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
