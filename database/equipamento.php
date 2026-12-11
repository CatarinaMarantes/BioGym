<?php
// Funções de base de dados dos equipamentos (tabela Equipamento).

function getEquipamentos($db) {
    $stmt = $db->prepare('
        SELECT Equipamento.id, Equipamento.nome, Equipamento.estado, Equipamento.idSala, Sala.nome AS sala
        FROM Equipamento
        LEFT JOIN Sala ON Equipamento.idSala = Sala.id
        ORDER BY Equipamento.nome
    ');
    $stmt->execute();
    return $stmt->fetchAll();
}

// true se o equipamento existe
function equipamentoExiste($db, $idEquipamento) {
    $stmt = $db->prepare('SELECT 1 FROM Equipamento WHERE id = ?');
    $stmt->execute(array($idEquipamento));
    return $stmt->fetch() !== false;
}

// $idSala pode ser null (equipamento sem sala atribuída)
function criarEquipamento($db, $nome, $estado, $idSala) {
    if ($idSala !== null) {
        $stmt = $db->prepare('SELECT 1 FROM Sala WHERE id = ?');
        $stmt->execute(array($idSala));
        if (!$stmt->fetch()) return 'Sala inválida.';
    }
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

// Muda o nome, o estado e a sala de um equipamento. $idSala null = em armazém (sem sala).
// Devolve null se correu bem ou o texto do erro.
function editarEquipamento($db, $idEquipamento, $nome, $estado, $idSala) {
    if (!equipamentoExiste($db, $idEquipamento)) return 'Equipamento não encontrado.';
    if ($idSala !== null) {
        $stmt = $db->prepare('SELECT 1 FROM Sala WHERE id = ?');
        $stmt->execute(array($idSala));
        if (!$stmt->fetch()) return 'Sala inválida.';
    }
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
