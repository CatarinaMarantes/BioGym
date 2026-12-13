<?php
// Funções de base de dados das avaliações físicas (tabela AvaliacaoFisica).
require_once __DIR__ . '/utilizador.php';
require_once __DIR__ . '/plano.php';
require_once __DIR__ . '/sessao_pt.php';

function getAvaliacoesMembro($db, $idMembro) {
    $stmt = $db->prepare('
        SELECT AvaliacaoFisica.*,
               Utilizador.nome AS treinador,
               PlanoTreino.nome AS plano
        FROM AvaliacaoFisica
        JOIN Utilizador ON AvaliacaoFisica.idTreinador = Utilizador.id
        JOIN PlanoTreino ON AvaliacaoFisica.idPlanoTreino = PlanoTreino.id
        WHERE AvaliacaoFisica.idMembro = ?
        ORDER BY AvaliacaoFisica.data DESC, AvaliacaoFisica.id DESC
    ');
    $stmt->execute(array($idMembro));
    return $stmt->fetchAll();
}

function getAvaliacoesRegistadasPor($db, $idTreinador) {
    $stmt = $db->prepare('
        SELECT AvaliacaoFisica.*,
               Utilizador.nome AS membro,
               PlanoTreino.nome AS plano
        FROM AvaliacaoFisica
        JOIN Utilizador ON AvaliacaoFisica.idMembro = Utilizador.id
        JOIN PlanoTreino ON AvaliacaoFisica.idPlanoTreino = PlanoTreino.id
        WHERE AvaliacaoFisica.idTreinador = ?
        ORDER BY AvaliacaoFisica.data DESC, AvaliacaoFisica.id DESC
    ');
    $stmt->execute(array($idTreinador));
    return $stmt->fetchAll();
}

// $d: array com data, peso, altura, gordura, cintura, peito, braco, coxa (os últimos 5 podem ser null)
// $idSessao: marcação da avaliação (SessaoPT com tipo 'AVALIACAO') a que esta avaliação responde,
// ou 0 se o membro não marcou. Com marcação, o membro é o da marcação e esta fica CONCLUIDA.
function criarAvaliacao($db, $idMembro, $idTreinador, $idPlano, $d, $idSessao = 0) {
    if ($idSessao > 0) {
        $sessao = getSessaoPT($db, $idSessao);
        if (!$sessao || $sessao['tipo'] !== 'AVALIACAO' || (int) $sessao['idTreinador'] !== (int) $idTreinador) {
            return 'Marcação não encontrada.';
        }
        if ($sessao['estado'] !== 'CONFIRMADA') return 'Só se pode registar a avaliação de uma marcação confirmada.';
        if (!dataHoraJaComecou($sessao['data'], $sessao['horaInicio'])) return 'A avaliação marcada ainda não começou.';
        $idMembro = $sessao['idMembro'];
    }
    if (!membroExiste($db, $idMembro)) return 'Membro inválido.';
    if ((int) $idMembro === (int) $idTreinador) return 'Não pode registar uma avaliação a si próprio.';
    if (!getPlano($db, $idPlano, $idTreinador)) return 'Plano de treino inválido.';
    // Um plano tem de ter exercícios (multiplicidade 1..*) para ser atribuído
    if (count(getItensPlano($db, $idPlano)) === 0) return 'O plano escolhido ainda não tem exercícios.';

    $stmt = $db->prepare('
        INSERT INTO AvaliacaoFisica
            (data, peso, altura, percentagemGordura, perimetroCintura, perimetroPeito,
             perimetroBraco, perimetroCoxa, idMembro, idTreinador, idPlanoTreino, idSessao)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ');
    $stmt->execute(array(
        $d['data'], $d['peso'], $d['altura'], $d['gordura'], $d['cintura'],
        $d['peito'], $d['braco'], $d['coxa'], $idMembro, $idTreinador, $idPlano,
        $idSessao > 0 ? $idSessao : null
    ));
    if ($idSessao > 0) atualizarEstadoSessao($db, $idSessao, 'CONCLUIDA');
    return null;
}

// Índice de massa corporal (peso em kg, altura em metros)
function calcularImc($peso, $altura) {
    return $peso / ($altura * $altura);
}
