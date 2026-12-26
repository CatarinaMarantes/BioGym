<?php
// Funções de base de dados das certificações dos treinadores (tabela Certificacao).

function getCertificacoesTreinador($db, $idTreinador) {
    $stmt = $db->prepare('
        SELECT Certificacao.*, Modalidade.nome AS modalidade
        FROM Certificacao
        JOIN Modalidade ON Certificacao.idModalidade = Modalidade.id
        WHERE Certificacao.idTreinador = ?
        ORDER BY Modalidade.nome
    ');
    $stmt->execute(array($idTreinador));
    return $stmt->fetchAll();
}

// Só as certificações validadas de um treinador (para a ficha no admin e a página pública
// dos treinadores). Uma certificação nova só aparece aqui depois de o administrador a validar.
function getCertificacoesValidadasTreinador($db, $idTreinador) {
    $stmt = $db->prepare('
        SELECT Certificacao.*, Modalidade.nome AS modalidade
        FROM Certificacao
        JOIN Modalidade ON Certificacao.idModalidade = Modalidade.id
        WHERE Certificacao.idTreinador = ? AND Certificacao.validada = 1
        ORDER BY Modalidade.nome
    ');
    $stmt->execute(array($idTreinador));
    return $stmt->fetchAll();
}

// Regista uma certificação nova. Fica por validar até a administração a aprovar.
function criarCertificacao($db, $idTreinador, $idModalidade, $nome, $entidade, $dataObtencao) {
    $stmt = $db->prepare('SELECT 1 FROM Modalidade WHERE id = ? AND ativa = 1');
    $stmt->execute(array($idModalidade));
    if (!$stmt->fetch()) return 'Modalidade inválida.';

    $stmt = $db->prepare('
        INSERT INTO Certificacao (idTreinador, idModalidade, nome, entidadeEmissora, dataObtencao, validada)
        VALUES (?, ?, ?, ?, ?, 0)
    ');
    $stmt->execute(array($idTreinador, $idModalidade, $nome, $entidade, $dataObtencao));
    return null;
}

function getCertificacoesPendentes($db) {
    $stmt = $db->prepare('
        SELECT Certificacao.*, Modalidade.nome AS modalidade, Utilizador.nome AS treinador
        FROM Certificacao
        JOIN Modalidade ON Certificacao.idModalidade = Modalidade.id
        JOIN Utilizador ON Certificacao.idTreinador = Utilizador.id
        WHERE Certificacao.validada = 0
        ORDER BY Certificacao.dataObtencao
    ');
    $stmt->execute();
    return $stmt->fetchAll();
}

// Certificações já validadas, para o administrador ver quem está certificado em cada modalidade.
// Com $idModalidade > 0 mostra só as dessa modalidade; com 0 mostra todas.
function getCertificacoesValidadas($db, $idModalidade) {
    $sql = '
        SELECT Certificacao.*, Modalidade.nome AS modalidade, Utilizador.nome AS treinador
        FROM Certificacao
        JOIN Modalidade ON Certificacao.idModalidade = Modalidade.id
        JOIN Utilizador ON Certificacao.idTreinador = Utilizador.id
        WHERE Certificacao.validada = 1';
    $params = array();
    if ($idModalidade > 0) {
        $sql .= ' AND Certificacao.idModalidade = ?';
        $params[] = $idModalidade;
    }
    $sql .= ' ORDER BY Modalidade.nome, Utilizador.nome';
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// true se existe uma certificação com este id ainda por validar
function certificacaoPorValidar($db, $idCertificacao) {
    $stmt = $db->prepare('SELECT 1 FROM Certificacao WHERE id = ? AND validada = 0');
    $stmt->execute(array($idCertificacao));
    return $stmt->fetch() !== false;
}

function validarCertificacao($db, $idCertificacao) {
    if (!certificacaoPorValidar($db, $idCertificacao)) return 'Certificação não encontrada ou já validada.';
    $stmt = $db->prepare('UPDATE Certificacao SET validada = 1, dataValidacao = ? WHERE id = ?');
    $stmt->execute(array(date('Y-m-d'), $idCertificacao));
    return null;
}

// Rejeitar = apagar uma certificação ainda por validar
function rejeitarCertificacao($db, $idCertificacao) {
    if (!certificacaoPorValidar($db, $idCertificacao)) return 'Certificação não encontrada ou já validada.';
    $stmt = $db->prepare('DELETE FROM Certificacao WHERE id = ?');
    $stmt->execute(array($idCertificacao));
    return null;
}
