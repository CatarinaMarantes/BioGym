<?php
// Funções de base de dados dos planos de treino e dos seus exercícios (tabelas PlanoTreino e ItemPlano).
// Cada plano pertence ao treinador que o criou: só esse treinador o vê e o edita.

function getPlanos($db, $idTreinador) {
    $stmt = $db->prepare('
        SELECT PlanoTreino.id, PlanoTreino.nome, PlanoTreino.objetivo,
               PlanoTreino.frequenciaSemanal, PlanoTreino.duracaoSemanas,
               COUNT(ItemPlano.id) AS totalExercicios
        FROM PlanoTreino
        LEFT JOIN ItemPlano ON ItemPlano.idPlanoTreino = PlanoTreino.id
        WHERE PlanoTreino.idTreinador = ?
        GROUP BY PlanoTreino.id
        ORDER BY PlanoTreino.nome
    ');
    $stmt->execute(array($idTreinador));
    return $stmt->fetchAll();
}

// $idTreinador (opcional): devolve o plano só se for desse treinador
function getPlano($db, $idPlano, $idTreinador = null) {
    $stmt = $db->prepare('SELECT * FROM PlanoTreino WHERE id = ?');
    $stmt->execute(array($idPlano));
    $plano = $stmt->fetch();
    if ($plano && $idTreinador !== null && (int) $plano['idTreinador'] !== (int) $idTreinador) return false;
    return $plano;
}

function getItensPlano($db, $idPlano) {
    $stmt = $db->prepare('SELECT * FROM ItemPlano WHERE idPlanoTreino = ? ORDER BY ordem');
    $stmt->execute(array($idPlano));
    return $stmt->fetchAll();
}

function criarPlano($db, $idTreinador, $nome, $objetivo, $frequencia, $duracao) {
    $stmt = $db->prepare('INSERT INTO PlanoTreino (nome, objetivo, frequenciaSemanal, duracaoSemanas, idTreinador) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute(array($nome, $objetivo, $frequencia, $duracao, $idTreinador));
    return $db->lastInsertId();
}

// Acrescenta um exercício no fim de um plano do treinador
function adicionarItemPlano($db, $idTreinador, $idPlano, $exercicio, $series, $repeticoes) {
    if (!getPlano($db, $idPlano, $idTreinador)) return 'O plano não existe.';

    // O novo exercício fica a seguir ao último (MAX é NULL se o plano ainda não tem exercícios)
    $stmt = $db->prepare('SELECT MAX(ordem) FROM ItemPlano WHERE idPlanoTreino = ?');
    $stmt->execute(array($idPlano));
    $ordem = (int) primeiroValor($stmt) + 1;

    $stmt = $db->prepare('INSERT INTO ItemPlano (idPlanoTreino, ordem, exercicio, series, repeticoes) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute(array($idPlano, $ordem, $exercicio, $series, $repeticoes));
    return null;
}
