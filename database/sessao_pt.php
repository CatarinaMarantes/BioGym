<?php
// Sessões de personal training (tabela SessaoPT)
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

// Sessões que o treinador ainda tem de tratar: as confirmadas e os pedidos cuja hora ainda não passou
function getSessoesTreinador($db, $idTreinador) {
    $stmt = $db->prepare("
        SELECT SessaoPT.*, Utilizador.nome AS membro
        FROM SessaoPT
        JOIN Utilizador ON SessaoPT.idMembro = Utilizador.id
        WHERE SessaoPT.idTreinador = ? AND (SessaoPT.estado = 'CONFIRMADA' OR (SessaoPT.estado = 'PENDENTE'
            AND (SessaoPT.data > ? OR (SessaoPT.data = ? AND SessaoPT.horaInicio > ?))))
        ORDER BY SessaoPT.data ASC, SessaoPT.horaInicio ASC
    ");
    $stmt->execute(array($idTreinador, date('Y-m-d'), date('Y-m-d'), date('H:i')));
    return $stmt->fetchAll();
}

// Sessões já fechadas e pedidos que ficaram sem resposta, da mais recente para a mais antiga
function getHistoricoTreinador($db, $idTreinador) {
    $stmt = $db->prepare("
        SELECT SessaoPT.*, Utilizador.nome AS membro
        FROM SessaoPT
        JOIN Utilizador ON SessaoPT.idMembro = Utilizador.id
        WHERE SessaoPT.idTreinador = ? AND (SessaoPT.estado IN ('CANCELADA', 'CONCLUIDA') OR (SessaoPT.estado = 'PENDENTE'
            AND (SessaoPT.data < ? OR (SessaoPT.data = ? AND SessaoPT.horaInicio <= ?))))
        ORDER BY SessaoPT.data DESC, SessaoPT.horaInicio DESC
    ");
    $stmt->execute(array($idTreinador, date('Y-m-d'), date('Y-m-d'), date('H:i')));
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

// Vai buscar a sessão, mas só se for deste treinador
function getSessaoDoTreinador($db, $idSessao, $idTreinador) {
    $stmt = $db->prepare('SELECT * FROM SessaoPT WHERE id = ? AND idTreinador = ?');
    $stmt->execute(array($idSessao, $idTreinador));
    return $stmt->fetch();
}

function confirmarSessaoPT($db, $idSessao, $idTreinador) {
    $sessao = getSessaoDoTreinador($db, $idSessao, $idTreinador);
    if (!$sessao || $sessao['estado'] !== 'PENDENTE') return 'Só podes confirmar sessões pendentes.';
    if (dataHoraJaComecou($sessao['data'], $sessao['horaInicio'])) return 'A hora desta sessão já passou.';
    atualizarEstadoSessao($db, $idSessao, 'CONFIRMADA');
    return null;
}

// Serve para recusar um pedido e para cancelar uma sessão já confirmada
function recusarSessaoPT($db, $idSessao, $idTreinador) {
    $sessao = getSessaoDoTreinador($db, $idSessao, $idTreinador);
    if (!$sessao || !in_array($sessao['estado'], array('PENDENTE', 'CONFIRMADA'))) return 'Esta sessão já não pode ser cancelada.';
    // uma confirmada pode ser cancelada depois da hora (ex.: o membro faltou), mas um pedido pendente não
    if ($sessao['estado'] === 'PENDENTE' && dataHoraJaComecou($sessao['data'], $sessao['horaInicio'])) return 'A hora desta sessão já passou.';
    atualizarEstadoSessao($db, $idSessao, 'CANCELADA');
    return null;
}

function concluirSessaoPT($db, $idSessao, $idTreinador) {
    $sessao = getSessaoDoTreinador($db, $idSessao, $idTreinador);
    if (!$sessao || $sessao['estado'] !== 'CONFIRMADA') return 'Só podes concluir sessões confirmadas.';
    if (!dataHoraJaComecou($sessao['data'], $sessao['horaInicio'])) return 'A sessão ainda não começou.';
    atualizarEstadoSessao($db, $idSessao, 'CONCLUIDA');
    return null;
}
