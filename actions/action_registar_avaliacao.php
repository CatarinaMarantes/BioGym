<?php
// O treinador regista uma avaliação física de um membro e atribui-lhe um plano de treino
// (a partir de uma marcação confirmada, ou diretamente, escolhendo o membro)
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/avaliacao.php';

iniciarAction('TREINADOR'); // só por POST, com token CSRF e papel de treinador

$destino  = 'treinador_avaliacoes.php';
$idSessao = postInt('idSessao'); // 0 se a avaliação não vem de uma marcação
$idMembro = postInt('idMembro');
$idPlano  = postInt('idPlano');
$data     = post('data');
$peso     = lerNumero(post('peso'));
$altura   = lerNumero(post('altura'));

// Se vem de uma marcação, volta ao mesmo formulário quando há erros; o membro é o da marcação
$erros = array();
if ($idSessao > 0) $destino .= '?sessao=' . $idSessao . '#registar';
if ($idMembro === 0 && $idSessao === 0) $erros[] = 'Escolha um membro.';
if ($idPlano === 0) $erros[] = 'Escolha um plano de treino.';
if (!dataValida($data) || $data > date('Y-m-d')) $erros[] = 'A data da avaliação é inválida (não pode ser futura).';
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
    $erro = criarAvaliacao($db, $idMembro, $_SESSION['id'], $idPlano, array(
        'data' => $data, 'peso' => $peso, 'altura' => $altura, 'gordura' => $gordura,
        'cintura' => $cintura, 'peito' => $peito, 'braco' => $braco, 'coxa' => $coxa
    ), $idSessao);
} catch (PDOException $e) {
    $erro = 'Não foi possível registar a avaliação.';
}

terminar($erro, 'Avaliação física registada.', $erro === null ? 'treinador_avaliacoes.php' : $destino);
