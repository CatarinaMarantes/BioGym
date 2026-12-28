<?php
// O treinador cancela uma aula sua, só com pelo menos 1 dia de antecedência
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/aula.php';

iniciarAction('TREINADOR');

$idAula = postInt('idAula');

try {
    $db = getDatabaseConnection();
    $aula = getAulaPorId($db, $idAula);
    if (!$aula || (int) $aula['idTreinador'] !== (int) $_SESSION['id']) {
        $erro = 'Só podes cancelar as tuas aulas.';
    } elseif (!faltaUmDiaParaAula($aula)) {
        $erro = 'Só podes cancelar uma aula com pelo menos 1 dia de antecedência.';
    } else {
        $erro = cancelarAula($db, $idAula); // também cancela as inscrições
    }
} catch (PDOException $e) {
    $erro = 'Não foi possível cancelar a aula.';
}

terminar($erro, 'Aula cancelada. As inscrições ativas foram canceladas.', 'treinador_aulas.php#aula-' . $idAula);