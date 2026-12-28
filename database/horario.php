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

// Horas livres num dia, para o membro marcar uma sessão de PT ou uma avaliação com o seu treinador.
// Percorre as horas certas das 08:00 às 20:00 e guarda aquelas em que os dois estão livres.
// Devolve uma lista, ex.: array('08:00', '10:00', '11:00') (vazia se não houver nenhuma).
function getHorasLivres($db, $idTreinador, $idMembro, $data) {
    $horas = array();
    for ($h = 8; $h <= 20; $h++) {
        // 8 -> '08:00' (com um zero à esquerda antes das 10h); cada marcação dura 1 hora
        $inicio = ($h < 10 ? '0' : '') . $h . ':00';
        $fim = ($h + 1 < 10 ? '0' : '') . ($h + 1) . ':00';
        if (dataHoraNoFuturo($data, $inicio)
            && !pessoaOcupada($db, $idTreinador, $data, $inicio, $fim)
            && !pessoaOcupada($db, $idMembro, $data, $inicio, $fim)) {
            $horas[] = $inicio;
        }
    }
    return $horas;
}
