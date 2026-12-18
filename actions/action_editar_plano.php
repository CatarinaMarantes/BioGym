<?php
// O treinador muda o nome, o objetivo, a frequência ou a duração de um plano seu
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/plano.php';

iniciarAction('TREINADOR'); // só por POST, com token CSRF e papel de treinador

$idPlano    = postInt('idPlano');
$nome       = post('nome');
$objetivo   = post('objetivo');
$frequencia = postInt('frequenciaSemanal');
$duracao    = postInt('duracaoSemanas');
$destino    = 'treinador_planos.php?id=' . $idPlano;

$erros = array();
if ($nome === '') $erros[] = 'O nome do plano é obrigatório.';
if ($objetivo === '') $erros[] = 'O objetivo do plano é obrigatório.';
if ($frequencia < 1 || $frequencia > 7) $erros[] = 'A frequência semanal deve estar entre 1 e 7.';
if ($duracao < 1) $erros[] = 'A duração deve ser de pelo menos 1 semana.';
terminarSeErros($erros, $destino . '&editar_plano=1');

try {
    $db = getDatabaseConnection();
    $erro = editarPlano($db, $_SESSION['id'], $idPlano, $nome, $objetivo, $frequencia, $duracao);
} catch (PDOException $e) {
    $erro = 'Não foi possível guardar o plano.';
}

terminar($erro, 'Plano atualizado.', $destino);
