<?php
// Funções de base de dados das sessões de personal training (tabela SessaoPT).
require_once __DIR__ . '/utilizador.php';
require_once __DIR__ . '/horario.php';

function getSessoesMembro($db, $idMembro, $maisRecentesPrimeiro = false) {
    // ASC = da mais antiga para a mais recente; DESC = ao contrário (para o histórico)
    $ordem = $maisRecentesPrimeiro ? 'DESC' : 'ASC';
    $stmt = $db->prepare("
        SELECT SessaoPT.id, SessaoPT.data, SessaoPT.horaInicio, SessaoPT.horaFim, SessaoPT.estado,
               SessaoPT.idTreinador, Utilizador.nome AS treinador
        FROM SessaoPT
        JOIN Utilizador ON SessaoPT.idTreinador = Utilizador.id
        WHERE SessaoPT.idMembro = ?
        ORDER BY SessaoPT.data $ordem, SessaoPT.horaInicio $ordem
    ");
    $stmt->execute(array($idMembro));
    return $stmt->fetchAll();
}

function getSessoesTreinador($db, $idTreinador, $maisRecentesPrimeiro = false) {
    // ASC = da mais antiga para a mais recente; DESC = ao contrário (para o histórico)
    $ordem = $maisRecentesPrimeiro ? 'DESC' : 'ASC';
    $stmt = $db->prepare("
        SELECT SessaoPT.id, SessaoPT.data, SessaoPT.horaInicio, SessaoPT.horaFim, SessaoPT.estado,
                SessaoPT.idMembro, Utilizador.nome AS membro
        FROM SessaoPT
        JOIN Utilizador ON SessaoPT.idMembro = Utilizador.id
        WHERE SessaoPT.idTreinador = ?
        ORDER BY SessaoPT.data $ordem, SessaoPT.horaInicio $ordem
    ");
    $stmt->execute(array($idTreinador));
    return $stmt->fetchAll();
}

// O membro marca uma sessão (fica PENDENTE até o treinador confirmar).
// Devolve null se correu bem ou o texto do erro.
function criarSessaoPT($db, $idMembro, $data, $inicio, $fim) {
    // A marcação é sempre com o treinador atribuído ao membro (Membro.idTreinador)
    $treinador = getTreinadorDoMembro($db, $idMembro);
    if (!$treinador) return 'Ainda não tens um treinador atribuído.';
    if (!dataHoraNoFuturo($data, $inicio)) return 'A sessão tem de ser marcada para o futuro.';
    if ($data > date('Y-m-d', strtotime('+4 weeks'))) return 'Só podes marcar sessões até daqui a 4 semanas.';
    if (pessoaOcupada($db, $treinador['id'], $data, $inicio, $fim)) return 'O treinador não está disponível nesse horário.';
    if (pessoaOcupada($db, $idMembro, $data, $inicio, $fim)) return 'Já tens outra aula ou sessão nesse horário.';

    $stmt = $db->prepare("
        INSERT INTO SessaoPT (data, horaInicio, horaFim, estado, idMembro, idTreinador)
        VALUES (?, ?, ?, 'PENDENTE', ?, ?)
    ");
    $stmt->execute(array($data, $inicio, $fim, $idMembro, $treinador['id']));
    return null;
}

function getSessaoPT($db, $idSessao) {
    $stmt = $db->prepare('SELECT * FROM SessaoPT WHERE id = ?');
    $stmt->execute(array($idSessao));
    return $stmt->fetch();
}

function atualizarEstadoSessao($db, $idSessao, $novoEstado) {
    $stmt = $db->prepare('UPDATE SessaoPT SET estado = ? WHERE id = ?');
    $stmt->execute(array($novoEstado, $idSessao));
}

// O membro cancela uma sessão sua que ainda não começou
function cancelarSessaoMembro($db, $idSessao, $idMembro) {
    $sessao = getSessaoPT($db, $idSessao);
    if (!$sessao || (int) $sessao['idMembro'] !== (int) $idMembro) return 'Sessão não encontrada.';
    if (!in_array($sessao['estado'], array('PENDENTE', 'CONFIRMADA'))) return 'Esta sessão já não pode ser cancelada.';
    if (dataHoraJaComecou($sessao['data'], $sessao['horaInicio'])) return 'A sessão já começou ou já decorreu.';

    atualizarEstadoSessao($db, $idSessao, 'CANCELADA');
    return null;
}

// O treinador confirma, recusa (cancela) ou conclui uma sessão sua.
// $acao: 'confirmar' (PENDENTE → CONFIRMADA), 'recusar' (PENDENTE/CONFIRMADA → CANCELADA),
//        'concluir' (CONFIRMADA → CONCLUIDA, só depois de a sessão começar).
function atualizarSessaoTreinador($db, $idSessao, $idTreinador, $acao) {
    $sessao = getSessaoPT($db, $idSessao);
    if (!$sessao || (int) $sessao['idTreinador'] !== (int) $idTreinador) return 'Sessão não encontrada.';

    $comecou = dataHoraJaComecou($sessao['data'], $sessao['horaInicio']);

    if ($acao === 'confirmar') {
        if ($sessao['estado'] !== 'PENDENTE') return 'Só se podem confirmar sessões pendentes.';
        if ($comecou) return 'A hora desta sessão já passou.';
        atualizarEstadoSessao($db, $idSessao, 'CONFIRMADA');
    } elseif ($acao === 'recusar') {
        if (!in_array($sessao['estado'], array('PENDENTE', 'CONFIRMADA'))) return 'Esta sessão já não pode ser cancelada.';
        // Uma confirmada pode ser cancelada mesmo depois da hora (ex.: o membro faltou)
        if ($comecou && $sessao['estado'] === 'PENDENTE') return 'A hora desta sessão já passou.';
        atualizarEstadoSessao($db, $idSessao, 'CANCELADA');
    } elseif ($acao === 'concluir') {
        if ($sessao['estado'] !== 'CONFIRMADA') return 'Só se podem concluir sessões confirmadas.';
        if (!$comecou) return 'A sessão ainda não começou.';
        atualizarEstadoSessao($db, $idSessao, 'CONCLUIDA');
    } else {
        return 'Ação inválida.';
    }
    return null;
}
