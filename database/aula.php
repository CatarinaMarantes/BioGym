<?php
require_once __DIR__ . '/horario.php';
require_once __DIR__ . '/utilizador.php';

// Consulta base das aulas, com a modalidade, a sala, o treinador e as contagens de inscrições.
// As duas subconsultas em FROM (slides de SQL: "Queries as Tables") contam, para cada aula:
//   Ativas: as inscrições ativas (para as vagas disponíveis);
//   Totais: todas as inscrições, mesmo canceladas, e a média e o número de notas.
// LEFT JOIN: uma aula sem inscrições também aparece, com estes valores a NULL (ver completarAula).
function sqlAulas() {
    return "
        SELECT
            Aula.id,
            Aula.data,
            Aula.horaInicio,
            Aula.horaFim,
            Aula.nivel,
            Aula.lotacao,
            Aula.idTreinador,
            Aula.idSala,
            Aula.idModalidade,
            Aula.cancelada,
            Modalidade.nome AS modalidade,
            Sala.nome AS sala,
            Sala.capacidade AS capacidadeSala,
            Utilizador.nome AS treinador,
            Ativas.totalInscritos,
            Totais.totalRegistos,
            Totais.mediaAula,
            Totais.totalNotas
        FROM Aula
        JOIN Modalidade ON Aula.idModalidade = Modalidade.id
        JOIN Sala ON Aula.idSala = Sala.id
        JOIN Treinador ON Aula.idTreinador = Treinador.idUtilizador
        JOIN Utilizador ON Treinador.idUtilizador = Utilizador.id
        LEFT JOIN (
            SELECT idAula, COUNT(*) AS totalInscritos
            FROM Inscricao
            WHERE estado = 'ATIVA'
            GROUP BY idAula
        ) AS Ativas ON Ativas.idAula = Aula.id
        LEFT JOIN (
            SELECT idAula, COUNT(*) AS totalRegistos, AVG(notaAula) AS mediaAula, COUNT(notaAula) AS totalNotas
            FROM Inscricao
            GROUP BY idAula
        ) AS Totais ON Totais.idAula = Aula.id
    ";
}

// Numa aula sem inscrições, as contagens vêm a NULL (LEFT JOIN sem correspondência): passam a 0
function completarAula($aula) {
    if ($aula === false) return false;
    foreach (array('totalInscritos', 'totalRegistos', 'totalNotas') as $campo) {
        if ($aula[$campo] === null) $aula[$campo] = 0;
    }
    return $aula;
}

function completarAulas($aulas) {
    foreach ($aulas as $i => $aula) {
        $aulas[$i] = completarAula($aula);
    }
    return $aulas;
}

// Parte da condição WHERE com os filtros escolhidos (todos opcionais):
// modalidade (id), nivel, data (Y-m-d), treinador (id).
// Devolve array(sql, parâmetros); o sql começa por AND (ou é vazio, se não houver filtros).
function condicaoFiltrosAula($filtros) {
    $sql = '';
    $params = array();
    if (!empty($filtros['modalidade'])) {
        $sql .= ' AND Aula.idModalidade = ?';
        $params[] = $filtros['modalidade'];
    }
    if (!empty($filtros['nivel'])) {
        $sql .= ' AND Aula.nivel = ?';
        $params[] = $filtros['nivel'];
    }
    if (!empty($filtros['data'])) {
        $sql .= ' AND Aula.data = ?';
        $params[] = $filtros['data'];
    }
    if (!empty($filtros['treinador'])) {
        $sql .= ' AND Aula.idTreinador = ?';
        $params[] = $filtros['treinador'];
    }
    return array($sql, $params);
}

// Condição WHERE das aulas que ainda não começaram e não foram canceladas,
// com os filtros escolhidos. Devolve array(sql, parâmetros).
function condicaoAulasDisponiveis($filtros) {
    $sql = '
        WHERE (Aula.data > ? OR (Aula.data = ? AND Aula.horaInicio > ?))
          AND Aula.cancelada = 0
    ';
    $params = array(date('Y-m-d'), date('Y-m-d'), date('H:i'));

    $extra = condicaoFiltrosAula($filtros);
    return array($sql . $extra[0], array_merge($params, $extra[1]));
}

