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
