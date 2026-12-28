<?php
// O treinador regista as medições de uma avaliação e escolhe um plano para o membro
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/avaliacao.php';

iniciarAction('TREINADOR');

$idAvaliacao = postInt('idAvaliacao');
$idPlano     = postInt('idPlano');
$peso        = lerNumero(post('peso'));
$altura      = lerNumero(post('altura'));
$destino     = 'treinador_avaliacoes.php?avaliacao=' . $idAvaliacao . '#registar';

$erros = array();
if ($peso === null || $peso < 20 || $peso > 400) $erros[] = 'Peso inválido (em kg, entre 20 e 400).';
if ($altura === null || $altura < 0.5 || $altura > 2.5) $erros[] = 'Altura inválida (em metros, por exemplo 1.78).';

// Medições opcionais: null = não medida, false = valor inválido (ver lerMedicao em includes/validacao.php)
$gordura = lerMedicao('gordura', 100);
$cintura = lerMedicao('cintura', 300);
$peito   = lerMedicao('peito', 300);
$braco   = lerMedicao('braco', 100);
$coxa    = lerMedicao('coxa', 200);
if ($gordura === false) $erros[] = 'Percentagem de gordura inválida.';
if ($cintura === false) $erros[] = 'Perímetro da cintura inválido.';
if ($peito === false)   $erros[] = 'Perímetro do peito inválido.';
if ($braco === false)   $erros[] = 'Perímetro do braço inválido.';
if ($coxa === false)    $erros[] = 'Perímetro da coxa inválido.';
terminarSeErros($erros, $destino);

try {
    $db = getDatabaseConnection();
    $erro = registarAvaliacao($db, $idAvaliacao, $_SESSION['id'], $idPlano, array(
        'peso'    => $peso,
        'altura'  => $altura,
        'gordura' => $gordura,
        'cintura' => $cintura,
        'peito'   => $peito,
        'braco'   => $braco,
        'coxa'    => $coxa
    ));
} catch (PDOException $e) {
    $erro = 'Não foi possível registar a avaliação.';
}

if ($erro === null) $destino = 'treinador_avaliacoes.php';
terminar($erro, 'Avaliação física registada.', $destino);
