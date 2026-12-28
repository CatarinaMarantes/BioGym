<?php
// Funções de base de dados das modalidades (tabela Modalidade).

function getModalidades($db) {
    $stmt = $db->prepare('SELECT id, nome, ativa FROM Modalidade ORDER BY nome');
    $stmt->execute();
    return $stmt->fetchAll();
}

// Só as modalidades ativas, ou seja, as que o ginásio oferece neste momento
function getModalidadesAtivas($db) {
    $stmt = $db->prepare('SELECT id, nome, descricao FROM Modalidade WHERE ativa = 1 ORDER BY nome');
    $stmt->execute();
    return $stmt->fetchAll();
}

// Para a página de administração: cada modalidade com o número de aulas e de treinadores
// que a podem dar (certificação validada, ainda em funções e com a conta ativa).
// LEFT JOIN: as modalidades sem aulas ou sem treinadores também aparecem, com 0.
// DISTINCT: conta cada aula e cada treinador uma só vez.
function getModalidadesComTotais($db) {
    $stmt = $db->prepare('
        SELECT Modalidade.id, Modalidade.nome, Modalidade.descricao, Modalidade.ativa,
               COUNT(DISTINCT Aula.id) AS totalAulas,
               COUNT(DISTINCT Utilizador.id) AS totalTreinadores
        FROM Modalidade
        LEFT JOIN Aula ON Aula.idModalidade = Modalidade.id
        LEFT JOIN Certificacao ON Certificacao.idModalidade = Modalidade.id AND Certificacao.validada = 1
        LEFT JOIN Treinador ON Treinador.idUtilizador = Certificacao.idTreinador AND Treinador.emFuncoes = 1
        LEFT JOIN Utilizador ON Utilizador.id = Treinador.idUtilizador AND Utilizador.ativo = 1
        GROUP BY Modalidade.id
        ORDER BY Modalidade.nome
    ');
    $stmt->execute();
    return $stmt->fetchAll();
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

// Volta a oferecer uma modalidade desativada. As aulas canceladas ao desativar não voltam: é preciso criá-las de novo.
// Devolve null se correu bem ou o texto do erro.
function ativarModalidade($db, $id) {
    if (!getModalidade($db, $id)) return 'A modalidade não existe.';

    $stmt = $db->prepare('UPDATE Modalidade SET ativa = 1 WHERE id = ?');
    $stmt->execute(array($id));
    return null;
}