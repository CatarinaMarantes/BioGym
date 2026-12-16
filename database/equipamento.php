<?php
// Funções de base de dados dos equipamentos (tabela Equipamento).

// Lista de equipamentos. Os filtros são opcionais: $estado ('' = todos) e $idSala (0 = todas).
function getEquipamentos($db, $estado = '', $idSala = 0) {
    $sql = '
        SELECT Equipamento.id, Equipamento.nome, Equipamento.estado, Equipamento.idSala, Sala.nome AS sala
        FROM Equipamento
        LEFT JOIN Sala ON Equipamento.idSala = Sala.id
        WHERE 1 = 1';
    $params = array();
    if ($estado !== '') {
        $sql .= ' AND Equipamento.estado = ?';
        $params[] = $estado;
    }
    if ($idSala > 0) {
        $sql .= ' AND Equipamento.idSala = ?';
        $params[] = $idSala;
    }
    $sql .= ' ORDER BY Equipamento.nome';
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// true se o equipamento existe
function equipamentoExiste($db, $idEquipamento) {
    $stmt = $db->prepare('SELECT 1 FROM Equipamento WHERE id = ?');
    $stmt->execute(array($idEquipamento));
    return $stmt->fetch() !== false;
}

// Acrescenta um equipamento numa sala; devolve null se correu bem ou o texto do erro.
function criarEquipamento($db, $nome, $estado, $idSala) {
    $stmt = $db->prepare('SELECT 1 FROM Sala WHERE id = ?');
    $stmt->execute(array($idSala));
    if (!$stmt->fetch()) return 'Sala inválida.';
    $stmt = $db->prepare('INSERT INTO Equipamento (nome, estado, idSala) VALUES (?, ?, ?)');
    $stmt->execute(array($nome, $estado, $idSala));
    return null;
}

// Um equipamento pelo id (para o formulário de edição)
function getEquipamento($db, $idEquipamento) {
    $stmt = $db->prepare('SELECT * FROM Equipamento WHERE id = ?');
    $stmt->execute(array($idEquipamento));
    return $stmt->fetch();
}

// Muda o nome, o estado e a sala de um equipamento.
// Devolve null se correu bem ou o texto do erro.
function editarEquipamento($db, $idEquipamento, $nome, $estado, $idSala) {
    if (!equipamentoExiste($db, $idEquipamento)) return 'Equipamento não encontrado.';
    $stmt = $db->prepare('SELECT 1 FROM Sala WHERE id = ?');
    $stmt->execute(array($idSala));
    if (!$stmt->fetch()) return 'Sala inválida.';
    $stmt = $db->prepare('UPDATE Equipamento SET nome = ?, estado = ?, idSala = ? WHERE id = ?');
    $stmt->execute(array($nome, $estado, $idSala, $idEquipamento));
    return null;
}

// Apaga um equipamento. Nenhuma tabela aponta para Equipamento (não há chaves estrangeiras
// para ele), por isso pode ser apagado sem deixar registos sem correspondência.
function apagarEquipamento($db, $idEquipamento) {
    if (!equipamentoExiste($db, $idEquipamento)) return 'Equipamento não encontrado.';
    $stmt = $db->prepare('DELETE FROM Equipamento WHERE id = ?');
    $stmt->execute(array($idEquipamento));
    return null;
}
