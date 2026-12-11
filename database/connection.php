<?php
// Abre e devolve a ligação à base de dados SQLite (como em database/connection.php das aulas práticas)
function getDatabaseConnection() {
    $path = __DIR__ . '/biogym.db';
    // Na primeira visita o ficheiro ainda não existe: nesse caso cria-se a base de dados
    $criar = !file_exists($path);

    $db = new PDO('sqlite:' . $path);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);           // os erros de SQL lançam uma PDOException
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);      // cada linha é um array associativo
    $db->exec('PRAGMA foreign_keys = ON');                                  // ativa as chaves estrangeiras (slides de SQL DDL)

    if ($criar) {
        // exec() corre um ou mais comandos SQL sem parâmetros: aqui, os scripts create.sql e populate.sql
        $db->exec(file_get_contents(__DIR__ . '/create.sql'));
        $db->exec(file_get_contents(__DIR__ . '/populate.sql'));
    }
    return $db;
}

// Primeiro valor da primeira linha de um resultado (por exemplo, o número dado por um COUNT(*)),
// ou null se a consulta não devolveu linhas. PDO::FETCH_NUM devolve a linha como um array
// indexado por números (0, 1, ...) em vez de pelos nomes das colunas.
function primeiroValor($stmt) {
    $linha = $stmt->fetch(PDO::FETCH_NUM);
    if ($linha === false) return null;
    return $linha[0];
}
