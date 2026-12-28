<?php
// O treinador altera o nível e a lotação de uma das suas aulas futuras.
// A sala, o horário e a modalidade continuam a ser definidos pelo administrador.
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/aula.php';

iniciarAction('TREINADOR'); // só por POST, com token CSRF e papel de treinador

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
        // Usa a mesma função do administrador, com os restantes dados da aula iguais:
        // assim aplicam-se as mesmas regras (aula futura, lotação entre os inscritos e a capacidade da sala)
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

// Se der erro, volta a abrir o formulário da mesma aula
terminar($erro, 'Aula atualizada.', $erro === null ? $destino : 'treinador_aulas.php?editar=' . $idAula . '#aula-' . $idAula);