// Número de aulas disponíveis com os filtros (para a paginação)
function contarAulasDisponiveis($db, $filtros = array()) {
    $condicao = condicaoAulasDisponiveis($filtros);
    $where = $condicao[0];
    $params = $condicao[1];
    $stmt = $db->prepare('SELECT COUNT(*) AS total FROM Aula ' . $where);
    $stmt->execute($params);
    return (int) $stmt->fetch()['total'];
}

// Uma página de aulas disponíveis, por ordem de data e hora.
// $porPagina = 0 devolve todas.
function getAulasDisponiveis($db, $filtros = array(), $pagina = 1, $porPagina = 0) {
    $condicao = condicaoAulasDisponiveis($filtros);
    $where = $condicao[0];
    $params = $condicao[1];
    $sql = sqlAulas() . $where . ' ORDER BY Aula.data ASC, Aula.horaInicio ASC';
    if ($porPagina > 0) {
        $sql .= ' LIMIT ? OFFSET ?';
        $params[] = $porPagina;
        $params[] = ($pagina - 1) * $porPagina;
    }
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return completarAulas($stmt->fetchAll());
}

function getAulaPorId($db, $idAula) {
    $stmt = $db->prepare(sqlAulas() . ' WHERE Aula.id = ?');
    $stmt->execute(array($idAula));
    return completarAula($stmt->fetch());
}

// Para a administração: as aulas que ainda não começaram (data E hora), da mais próxima
// para a mais distante. Comparar só a data deixava aqui as aulas de hoje que já tinham passado.
// $filtros: os mesmos de condicaoFiltrosAula (modalidade, nivel, data, treinador).
function getProximasAulas($db, $filtros = array()) {
    $extra = condicaoFiltrosAula($filtros);
    $sql = sqlAulas() . '
        WHERE (Aula.data > ? OR (Aula.data = ? AND Aula.horaInicio > ?))' . $extra[0] . '
        ORDER BY Aula.data ASC, Aula.horaInicio ASC';
    $params = array_merge(array(date('Y-m-d'), date('Y-m-d'), date('H:i')), $extra[1]);
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return completarAulas($stmt->fetchAll());
}

// Para a administração: as aulas que já começaram ou passaram (incluindo as de hoje
// cuja hora de início já chegou), da mais recente para a mais antiga
function getAulasPassadas($db, $filtros = array()) {
    $extra = condicaoFiltrosAula($filtros);
    $sql = sqlAulas() . '
        WHERE (Aula.data < ? OR (Aula.data = ? AND Aula.horaInicio <= ?))' . $extra[0] . '
        ORDER BY Aula.data DESC, Aula.horaInicio DESC';
    $params = array_merge(array(date('Y-m-d'), date('Y-m-d'), date('H:i')), $extra[1]);
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return completarAulas($stmt->fetchAll());
}

function getAulasTreinador($db, $idTreinador, $maisRecentesPrimeiro = false) {
    $sql = sqlAulas() . ' WHERE Aula.idTreinador = ?';
    // Por omissão, da mais antiga para a mais recente; com $maisRecentesPrimeiro = true, ao contrário
    if ($maisRecentesPrimeiro) {
        $sql .= ' ORDER BY Aula.data DESC, Aula.horaInicio DESC';
    } else {
        $sql .= ' ORDER BY Aula.data ASC, Aula.horaInicio ASC';
    }
    $stmt = $db->prepare($sql);
    $stmt->execute(array($idTreinador));
    return completarAulas($stmt->fetchAll());
}

