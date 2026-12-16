<?php
// Funções de base de dados das salas (tabela Sala).

// Devolve todas as salas ordenadas alfabeticamente, com o total de equipamentos associados a cada uma.
function getSalas($db) {
    // LEFT JOIN mantém salas sem equipamentos (totalEquipamentos = 0); GROUP BY Sala.id agrega por sala.
    $stmt = $db->prepare('
        SELECT Sala.id, Sala.nome, Sala.capacidade, COUNT(Equipamento.id) AS totalEquipamentos
        FROM Sala
        LEFT JOIN Equipamento ON Equipamento.idSala = Sala.id
        GROUP BY Sala.id
        ORDER BY Sala.nome
    ');
    $stmt->execute();
    return $stmt->fetchAll();
}

// Obtém os dados de uma sala pelo ID (ou false se não existir).
function getSala($db, $idSala) {
    $stmt = $db->prepare('SELECT * FROM Sala WHERE id = ?');
    $stmt->execute(array($idSala));
    return $stmt->fetch();
}

// Cria uma sala garantindo nome único; devolve null se correu bem ou a mensagem de erro.
function criarSala($db, $nome, $capacidade) {
    // Impede duplicação de nomes de salas.
    $stmt = $db->prepare('SELECT 1 FROM Sala WHERE nome = ?');
    $stmt->execute(array($nome));
    if ($stmt->fetch()) return 'Já existe uma sala com esse nome.';

    $stmt = $db->prepare('INSERT INTO Sala (nome, capacidade) VALUES (?, ?)');
    $stmt->execute(array($nome, $capacidade));
    return null;
}

// Atualiza nome e capacidade de uma sala existente; devolve null se correu bem ou o texto do erro.
function editarSala($db, $idSala, $nome, $capacidade) {
    // Garante que a sala existe antes de validar ou atualizar
    if (!getSala($db, $idSala)) return 'A sala não existe.';
// Impede que outra sala (id <> ?) já use o mesmo nome.
    $stmt = $db->prepare('SELECT 1 FROM Sala WHERE nome = ? AND id <> ?');
    $stmt->execute(array($nome, $idSala));
    if ($stmt->fetch()) return 'Já existe uma sala com esse nome.';

    // Não deixar baixar a capacidade abaixo da lotação das aulas futuras (regra do validarAula)
    $stmt = $db->prepare('SELECT MAX(lotacao) AS maximo FROM Aula WHERE idSala = ? AND cancelada = 0 AND data >= ?');
    $stmt->execute(array($idSala, date('Y-m-d')));
    $maxLotacao = (int) $stmt->fetch()['maximo'];
    if ($capacidade < $maxLotacao) {
        return 'Há aulas futuras nesta sala com ' . $maxLotacao . ' lugares: a capacidade não pode ser inferior.';
    }

    $stmt = $db->prepare('UPDATE Sala SET nome = ?, capacidade = ? WHERE id = ?');
    $stmt->execute(array($nome, $capacidade, $idSala));
    return null;
}

// Apaga uma sala. Só é possível se nunca teve aulas e se já não tem equipamentos: as aulas
// (mesmo as antigas) e os equipamentos apontam para a sala (chaves estrangeiras Aula.idSala
// e Equipamento.idSala). Os equipamentos têm de ser mudados de sala ou apagados primeiro.
function apagarSala($db, $idSala) {
    if (!getSala($db, $idSala)) return 'A sala não existe.';

    $stmt = $db->prepare('SELECT 1 FROM Aula WHERE idSala = ?');
    $stmt->execute(array($idSala));
    if ($stmt->fetch()) return 'Não é possível apagar uma sala que já tem aulas.';

    $stmt = $db->prepare('SELECT 1 FROM Equipamento WHERE idSala = ?');
    $stmt->execute(array($idSala));
    if ($stmt->fetch()) return 'Não é possível apagar uma sala com equipamentos: muda-os de sala ou apaga-os primeiro.';

    $stmt = $db->prepare('DELETE FROM Sala WHERE id = ?');
    $stmt->execute(array($idSala));
    return null;
}
