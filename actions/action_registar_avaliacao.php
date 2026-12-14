<?php
// O treinador regista as medições de uma avaliação física marcada (e já confirmada)
// e atribui um plano de treino ao membro; a avaliação passa a REALIZADA
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/avaliacao.php';

iniciarAction('TREINADOR'); // só por POST, com token CSRF e papel de treinador

$idAvaliacao = postInt('idAvaliacao');
$idPlano     = postInt('idPlano');
$peso        = lerNumero(post('peso'));
$altura      = lerNumero(post('altura'));

// Quando há erros, volta ao formulário da mesma marcação
$destino = 'treinador_avaliacoes.php?avaliacao=' . $idAvaliacao . '#registar';

$erros = array();
if ($idAvaliacao === 0) $erros[] = 'Escolha uma avaliação marcada.';
if ($idPlano === 0) $erros[] = 'Escolha um plano de treino.';
if ($peso === null || $peso < 20 || $peso > 400) $erros[] = 'Peso inválido (em kg, entre 20 e 400).';
if ($altura === null || $altura < 0.5 || $altura > 2.5) $erros[] = 'Altura inválida (em metros, por exemplo 1.78).';

// Medições opcionais (vazio = não medida); lerMedicao acrescenta um erro a $erros se forem inválidas
$gordura = lerMedicao('gordura', 'Percentagem de gordura', 100, $erros);
$cintura = lerMedicao('cintura', 'Perímetro da cintura', 300, $erros);
$peito   = lerMedicao('peito', 'Perímetro do peito', 300, $erros);
$braco   = lerMedicao('braco', 'Perímetro do braço', 100, $erros);
$coxa    = lerMedicao('coxa', 'Perímetro da coxa', 200, $erros);
terminarSeErros($erros, $destino);

try {
    $db = getDatabaseConnection();
    $erro = registarAvaliacao($db, $idAvaliacao, $_SESSION['id'], $idPlano, array(
        'peso' => $peso, 'altura' => $altura, 'gordura' => $gordura,
        'cintura' => $cintura, 'peito' => $peito, 'braco' => $braco, 'coxa' => $coxa
    ));
} catch (PDOException $e) {
    $erro = 'Não foi possível registar a avaliação.';
}

terminar($erro, 'Avaliação física registada.', $erro === null ? 'treinador_avaliacoes.php' : $destino);
