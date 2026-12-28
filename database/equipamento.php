<?php
// Funções de base de dados dos equipamentos (tabela Equipamento).
require_once __DIR__ . '/sala.php'; // getSala

// Lista de equipamentos. Os filtros são opcionais: $estado ('' = todos) e $idSala (0 = todas).
function getEquipamentos($db, $estado = '', $idSala = 0) {
    $sql = '
        SELECT Equipamento.id, Equipamento.nome, Equipamento.estado, Equipamento.idSala, Sala.nome AS sala
        FROM Equipamento
        JOIN Sala ON Equipamento.idSala = Sala.id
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

// Acrescenta um equipamento numa sala; devolve null se correu bem ou o texto do erro.
function criarEquipamento($db, $nome, $estado, $idSala) {
    if (!getSala($db, $idSala)) return 'Sala inválida.';
    $stmt = $db->prepare('INSERT INTO Equipamento (nome, estado, idSala) VALUES (?, ?, ?)');
    $stmt->execute(array($nome, $estado, $idSala));
    return null;
}

// Um equipamento pelo id (ou false se não existir)
function getEquipamento($db, $idEquipamento) {
    $stmt = $db->prepare('SELECT * FROM Equipamento WHERE id = ?');
    $stmt->execute(array($idEquipamento));
    return $stmt->fetch();
}

// Muda o nome, o estado e a sala de um equipamento.
// Devolve null se correu bem ou o texto do erro.
function editarEquipamento($db, $idEquipamento, $nome, $estado, $idSala) {
    if (!getEquipamento($db, $idEquipamento)) return 'Equipamento não encontrado.';
    if (!getSala($db, $idSala)) return 'Sala inválida.';
    $stmt = $db->prepare('UPDATE Equipamento SET nome = ?, estado = ?, idSala = ? WHERE id = ?');
    $stmt->execute(array($nome, $estado, $idSala, $idEquipamento));
    return null;
}

// Apaga um equipamento. Nenhuma tabela aponta para Equipamento (não há chaves estrangeiras
// para ele), por isso pode ser apagado sem deixar registos sem correspondência.
function apagarEquipamento($db, $idEquipamento) {
    if (!getEquipamento($db, $idEquipamento)) return 'Equipamento não encontrado.';
    $stmt = $db->prepare('DELETE FROM Equipamento WHERE id = ?');
    $stmt->execute(array($idEquipamento));
    return null;
}
