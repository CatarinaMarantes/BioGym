<?php
// O treinador remove um exercício de um plano seu
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/plano.php';

iniciarAction('TREINADOR'); // só por POST, com token CSRF e papel de treinador

$idPlano = postInt('idPlano');
$destino = 'treinador_planos.php?id=' . $idPlano;

try {
    $db = getDatabaseConnection();
    $erro = removerItemPlano($db, $_SESSION['id'], $idPlano, postInt('idItem'));
} catch (PDOException $e) {
    $erro = 'Não foi possível remover o exercício.';
}

terminar($erro, 'Exercício removido.', $destino);
