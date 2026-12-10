<?php
// Abre e devolve a ligação à base de dados SQLite (reutilizada no mesmo pedido)
function getDatabaseConnection() {
    static $db = null; // guarda a ligação entre chamadas no mesmo pedido HTTP
    if ($db !== null) return $db; // se já existir uma ligação aberta, devolve-a logo

    $db = new PDO('sqlite:' . __DIR__ . '/biogym.db'); // abre o ficheiro SQLite biogym.db na mesma pasta
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // lança exceções se houver algum erro de SQL
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); // devolve resultados como arrays associativos
    $db->setAttribute(PDO::ATTR_TIMEOUT, 5); // espera até 5 segundos se o ficheiro estiver bloqueado
    $db->exec('PRAGMA foreign_keys = ON'); // ativa as chaves estrangeiras nesta ligação
    return $db; // devolve o objeto PDO pronto a usar
}

// Executa $funcao dentro de uma transação com bloqueio imediato de escrita
function emTransacao($db, $funcao) {
    $db->exec('BEGIN IMMEDIATE'); // inicia a transação e bloqueia escritas simultâneas
    try {
        $erro = $funcao(); // executa a operação recebida e guarda eventual erro
        $db->exec($erro === null ? 'COMMIT' : 'ROLLBACK'); // confirma se não houve erro (null), senão desfaz tudo
        return $erro; // devolve null (sucesso) ou a mensagem de erro
    } catch (Exception $e) {
        $db->exec('ROLLBACK'); // desfaz as alterações se ocorrer uma exceção
        throw $e; // volta a lançar a exceção para não esconder o erro
    }
}
