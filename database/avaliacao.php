<?php
// Funções de base de dados das avaliações físicas (tabela AvaliacaoFisica).
// Uma avaliação física é um processo próprio, independente do personal training:
// o membro marca-a (PENDENTE), o treinador confirma-a ou recusa-a (CONFIRMADA / CANCELADA) e,
// depois de ela acontecer, regista as medições e atribui um plano de treino (CONCLUIDA).
require_once __DIR__ . '/utilizador.php';
require_once __DIR__ . '/plano.php';
require_once __DIR__ . '/horario.php';

// Avaliações realizadas de um membro (com medições), da mais recente para a mais antiga
function getAvaliacoesMembro($db, $idMembro) {
    $stmt = $db->prepare("
        SELECT AvaliacaoFisica.*,
               Utilizador.nome AS treinador,
               PlanoTreino.nome AS plano
        FROM AvaliacaoFisica
        JOIN Utilizador ON AvaliacaoFisica.idTreinador = Utilizador.id
        JOIN PlanoTreino ON AvaliacaoFisica.idPlanoTreino = PlanoTreino.id
        WHERE AvaliacaoFisica.idMembro = ? AND AvaliacaoFisica.estado = 'CONCLUIDA'
        ORDER BY AvaliacaoFisica.data DESC, AvaliacaoFisica.id DESC
    ");
    $stmt->execute(array($idMembro));
    return $stmt->fetchAll();
}

// Avaliações realizadas por um treinador
function getAvaliacoesRegistadasPor($db, $idTreinador) {
    $stmt = $db->prepare("
        SELECT AvaliacaoFisica.*,
               Utilizador.nome AS membro,
               PlanoTreino.nome AS plano
        FROM AvaliacaoFisica
        JOIN Utilizador ON AvaliacaoFisica.idMembro = Utilizador.id
        JOIN PlanoTreino ON AvaliacaoFisica.idPlanoTreino = PlanoTreino.id
        WHERE AvaliacaoFisica.idTreinador = ? AND AvaliacaoFisica.estado = 'CONCLUIDA'
        ORDER BY AvaliacaoFisica.data DESC, AvaliacaoFisica.id DESC
    ");
    $stmt->execute(array($idTreinador));
    return $stmt->fetchAll();
}

// Todas as marcações de um membro (pendentes, confirmadas, canceladas e realizadas)
function getMarcacoesMembro($db, $idMembro, $maisRecentesPrimeiro = false) {
    $sql = "
        SELECT AvaliacaoFisica.id, AvaliacaoFisica.data, AvaliacaoFisica.horaInicio, AvaliacaoFisica.horaFim,
               AvaliacaoFisica.estado, AvaliacaoFisica.idTreinador, Utilizador.nome AS treinador
        FROM AvaliacaoFisica
        JOIN Utilizador ON AvaliacaoFisica.idTreinador = Utilizador.id
        WHERE AvaliacaoFisica.idMembro = ?
    ";
    // Por omissão, da mais antiga para a mais recente; com $maisRecentesPrimeiro = true, ao contrário
    // (é assim que se obtém o histórico com as mais recentes primeiro)
    if ($maisRecentesPrimeiro) {
        $sql .= ' ORDER BY AvaliacaoFisica.data DESC, AvaliacaoFisica.horaInicio DESC';
    } else {
        $sql .= ' ORDER BY AvaliacaoFisica.data ASC, AvaliacaoFisica.horaInicio ASC';
    }
    $stmt = $db->prepare($sql);
    $stmt->execute(array($idMembro));
    return $stmt->fetchAll();
}

// Marcações por tratar de um treinador (pendentes e confirmadas)
function getMarcacoesTreinador($db, $idTreinador) {
    $stmt = $db->prepare("
        SELECT AvaliacaoFisica.id, AvaliacaoFisica.data, AvaliacaoFisica.horaInicio, AvaliacaoFisica.horaFim,
               AvaliacaoFisica.estado, AvaliacaoFisica.idMembro, Utilizador.nome AS membro
        FROM AvaliacaoFisica
        JOIN Utilizador ON AvaliacaoFisica.idMembro = Utilizador.id
        WHERE AvaliacaoFisica.idTreinador = ? AND AvaliacaoFisica.estado IN ('PENDENTE', 'CONFIRMADA')
        ORDER BY AvaliacaoFisica.data ASC, AvaliacaoFisica.horaInicio ASC
    ");
    $stmt->execute(array($idTreinador));
    return $stmt->fetchAll();
}

function getAvaliacao($db, $idAvaliacao) {
    $stmt = $db->prepare('SELECT * FROM AvaliacaoFisica WHERE id = ?');
    $stmt->execute(array($idAvaliacao));
    return $stmt->fetch();
}

function atualizarEstadoAvaliacao($db, $idAvaliacao, $novoEstado) {
    $stmt = $db->prepare('UPDATE AvaliacaoFisica SET estado = ? WHERE id = ?');
    $stmt->execute(array($novoEstado, $idAvaliacao));
}

// O membro marca uma avaliação (fica PENDENTE até o treinador confirmar).
// Devolve null se correu bem ou o texto do erro.
function marcarAvaliacao($db, $idMembro, $idTreinador, $data, $inicio, $fim) {
    if (!treinadorExiste($db, $idTreinador)) return 'Treinador inválido.';
    if ((int) $idMembro === (int) $idTreinador) return 'Não pode marcar uma avaliação consigo próprio.';
    // Só com o treinador atribuído ao membro (Membro.idTreinador)
    $pt = getTreinadorDoMembro($db, $idMembro);
    if (!$pt || (int) $pt['id'] !== (int) $idTreinador) return 'Só pode marcar uma avaliação com o seu treinador.';
    if (!dataHoraNoFuturo($data, $inicio)) return 'A avaliação tem de ser marcada para o futuro.';
    if (pessoaOcupada($db, $idTreinador, $data, $inicio, $fim)) return 'O treinador não está disponível nesse horário.';
    if (pessoaOcupada($db, $idMembro, $data, $inicio, $fim)) return 'Já tem outra atividade nesse horário.';

    $stmt = $db->prepare("
        INSERT INTO AvaliacaoFisica (data, horaInicio, horaFim, estado, idMembro, idTreinador)
        VALUES (?, ?, ?, 'PENDENTE', ?, ?)
    ");
    $stmt->execute(array($data, $inicio, $fim, $idMembro, $idTreinador));
    return null;
}

// O membro cancela uma marcação sua que ainda não começou
function cancelarAvaliacaoMembro($db, $idAvaliacao, $idMembro) {
    $avaliacao = getAvaliacao($db, $idAvaliacao);
    if (!$avaliacao || (int) $avaliacao['idMembro'] !== (int) $idMembro) return 'Avaliação não encontrada.';
    if (!in_array($avaliacao['estado'], array('PENDENTE', 'CONFIRMADA'))) return 'Esta avaliação já não pode ser cancelada.';
    if (dataHoraJaComecou($avaliacao['data'], $avaliacao['horaInicio'])) return 'A avaliação já começou ou já decorreu.';

    atualizarEstadoAvaliacao($db, $idAvaliacao, 'CANCELADA');
    return null;
}

// O treinador confirma ou recusa (cancela) uma marcação sua que ainda não começou.
// $acao: 'confirmar' (PENDENTE → CONFIRMADA) ou 'recusar' (PENDENTE/CONFIRMADA → CANCELADA).
function atualizarAvaliacaoTreinador($db, $idAvaliacao, $idTreinador, $acao) {
    $avaliacao = getAvaliacao($db, $idAvaliacao);
    if (!$avaliacao || (int) $avaliacao['idTreinador'] !== (int) $idTreinador) return 'Avaliação não encontrada.';
    if (dataHoraJaComecou($avaliacao['data'], $avaliacao['horaInicio'])) return 'A hora desta avaliação já passou.';

    if ($acao === 'confirmar') {
        if ($avaliacao['estado'] !== 'PENDENTE') return 'Só se podem confirmar avaliações pendentes.';
        atualizarEstadoAvaliacao($db, $idAvaliacao, 'CONFIRMADA');
    } elseif ($acao === 'recusar') {
        if (!in_array($avaliacao['estado'], array('PENDENTE', 'CONFIRMADA'))) return 'Esta avaliação já não pode ser cancelada.';
        atualizarEstadoAvaliacao($db, $idAvaliacao, 'CANCELADA');
    } else {
        return 'Ação inválida.';
    }
    return null;
}

// O treinador regista as medições de uma avaliação confirmada que já começou e atribui um plano.
// $d: array com peso, altura, gordura, cintura, peito, braco, coxa (os últimos 5 podem ser null).
// A avaliação passa a CONCLUIDA. Devolve null se correu bem ou o texto do erro.
function registarAvaliacao($db, $idAvaliacao, $idTreinador, $idPlano, $d) {
    $avaliacao = getAvaliacao($db, $idAvaliacao);
    if (!$avaliacao || (int) $avaliacao['idTreinador'] !== (int) $idTreinador) return 'Avaliação não encontrada.';
    if ($avaliacao['estado'] !== 'CONFIRMADA') return 'Só se pode registar uma avaliação confirmada.';
    if (!dataHoraJaComecou($avaliacao['data'], $avaliacao['horaInicio'])) return 'A avaliação ainda não começou.';
    if (!getPlanoDoTreinador($db, $idPlano, $idTreinador)) return 'Plano de treino inválido.';
    // Um plano tem de ter exercícios (multiplicidade 1..*) para ser atribuído
    if (count(getItensPlano($db, $idPlano)) === 0) return 'O plano escolhido ainda não tem exercícios.';

    $stmt = $db->prepare("
        UPDATE AvaliacaoFisica
        SET peso = ?, altura = ?, percentagemGordura = ?, perimetroCintura = ?, perimetroPeito = ?,
            perimetroBraco = ?, perimetroCoxa = ?, idPlanoTreino = ?, estado = 'CONCLUIDA'
        WHERE id = ?
    ");
    $stmt->execute(array(
        $d['peso'], $d['altura'], $d['gordura'], $d['cintura'], $d['peito'], $d['braco'], $d['coxa'],
        $idPlano, $idAvaliacao
    ));
    return null;
}

// Índice de massa corporal (peso em kg, altura em metros)
function calcularImc($peso, $altura) {
    return $peso / ($altura * $altura);
}
