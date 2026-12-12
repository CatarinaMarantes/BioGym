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
    return (int) substr($hora, 0, 2) * 60 + (int) substr($hora, 3, 2);
}

// Dois intervalos do mesmo dia sobrepõem-se se cada um começa antes de o outro acabar.

// A mesma pessoa pode ser treinador e membro (ex.: Ana Rocha). Por isso, quem dá uma aula ou
// uma sessão tem de estar livre também como membro, e vice-versa: as duas funções seguintes
// verificam sempre os dois papéis.
// $ignorarAula: id de uma aula a não contar (ao editá-la); aulas canceladas nunca contam.
function treinadorOcupado($db, $idTreinador, $data, $inicio, $fim, $ignorarAula = 0) {
    if (ocupadoComoTreinador($db, $idTreinador, $data, $inicio, $fim, $ignorarAula)) return true;
    return ocupadoComoMembro($db, $idTreinador, $data, $inicio, $fim);
}

function membroOcupado($db, $idMembro, $data, $inicio, $fim) {
    if (ocupadoComoMembro($db, $idMembro, $data, $inicio, $fim)) return true;
    return ocupadoComoTreinador($db, $idMembro, $data, $inicio, $fim, 0);
}

// Aulas que a pessoa dá e sessões de PT em que é o treinador
function ocupadoComoTreinador($db, $idTreinador, $data, $inicio, $fim, $ignorarAula) {
    $stmt = $db->prepare('
        SELECT COUNT(*) FROM Aula
        WHERE idTreinador = ? AND data = ? AND horaInicio < ? AND ? < horaFim
          AND cancelada = 0 AND id <> ?
    ');
    $stmt->execute(array($idTreinador, $data, $fim, $inicio, $ignorarAula));
    if (primeiroValor($stmt) > 0) return true;

    $stmt = $db->prepare("
        SELECT COUNT(*) FROM SessaoPT
        WHERE idTreinador = ? AND data = ? AND estado IN ('PENDENTE', 'CONFIRMADA')
          AND horaInicio < ? AND ? < horaFim
    ");
    $stmt->execute(array($idTreinador, $data, $fim, $inicio));
    return primeiroValor($stmt) > 0;
}

// Aulas em que a pessoa está inscrita e sessões de PT em que é o membro
function ocupadoComoMembro($db, $idMembro, $data, $inicio, $fim) {
    $stmt = $db->prepare("
        SELECT COUNT(*)
        FROM Inscricao
        JOIN Aula ON Inscricao.idAula = Aula.id
        WHERE Inscricao.idMembro = ? AND Inscricao.estado = 'ATIVA' AND Aula.cancelada = 0
          AND Aula.data = ? AND Aula.horaInicio < ? AND ? < Aula.horaFim
    ");
    $stmt->execute(array($idMembro, $data, $fim, $inicio));
    if (primeiroValor($stmt) > 0) return true;

    $stmt = $db->prepare("
        SELECT COUNT(*) FROM SessaoPT
        WHERE idMembro = ? AND data = ? AND estado IN ('PENDENTE', 'CONFIRMADA')
          AND horaInicio < ? AND ? < horaFim
    ");
    $stmt->execute(array($idMembro, $data, $fim, $inicio));
    return primeiroValor($stmt) > 0;
}

function salaOcupada($db, $idSala, $data, $inicio, $fim, $ignorarAula = 0) {
    $stmt = $db->prepare('
        SELECT COUNT(*) FROM Aula
        WHERE idSala = ? AND data = ? AND horaInicio < ? AND ? < horaFim
          AND cancelada = 0 AND id <> ?
    ');
    $stmt->execute(array($idSala, $data, $fim, $inicio, $ignorarAula));
    return primeiroValor($stmt) > 0;
}
