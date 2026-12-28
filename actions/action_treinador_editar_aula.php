<?php
// O treinador muda o nível e a lotação de uma aula sua (o resto é o admin que define)
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/aula.php';

iniciarAction('TREINADOR');

$destino = 'treinador_aulas.php';
$idAula  = postInt('idAula');
$nivel   = post('nivel');
$lotacao = postInt('lotacao');

if (!in_array($nivel, array('INICIANTE', 'INTERMEDIO', 'AVANCADO'))) terminar('Nível inválido.', '', $destino);

try {
    $db = getDatabaseConnection();
    $aula = getAulaPorId($db, $idAula);
    if (!$aula || (int) $aula['idTreinador'] !== (int) $_SESSION['id']) {
        $erro = 'Só podes alterar as tuas aulas.';
    } else {
        // é a mesma função do admin: só mudam o nível e a lotação, o resto vai igual
        $erro = editarAula($db, $idAula, array(
            'idModalidade' => $aula['idModalidade'],
            'idSala'       => $aula['idSala'],
            'idTreinador'  => $aula['idTreinador'],
            'data'         => $aula['data'],
            'inicio'       => $aula['horaInicio'],
            'fim'          => $aula['horaFim'],
            'nivel'        => $nivel,
            'lotacao'      => $lotacao
        ));
    }
} catch (PDOException $e) {
    $erro = 'Não foi possível guardar a aula.';
}

// se der erro, o formulário continua aberto
terminar($erro, 'Aula atualizada.', $erro === null ? $destino : 'treinador_aulas.php?editar=' . $idAula . '#aula-' . $idAula);