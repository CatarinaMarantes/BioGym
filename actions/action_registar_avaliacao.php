<?php
// O treinador regista as medições de uma avaliação e escolhe um plano para o membro
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/avaliacao.php';

iniciarAction('TREINADOR');

$idAvaliacao = postInt('idAvaliacao');
$idPlano     = postInt('idPlano');
$peso        = (float) post('peso');
$altura      = (float) post('altura');
$destino     = 'treinador_avaliacoes.php?avaliacao=' . $idAvaliacao . '#registar';

$erros = array();
if ($peso < 20 || $peso > 400) $erros[] = 'Peso inválido (em kg, entre 20 e 400).';
if ($altura < 0.5 || $altura > 2.5) $erros[] = 'Altura inválida (em metros, por exemplo 1.78).';
terminarSeErros($erros, $destino);

try {
    $db = getDatabaseConnection();
    $erro = registarAvaliacao($db, $idAvaliacao, $_SESSION['id'], $idPlano, array(
        'peso'    => $peso,
        'altura'  => $altura,
        'gordura' => lerMedicao('gordura'),
        'cintura' => lerMedicao('cintura'),
        'peito'   => lerMedicao('peito'),
        'braco'   => lerMedicao('braco'),
        'coxa'    => lerMedicao('coxa')
    ));
} catch (PDOException $e) {
    // os CHECK da tabela recusam, por exemplo, perímetros negativos ou a zero
    $erro = 'Não foi possível registar a avaliação. Confirma as medições.';
}

if ($erro === null) $destino = 'treinador_avaliacoes.php';
terminar($erro, 'Avaliação física registada.', $destino);
