<?php
// O treinador cria um plano de treino (vazio) e passa ao plano para lhe acrescentar exercícios
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/plano.php';

iniciarAction('TREINADOR'); // só por POST, com token CSRF e papel de treinador

$nome       = post('nome');
$objetivo   = post('objetivo');
$frequencia = postInt('frequenciaSemanal');
$duracao    = postInt('duracaoSemanas');

$erros = array();
if ($nome === '') $erros[] = 'O nome do plano é obrigatório.';
if ($objetivo === '') $erros[] = 'O objetivo do plano é obrigatório.';
if ($frequencia < 1 || $frequencia > 7) $erros[] = 'A frequência semanal deve estar entre 1 e 7.';
if ($duracao < 1) $erros[] = 'A duração deve ser de pelo menos 1 semana.';
terminarSeErros($erros, 'treinador_planos.php');

try {
    $db = getDatabaseConnection();
    $id = criarPlano($db, $_SESSION['id'], $nome, $objetivo, $frequencia, $duracao);
} catch (PDOException $e) {
    terminar('Não foi possível criar o plano.', '', 'treinador_planos.php');
}

terminar(null, 'Plano criado. Acrescente agora os exercícios.', 'treinador_planos.php?id=' . $id);
