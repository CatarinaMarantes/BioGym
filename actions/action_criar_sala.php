<?php
// O administrador cria uma sala
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/sala.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

// Destino do redirecionamento após processar a ação.
$destino    = 'admin_espacos.php';
$nome       = post('nome');
$capacidade = postInt('capacidade');

// Valida os dados de entrada antes de aceder à base de dados.
$erros = array();
if ($nome === '') $erros[] = 'O nome da sala é obrigatório.';
if ($capacidade < 1) $erros[] = 'A capacidade deve ser pelo menos 1.';

// Se houver erros de validação, guarda-os na sessão e redireciona logo para $destino.
terminarSeErros($erros, 'admin_espacos.php?nova_sala=1');

try {
    // Abre a ligação à base de dados e cria a sala com o nome e capacidade indicados.
    $db = getDatabaseConnection();
    $erro = criarSala($db, $nome, $capacidade);
} catch (PDOException $e) {
    $erro = 'Não foi possível criar a sala.';
}

terminar($erro, 'Sala criada.', $erro === null ? $destino : 'admin_espacos.php?nova_sala=1');
