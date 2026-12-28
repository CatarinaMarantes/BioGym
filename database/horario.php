<?php
// Funções de base de dados sobre horários: o horário de abertura do ginásio e as
// sobreposições (uma sala, um treinador ou um membro não podem estar em dois sítios à mesma hora).

// Horário de abertura do ginásio: as aulas têm de começar e acabar dentro dele.
// As horas são texto no formato HH:MM, por isso compará-las com < e > dá a ordem certa.
function dentroDoHorario($inicio, $fim) {
    return $inicio >= '07:00' && $fim <= '22:00';
}

// Converte uma hora "HH:MM" em minutos desde a meia-noite (ex.: "09:30" -> 570),
// para se poder calcular a duração de uma aula com uma subtração.
function minutosDoDia($hora) {
    // substr(texto, início, quantos): as posições começam em 0
    $horas = (int) substr($hora, 0, 2); // "09:30" -> "09" -> 9
    $minutos = (int) substr($hora, 3, 2); // "09:30" -> "30" -> 30 (a posição 2 são os dois pontos)
    return $horas * 60 + $minutos; // 9 * 60 + 30 = 570
}

// A pessoa está ocupada a esta hora, como treinador ou como membro?
// A mesma pessoa pode ter os dois papéis (ex.: Ana Rocha), por isso vê-se sempre os dois.
// $ignorarAula: ao editar uma aula, é o id dela, para não chocar com ela própria (0 = não ignorar nenhuma).
function pessoaOcupada($db, $id, $data, $inicio, $fim, $ignorarAula = 0) {
    if (ocupadoComoTreinador($db, $id, $data, $inicio, $fim, $ignorarAula)) return true;
    return ocupadoComoMembro($db, $id, $data, $inicio, $fim);
}

// Nas funções seguintes, "horaInicio < ? AND ? < horaFim" vê se duas marcações chocam:
// chocam se cada uma começa antes de a outra acabar (ex.: 10:00-11:00 e 10:30-11:30).
// Os ? são, por ordem, o fim e o início da nova marcação.

// Procura no que a pessoa dá: aulas, sessões de PT e avaliações físicas em que é o treinador
function ocupadoComoTreinador($db, $idTreinador, $data, $inicio, $fim, $ignorarAula) {
    $stmt = $db->prepare('
        SELECT COUNT(*) AS total FROM Aula
        WHERE idTreinador = ? AND data = ? AND horaInicio < ? AND ? < horaFim
          AND cancelada = 0 AND id <> ?
    ');
    $stmt->execute(array($idTreinador, $data, $fim, $inicio, $ignorarAula));
    if ($stmt->fetch()['total'] > 0) return true;

    $stmt = $db->prepare("
        SELECT COUNT(*) AS total FROM SessaoPT
        WHERE idTreinador = ? AND data = ? AND estado IN ('PENDENTE', 'CONFIRMADA')
          AND horaInicio < ? AND ? < horaFim
    ");
    $stmt->execute(array($idTreinador, $data, $fim, $inicio));
    if ($stmt->fetch()['total'] > 0) return true;

    $stmt = $db->prepare("
        SELECT COUNT(*) AS total FROM AvaliacaoFisica
        WHERE idTreinador = ? AND data = ? AND estado IN ('PENDENTE', 'CONFIRMADA')
          AND horaInicio < ? AND ? < horaFim
    ");
    $stmt->execute(array($idTreinador, $data, $fim, $inicio));
    return $stmt->fetch()['total'] > 0;
}

// Procura naquilo em que a pessoa participa: aulas em que está inscrita, sessões de PT e avaliações físicas em que é o membro
function ocupadoComoMembro($db, $idMembro, $data, $inicio, $fim) {
    $stmt = $db->prepare("
        SELECT COUNT(*) AS total
        FROM Inscricao
        JOIN Aula ON Inscricao.idAula = Aula.id
        WHERE Inscricao.idMembro = ? AND Inscricao.estado = 'ATIVA' AND Aula.cancelada = 0
          AND Aula.data = ? AND Aula.horaInicio < ? AND ? < Aula.horaFim
    ");
    $stmt->execute(array($idMembro, $data, $fim, $inicio));
    if ($stmt->fetch()['total'] > 0) return true;

    $stmt = $db->prepare("
        SELECT COUNT(*) AS total FROM SessaoPT
        WHERE idMembro = ? AND data = ? AND estado IN ('PENDENTE', 'CONFIRMADA')
          AND horaInicio < ? AND ? < horaFim
    ");
    $stmt->execute(array($idMembro, $data, $fim, $inicio));
    if ($stmt->fetch()['total'] > 0) return true;

    $stmt = $db->prepare("
        SELECT COUNT(*) AS total FROM AvaliacaoFisica
        WHERE idMembro = ? AND data = ? AND estado IN ('PENDENTE', 'CONFIRMADA')
          AND horaInicio < ? AND ? < horaFim
    ");
    $stmt->execute(array($idMembro, $data, $fim, $inicio));
    return $stmt->fetch()['total'] > 0;
}

function salaOcupada($db, $idSala, $data, $inicio, $fim, $ignorarAula = 0) {
    $stmt = $db->prepare('
        SELECT COUNT(*) AS total FROM Aula
        WHERE idSala = ? AND data = ? AND horaInicio < ? AND ? < horaFim
          AND cancelada = 0 AND id <> ?
    ');
    $stmt->execute(array($idSala, $data, $fim, $inicio, $ignorarAula));
    return $stmt->fetch()['total'] > 0;
}

// Calendário de uma semana para o membro marcar uma sessão de PT ou uma avaliação física com um treinador.
// $semana: 0 = esta semana, 1 = a seguinte, ... Devolve array($dias, $calendario):
// $dias = os 7 dias (nome e data, a começar na segunda-feira);
// $calendario[hora][data] = estado do bloco de 1 hora (das 8h às 21h):
// 'passado', 'ocupado' (treinador), 'membro_ocupado' ou 'livre'.
function getCalendarioSemana($db, $idTreinador, $idMembro, $semana) {
    $nomesDias = array('Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom');
    $segunda = strtotime('monday this week +' . ($semana * 7) . ' days');
    $dias = array();
    for ($d = 0; $d < 7; $d++) {
        $dias[] = array('nome' => $nomesDias[$d], 'data' => date('Y-m-d', strtotime('+' . $d . ' days', $segunda)));
    }

    $calendario = array();
    for ($h = 8; $h < 21; $h++) {
        // 8 → '08:00' (com um zero à esquerda antes das 10h)
        $inicio = ($h < 10 ? '0' : '') . $h . ':00';
        $fim = ($h + 1 < 10 ? '0' : '') . ($h + 1) . ':00';
        foreach ($dias as $dia) {
            $data = $dia['data'];
            if (!dataHoraNoFuturo($data, $inicio)) {
                $estado = 'passado';
            } elseif (pessoaOcupada($db, $idTreinador, $data, $inicio, $fim)) {
                $estado = 'ocupado';
            } elseif (pessoaOcupada($db, $idMembro, $data, $inicio, $fim)) {
                $estado = 'membro_ocupado';
            } else {
                $estado = 'livre';
            }
            $calendario[$inicio][$data] = $estado;
        }
    }
    return array($dias, $calendario);
}
