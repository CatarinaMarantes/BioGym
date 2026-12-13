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
    if (!$criar) atualizarEsquema($db);
    return $db;
}

// Bases de dados criadas antes do agendamento de avaliações físicas não têm SessaoPT.tipo nem
// AvaliacaoFisica.idSessao: acrescenta-as (sem apagar dados), para não ser preciso recriar o biogym.db.
function atualizarEsquema($db) {
    if (!temColuna($db, 'SessaoPT', 'tipo')) {
        $db->exec("ALTER TABLE SessaoPT ADD COLUMN tipo TEXT NOT NULL DEFAULT 'PT' CHECK (tipo IN ('PT', 'AVALIACAO'))");
    }
    if (!temColuna($db, 'AvaliacaoFisica', 'idSessao')) {
        $db->exec('ALTER TABLE AvaliacaoFisica ADD COLUMN idSessao INTEGER REFERENCES SessaoPT(id)');
        $db->exec('CREATE UNIQUE INDEX IF NOT EXISTS indiceAvaliacaoSessao ON AvaliacaoFisica(idSessao)');
    }
}

function temColuna($db, $tabela, $coluna) {
    foreach ($db->query('PRAGMA table_info(' . $tabela . ')') as $c) {
        if ($c['name'] === $coluna) return true;
    }
    return false;
}

// Primeiro valor da primeira linha de um resultado (por exemplo, o número dado por um COUNT(*)),
// ou null se a consulta não devolveu linhas. PDO::FETCH_NUM devolve a linha como um array
// indexado por números (0, 1, ...) em vez de pelos nomes das colunas.
function primeiroValor($stmt) {
    $linha = $stmt->fetch(PDO::FETCH_NUM);
    if ($linha === false) return null;
    return $linha[0];
}
