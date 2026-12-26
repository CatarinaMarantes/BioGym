<?php
// Funções de base de dados das modalidades (tabela Modalidade).

function getModalidades($db) {
    $stmt = $db->prepare('SELECT id, nome, ativa FROM Modalidade ORDER BY nome');
    $stmt->execute();
    return $stmt->fetchAll();
}

// Para a página de administração: cada modalidade com o número de aulas
// e de treinadores com certificação validada
function getModalidadesComTotais($db) {
    // Cada subconsulta conta, por modalidade, as aulas e os treinadores com certificação validada
    $stmt = $db->prepare('
        SELECT Modalidade.id, Modalidade.nome, Modalidade.descricao, Modalidade.ativa,
               Aulas.totalAulas, Treinadores.totalTreinadores
        FROM Modalidade
        LEFT JOIN (
            SELECT idModalidade, COUNT(*) AS totalAulas FROM Aula GROUP BY idModalidade
        ) AS Aulas ON Aulas.idModalidade = Modalidade.id
        LEFT JOIN (
            SELECT idModalidade, COUNT(DISTINCT idTreinador) AS totalTreinadores
            FROM Certificacao WHERE validada = 1 GROUP BY idModalidade
        ) AS Treinadores ON Treinadores.idModalidade = Modalidade.id
        ORDER BY Modalidade.nome
    ');
    $stmt->execute();
    $modalidades = $stmt->fetchAll();

    // Sem aulas ou sem treinadores, o LEFT JOIN dá NULL: passa a 0
    foreach ($modalidades as $i => $m) {
        if ($m['totalAulas'] === null) $modalidades[$i]['totalAulas'] = 0;
        if ($m['totalTreinadores'] === null) $modalidades[$i]['totalTreinadores'] = 0;
    }
    return $modalidades;
}

function getModalidade($db, $id) {
    $stmt = $db->prepare('SELECT * FROM Modalidade WHERE id = ?');
    $stmt->execute(array($id));
    return $stmt->fetch();
}

// Devolve null se correu bem ou o texto do erro
function criarModalidade($db, $nome, $descricao) {
    $stmt = $db->prepare('SELECT 1 FROM Modalidade WHERE nome = ?');
    $stmt->execute(array($nome));
    if ($stmt->fetch()) return 'Já existe uma modalidade com esse nome.';

    $stmt = $db->prepare('INSERT INTO Modalidade (nome, descricao) VALUES (?, ?)');
    $stmt->execute(array($nome, $descricao === '' ? null : $descricao));
    return null;
}

// true se a modalidade já tem aulas ou certificações (mesmo antigas, canceladas ou por validar)
function modalidadeEmUso($db, $id) {
    $stmt = $db->prepare('
        SELECT 1 FROM Aula WHERE idModalidade = ?
        UNION
        SELECT 1 FROM Certificacao WHERE idModalidade = ?
    ');
    $stmt->execute(array($id, $id));
    return $stmt->fetch() !== false;
}

function editarModalidade($db, $id, $nome, $descricao) {
    $modalidade = getModalidade($db, $id);
    if (!$modalidade) return 'A modalidade não existe.';

    // Mudar o nome de uma modalidade em uso mudaria o significado das aulas e das certificações
    // que já existem (ex.: Boxe -> Karaté deixaria um treinador de boxe a dar aulas de karaté).
    // Nesse caso só a descrição pode mudar.
    if ($nome !== $modalidade['nome'] && modalidadeEmUso($db, $id)) {
        return 'Esta modalidade já tem aulas ou certificações: só podes mudar a descrição.';
    }

    $stmt = $db->prepare('SELECT 1 FROM Modalidade WHERE nome = ? AND id <> ?');
    $stmt->execute(array($nome, $id));
    if ($stmt->fetch()) return 'Já existe uma modalidade com esse nome.';

    $stmt = $db->prepare('UPDATE Modalidade SET nome = ?, descricao = ? WHERE id = ?');
    $stmt->execute(array($nome, $descricao === '' ? null : $descricao, $id));
    return null;
}

// Só as modalidades ativas, ou seja, as que o ginásio oferece neste momento
function getModalidadesAtivas($db) {
    $stmt = $db->prepare('SELECT id, nome, descricao FROM Modalidade WHERE ativa = 1 ORDER BY nome');
    $stmt->execute();
    return $stmt->fetchAll();
}

// Desativa uma modalidade que o ginásio deixou de oferecer. As aulas futuras sem inscritos são canceladas;
// as que têm inscritos mantêm-se, tal como as aulas passadas e as certificações.
// Devolve null se correu bem ou o texto do erro.
function desativarModalidade($db, $id) {
    if (!getModalidade($db, $id)) return 'A modalidade não existe.';

    $stmt = $db->prepare('UPDATE Modalidade SET ativa = 0 WHERE id = ?');
    $stmt->execute(array($id));

    $hoje = date('Y-m-d');
    $stmt = $db->prepare("
        UPDATE Aula SET cancelada = 1
        WHERE idModalidade = ? AND (data > ? OR (data = ? AND horaInicio > ?))
          AND id NOT IN (SELECT idAula FROM Inscricao WHERE estado = 'ATIVA')
    ");
    $stmt->execute(array($id, $hoje, $hoje, date('H:i')));
    return null;
}

// Volta a oferecer uma modalidade desativada. Devolve null se correu bem ou o texto do erro.
function ativarModalidade($db, $id) {
    if (!getModalidade($db, $id)) return 'A modalidade não existe.';

    $stmt = $db->prepare('UPDATE Modalidade SET ativa = 1 WHERE id = ?');
    $stmt->execute(array($id));
    return null;
}