<?php
// Planos de treino e os seus exercícios (tabelas PlanoTreino e ItemPlano)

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

// Usada nas páginas do membro
function getPlano($db, $idPlano) {
    $stmt = $db->prepare('SELECT * FROM PlanoTreino WHERE id = ?');
    $stmt->execute(array($idPlano));
    return $stmt->fetch();
}

// Só devolve o plano se for deste treinador, para ninguém mexer nos planos dos outros
function getPlanoDoTreinador($db, $idPlano, $idTreinador) {
    $stmt = $db->prepare('SELECT * FROM PlanoTreino WHERE id = ? AND idTreinador = ?');
    $stmt->execute(array($idPlano, $idTreinador));
    return $stmt->fetch();
}

// O plano começa sem exercícios. Devolve o id para abrir logo a página dele.
function criarPlano($db, $idTreinador, $nome, $objetivo, $frequencia, $duracao) {
    $stmt = $db->prepare('INSERT INTO PlanoTreino (nome, objetivo, frequenciaSemanal, duracaoSemanas, idTreinador) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute(array($nome, $objetivo, $frequencia, $duracao, $idTreinador));
    return $db->lastInsertId();
}

function editarPlano($db, $idTreinador, $idPlano, $nome, $objetivo, $frequencia, $duracao) {
    if (!getPlanoDoTreinador($db, $idPlano, $idTreinador)) return 'O plano não existe.';
    $stmt = $db->prepare('UPDATE PlanoTreino SET nome = ?, objetivo = ?, frequenciaSemanal = ?, duracaoSemanas = ? WHERE id = ?');
    $stmt->execute(array($nome, $objetivo, $frequencia, $duracao, $idPlano));
    return null;
}

function getItensPlano($db, $idPlano) {
    $stmt = $db->prepare('SELECT * FROM ItemPlano WHERE idPlanoTreino = ? ORDER BY ordem');
    $stmt->execute(array($idPlano));
    return $stmt->fetchAll();
}

// O exercício novo fica no fim do plano
function adicionarItemPlano($db, $idTreinador, $idPlano, $exercicio, $series, $repeticoes) {
    if (!getPlanoDoTreinador($db, $idPlano, $idTreinador)) return 'O plano não existe.';

    // se ainda não há exercícios, MAX dá NULL, que passa a 0
    $stmt = $db->prepare('SELECT MAX(ordem) AS ultima FROM ItemPlano WHERE idPlanoTreino = ?');
    $stmt->execute(array($idPlano));
    $ordem = (int) $stmt->fetch()['ultima'] + 1;

    $stmt = $db->prepare('INSERT INTO ItemPlano (idPlanoTreino, ordem, exercicio, series, repeticoes) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute(array($idPlano, $ordem, $exercicio, $series, $repeticoes));
    return null;
}

function editarItemPlano($db, $idTreinador, $idPlano, $idItem, $exercicio, $series, $repeticoes) {
    if (!getPlanoDoTreinador($db, $idPlano, $idTreinador)) return 'O plano não existe.';
    $stmt = $db->prepare('UPDATE ItemPlano SET exercicio = ?, series = ?, repeticoes = ? WHERE id = ? AND idPlanoTreino = ?');
    $stmt->execute(array($exercicio, $series, $repeticoes, $idItem, $idPlano));
    return null;
}

// Tira um exercício do plano. O último não se pode tirar, porque um plano tem de ter exercícios.
function removerItemPlano($db, $idTreinador, $idPlano, $idItem) {
    if (!getPlanoDoTreinador($db, $idPlano, $idTreinador)) return 'O plano não existe.';
    if (count(getItensPlano($db, $idPlano)) === 1) return 'O plano tem de ficar com pelo menos um exercício.';
    $stmt = $db->prepare('DELETE FROM ItemPlano WHERE id = ? AND idPlanoTreino = ?');
    $stmt->execute(array($idItem, $idPlano));
    return null;
}