// Membros com inscrição ativa numa aula
function getInscritosAula($db, $idAula) {
    $stmt = $db->prepare("
        SELECT Utilizador.id, Utilizador.nome,
               Inscricao.presente
        FROM Inscricao
        JOIN Utilizador ON Inscricao.idMembro = Utilizador.id
        WHERE Inscricao.idAula = ? AND Inscricao.estado = 'ATIVA'
        ORDER BY Utilizador.nome
    ");
    $stmt->execute(array($idAula));
    return $stmt->fetchAll();
}

function aulaJaComecou($aula) {
    return dataHoraJaComecou($aula['data'], $aula['horaInicio']);
}

// true se ainda falta pelo menos 1 dia (24 horas) para a aula começar
function faltaUmDiaParaAula($aula) {
    return $aula['data'] . ' ' . $aula['horaInicio'] >= date('Y-m-d H:i', strtotime('+1 day'));
}

// ---------------------------------------------------------------------
// Inscrições
// ---------------------------------------------------------------------

// Devolve array(idAula => estado) com as inscrições do membro
function getEstadosInscricao($db, $idMembro) {
    $stmt = $db->prepare('SELECT idAula, estado FROM Inscricao WHERE idMembro = ?');
    $stmt->execute(array($idMembro));
    $estados = array();
    foreach ($stmt->fetchAll() as $linha) {
        $estados[$linha['idAula']] = $linha['estado'];
    }
    return $estados;
}

// Todas as inscrições do membro, com a informação da aula
function getInscricoesMembro($db, $idMembro, $maisRecentesPrimeiro = false) {
    $sql = '
        SELECT
            Inscricao.idAula,
            Inscricao.estado,
            Inscricao.notaAula,
            Inscricao.notaTreinador,
            Inscricao.comentario,
            Inscricao.presente,
            Aula.cancelada,
            Aula.data,
            Aula.horaInicio,
            Aula.horaFim,
            Modalidade.nome AS modalidade,
            Sala.nome AS sala,
            Utilizador.nome AS treinador
        FROM Inscricao
        JOIN Aula ON Inscricao.idAula = Aula.id
        JOIN Modalidade ON Aula.idModalidade = Modalidade.id
        JOIN Sala ON Aula.idSala = Sala.id
        JOIN Utilizador ON Aula.idTreinador = Utilizador.id
        WHERE Inscricao.idMembro = ?
    ';
    // Por omissão, da mais antiga para a mais recente; com $maisRecentesPrimeiro = true, ao contrário
    // (é assim que se obtém o histórico com as mais recentes primeiro)
    if ($maisRecentesPrimeiro) {
        $sql .= ' ORDER BY Aula.data DESC, Aula.horaInicio DESC';
    } else {
        $sql .= ' ORDER BY Aula.data ASC, Aula.horaInicio ASC';
    }
    $stmt = $db->prepare($sql);
    $stmt->execute(array($idMembro));
    return $stmt->fetchAll();
}

// Inscreve o membro na aula. Devolve null se correu bem ou o texto do erro.
// Regras: aula existente e ainda não iniciada, membro não é o treinador da aula,
// sem inscrição ativa, com vagas livres, e sem outra atividade no mesmo horário.
function inscreverMembro($db, $idMembro, $idAula) {
    $aula = getAulaPorId($db, $idAula);
    if (!$aula) return 'A aula não existe.';
    if ($aula['cancelada']) return 'Esta aula foi cancelada.';
    if (aulaJaComecou($aula)) return 'A aula já começou ou já decorreu.';
    if ((int) $aula['idTreinador'] === (int) $idMembro) return 'Não pode inscrever-se numa aula que leciona.';

    $stmt = $db->prepare('SELECT estado FROM Inscricao WHERE idMembro = ? AND idAula = ?');
    $stmt->execute(array($idMembro, $idAula));
    $inscricao = $stmt->fetch();
    $estado = $inscricao ? $inscricao['estado'] : null; // null se nunca se inscreveu

    if ($estado === 'ATIVA') return 'Já está inscrito nesta aula.';
    if ($aula['totalInscritos'] >= $aula['lotacao']) return 'A aula está lotada.';
    if (membroOcupado($db, $idMembro, $aula['data'], $aula['horaInicio'], $aula['horaFim'])) {
        return 'Já tem outra aula ou sessão de personal training nesse horário.';
    }

    if ($estado === 'CANCELADA') {
        // A chave primária é (membro, aula): reativa-se a inscrição cancelada
        $stmt = $db->prepare("UPDATE Inscricao SET estado = 'ATIVA', dataInscricao = ? WHERE idMembro = ? AND idAula = ?");
        $stmt->execute(array(date('Y-m-d H:i'), $idMembro, $idAula));
    } else {
        $stmt = $db->prepare("INSERT INTO Inscricao (idMembro, idAula, dataInscricao, estado) VALUES (?, ?, ?, 'ATIVA')");
        $stmt->execute(array($idMembro, $idAula, date('Y-m-d H:i')));
    }
    return null;
}

// O treinador regista se o membro esteve presente ($presente = 1) ou faltou (0).
// Só o treinador da aula, só depois de a aula começar e só em aulas não canceladas.
// Uma presença é definitiva (o membro pode já ter avaliado a aula); uma falta pode ser corrigida.
function registarPresenca($db, $idTreinador, $idAula, $idMembro, $presente) {
    $aula = getAulaPorId($db, $idAula);
    if (!$aula || (int) $aula['idTreinador'] !== (int) $idTreinador) return 'A aula não existe ou não é sua.';
    if ($aula['cancelada']) return 'Esta aula foi cancelada.';
    if (!aulaJaComecou($aula)) return 'Só pode registar presenças depois de a aula começar.';

    $stmt = $db->prepare('SELECT estado, presente FROM Inscricao WHERE idMembro = ? AND idAula = ?');
    $stmt->execute(array($idMembro, $idAula));
    $inscricao = $stmt->fetch();
    if (!$inscricao || $inscricao['estado'] !== 'ATIVA') return 'Este membro não está inscrito na aula.';
    if ($presente === 0 && $inscricao['presente'] == 1) return 'A presença deste membro já foi registada e não pode ser retirada.';

    $stmt = $db->prepare('UPDATE Inscricao SET presente = ? WHERE idMembro = ? AND idAula = ?');
    $stmt->execute(array($presente, $idMembro, $idAula));
    return null;
}

// Cancela a inscrição ativa do membro. Devolve null se correu bem ou o texto do erro.
function cancelarInscricao($db, $idMembro, $idAula) {
    $aula = getAulaPorId($db, $idAula);
    $stmt = $db->prepare('SELECT estado FROM Inscricao WHERE idMembro = ? AND idAula = ?');
    $stmt->execute(array($idMembro, $idAula));
    $inscricao = $stmt->fetch();
    $estado = $inscricao ? $inscricao['estado'] : null; // null se nunca se inscreveu

    if (!$aula || $estado !== 'ATIVA') return 'Não tem uma inscrição ativa nesta aula.';
    if (aulaJaComecou($aula)) return 'A aula já começou ou já decorreu; já não é possível cancelar.';

    $stmt = $db->prepare("UPDATE Inscricao SET estado = 'CANCELADA' WHERE idMembro = ? AND idAula = ?");
    $stmt->execute(array($idMembro, $idAula));
    return null;
}

// ---------------------------------------------------------------------
// Avaliação de aulas
// ---------------------------------------------------------------------

// O membro avalia a aula e o treinador (1 a 5 + comentário opcional).
// Só se avaliam aulas em que a inscrição está ativa e que já terminaram, e uma só vez.
// Devolve null se correu bem ou o texto do erro.
function avaliarAula($db, $idMembro, $idAula, $notaAula, $notaTreinador, $comentario) {
    if ($notaAula < 1 || $notaAula > 5 || $notaTreinador < 1 || $notaTreinador > 5) {
        return 'As notas têm de estar entre 1 e 5.';
    }
    if (strlen($comentario) > 500) return 'O comentário não pode ter mais de 500 caracteres.';

    $aula = getAulaPorId($db, $idAula);
    $stmt = $db->prepare('SELECT estado, notaAula, notaTreinador, presente FROM Inscricao WHERE idMembro = ? AND idAula = ?');
    $stmt->execute(array($idMembro, $idAula));
    $inscricao = $stmt->fetch();

    if (!$aula || !$inscricao || $inscricao['estado'] !== 'ATIVA' || $aula['cancelada']) {
        return 'Só pode avaliar aulas em que esteve inscrito.';
    }
    if (!dataHoraJaComecou($aula['data'], $aula['horaFim'])) return 'Só pode avaliar a aula depois de ela terminar.';
    if ($inscricao['presente'] === null) return 'O treinador ainda não registou as presenças desta aula.';
    if ((int) $inscricao['presente'] !== 1) return 'Só pode avaliar aulas a que esteve presente.';
    if ($inscricao['notaAula'] !== null || $inscricao['notaTreinador'] !== null) return 'Já avaliou esta aula.';

    $stmt = $db->prepare('UPDATE Inscricao SET notaAula = ?, notaTreinador = ?, comentario = ? WHERE idMembro = ? AND idAula = ?');
    $stmt->execute(array($notaAula, $notaTreinador, $comentario === '' ? null : $comentario, $idMembro, $idAula));
    return null;
}

// ---------------------------------------------------------------------
// Gestão de aulas (administração)
// ---------------------------------------------------------------------

// Validação comum a criar e editar uma aula. $c: modalidade, sala, treinador, data, inicio,
// fim, nivel, lotacao. $ignorarAula: id da aula que está a ser editada (0 ao criar).
// Devolve null se estiver tudo bem ou o texto do erro.
function validarAula($db, $c, $ignorarAula) {
    // A modalidade tem de estar ativa, exceto se já for a da aula que se está a editar
    $stmt = $db->prepare('
        SELECT 1 FROM Modalidade
        WHERE id = ? AND (ativa = 1 OR id = (SELECT idModalidade FROM Aula WHERE id = ?))
    ');
    $stmt->execute(array($c['modalidade'], $ignorarAula));
    if (!$stmt->fetch()) return 'Modalidade inválida.';

    $stmt = $db->prepare('SELECT capacidade FROM Sala WHERE id = ?');
    $stmt->execute(array($c['sala']));
    $sala = $stmt->fetch();
    if (!$sala) return 'Sala inválida.';
    $capacidade = $sala['capacidade'];

    if (!treinadorExiste($db, $c['treinador'])) return 'Treinador inválido.';
    $treinador = getUtilizadorPorId($db, $c['treinador']);
    if (!$treinador['ativo']) return 'O treinador escolhido tem a conta desativada.';

    if (!dentroDoHorario($c['inicio'], $c['fim'])) return 'A aula tem de ser dentro do horário do ginásio (07:00 às 22:00).';
    $duracao = minutosDoDia($c['fim']) - minutosDoDia($c['inicio']);
    if ($duracao < 30 || $duracao > 60) return 'A aula tem de durar entre 30 minutos e 1 hora.';

    if ($c['lotacao'] < 1) return 'A lotação deve ser pelo menos 1.';
    if ($c['lotacao'] > $capacidade) return 'A lotação (' . $c['lotacao'] . ') não pode exceder a capacidade da sala (' . $capacidade . ').';

    $stmt = $db->prepare('SELECT 1 FROM Certificacao WHERE idTreinador = ? AND idModalidade = ? AND validada = 1');
    $stmt->execute(array($c['treinador'], $c['modalidade']));
    if (!$stmt->fetch()) return 'O treinador não tem certificação validada para esta modalidade.';

    if (salaOcupada($db, $c['sala'], $c['data'], $c['inicio'], $c['fim'], $ignorarAula)) return 'A sala já está ocupada nesse horário.';
    if (treinadorOcupado($db, $c['treinador'], $c['data'], $c['inicio'], $c['fim'], $ignorarAula)) return 'O treinador já tem uma aula ou sessão nesse horário.';
    return null;
}

// Cria uma aula. Devolve null se correu bem ou o texto do erro.
function criarAula($db, $idModalidade, $idSala, $idTreinador, $data, $inicio, $fim, $nivel, $lotacao) {
    if (!dataHoraNoFuturo($data, $inicio)) return 'A aula tem de ser agendada para o futuro.';

    $erro = validarAula($db, array(
        'modalidade' => $idModalidade, 'sala' => $idSala, 'treinador' => $idTreinador,
        'data' => $data, 'inicio' => $inicio, 'fim' => $fim, 'lotacao' => $lotacao
    ), 0);
    if ($erro !== null) return $erro;

    $stmt = $db->prepare('
        INSERT INTO Aula (data, horaInicio, horaFim, nivel, lotacao, idModalidade, idSala, idTreinador)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ');
    $stmt->execute(array($data, $inicio, $fim, $nivel, $lotacao, $idModalidade, $idSala, $idTreinador));
    return null;
}

// Edita uma aula futura. Se já tem inscritos, a modalidade, a data e o horário ficam
// bloqueados (os inscritos escolheram aquele horário); a lotação não pode ficar
// abaixo do número de inscritos. Devolve null se correu bem ou o texto do erro.
function editarAula($db, $idAula, $idModalidade, $idSala, $idTreinador, $data, $inicio, $fim, $nivel, $lotacao) {
    $aula = getAulaPorId($db, $idAula);
    if (!$aula) return 'A aula não existe.';
    if ($aula['cancelada']) return 'Esta aula foi cancelada e já não pode ser editada.';
    if (aulaJaComecou($aula)) return 'Só se podem editar aulas que ainda não começaram.';

    $mudouHorario = $aula['data'] !== $data || $aula['horaInicio'] !== $inicio
        || $aula['horaFim'] !== $fim || (int) $aula['idModalidade'] !== (int) $idModalidade;
    if ($mudouHorario) {
        if ($aula['totalInscritos'] > 0) {
            return 'Esta aula tem inscritos: só pode alterar a sala, o treinador, o nível e a lotação. '
                 . 'Para mudar a modalidade, a data ou o horário, cancele a aula e crie outra.';
        }
        if (!dataHoraNoFuturo($data, $inicio)) return 'A aula tem de ser agendada para o futuro.';
    }
    if ($lotacao < $aula['totalInscritos']) {
        return 'Já existem ' . $aula['totalInscritos'] . ' inscritos: a lotação não pode ser inferior.';
    }

    $erro = validarAula($db, array(
        'modalidade' => $idModalidade, 'sala' => $idSala, 'treinador' => $idTreinador,
        'data' => $data, 'inicio' => $inicio, 'fim' => $fim, 'lotacao' => $lotacao
    ), $idAula);
    if ($erro !== null) return $erro;

    $stmt = $db->prepare('
        UPDATE Aula SET data = ?, horaInicio = ?, horaFim = ?, nivel = ?, lotacao = ?,
                        idModalidade = ?, idSala = ?, idTreinador = ?
        WHERE id = ?
    ');
    $stmt->execute(array($data, $inicio, $fim, $nivel, $lotacao, $idModalidade, $idSala, $idTreinador, $idAula));
    return null;
}

// Cancela uma aula futura e as inscrições ativas nela. Devolve null se correu bem ou o texto do erro.
function cancelarAula($db, $idAula) {
    $aula = getAulaPorId($db, $idAula);
    if (!$aula) return 'A aula não existe.';
    if ($aula['cancelada']) return 'A aula já está cancelada.';
    if (aulaJaComecou($aula)) return 'A aula já começou ou já decorreu.';

    $stmt = $db->prepare('UPDATE Aula SET cancelada = 1 WHERE id = ?');
    $stmt->execute(array($idAula));
    $stmt = $db->prepare("UPDATE Inscricao SET estado = 'CANCELADA' WHERE idAula = ? AND estado = 'ATIVA'");
    $stmt->execute(array($idAula));
    return null;
}

// Só se podem apagar aulas sem qualquer inscrição (mesmo cancelada)
function apagarAula($db, $idAula) {
    $aula = getAulaPorId($db, $idAula);
    if (!$aula) return 'A aula não existe.';
    if ($aula['totalRegistos'] > 0) return 'Esta aula tem inscrições registadas e não pode ser apagada.';

    $stmt = $db->prepare('DELETE FROM Aula WHERE id = ?');
    $stmt->execute(array($idAula));
    return null;
}

// Os comentários mais recentes às aulas de um treinador (anónimos: sem o nome do membro)
function getComentariosTreinador($db, $idTreinador, $quantos) {
    $stmt = $db->prepare("
        SELECT Inscricao.comentario, Inscricao.notaTreinador, Aula.data,
               Modalidade.nome AS modalidade
        FROM Inscricao
        JOIN Aula ON Inscricao.idAula = Aula.id
        JOIN Modalidade ON Aula.idModalidade = Modalidade.id
        WHERE Aula.idTreinador = ?
          AND Inscricao.comentario IS NOT NULL AND Inscricao.comentario <> ''
        ORDER BY Aula.data DESC, Aula.horaInicio DESC
        LIMIT ?
    ");
    $stmt->execute(array($idTreinador, $quantos));
    return $stmt->fetchAll();
}
