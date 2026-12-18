<?php
// O treinador acrescenta um exercício no fim de um plano seu
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/plano.php';

iniciarAction('TREINADOR'); // só por POST, com token CSRF e papel de treinador

$idPlano    = postInt('idPlano');
$exercicio  = post('exercicio');
$series     = postInt('series');
$repeticoes = postInt('repeticoes');
$destino    = 'treinador_planos.php?id=' . $idPlano;

$erros = array();
if ($exercicio === '') $erros[] = 'O nome do exercício é obrigatório.';
if ($series < 1) $erros[] = 'As séries devem ser pelo menos 1.';
if ($repeticoes < 1) $erros[] = 'As repetições devem ser pelo menos 1.';
terminarSeErros($erros, $destino);

try {
    $db = getDatabaseConnection();
    $erro = adicionarItemPlano($db, $_SESSION['id'], $idPlano, $exercicio, $series, $repeticoes);
} catch (PDOException $e) {
    $erro = 'Não foi possível acrescentar o exercício.';
}

terminar($erro, 'Exercício adicionado.', $destino);
