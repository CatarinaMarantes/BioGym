<?php
// Administração: criar, editar, cancelar e apagar aulas
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/aula.php';
require_once __DIR__ . '/database/modalidade.php';
require_once __DIR__ . '/database/sala.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('ADMIN');
$separador = 'admin_aulas.php';

$error_msg = null;
try {
    $db = getDatabaseConnection();
    $proximas = getProximasAulas($db);
    $passadas = getAulasPassadas($db);
    $modalidades = getModalidades($db);
    $salas = getSalas($db);
    $treinadores = getTreinadores($db);

    // ?editar=ID mostra o formulário já preenchido com essa aula (só se for futura e não cancelada)
    $aula = null;
    if (getInt('editar') > 0) {
        $aula = getAulaPorId($db, getInt('editar'));
        if (!$aula || $aula['cancelada'] || aulaJaComecou($aula)) $aula = null;
    }
    // O formulário só aparece ao editar ou depois de carregar em «Nova aula» (?nova=1)
    $mostrarFormulario = $aula !== null || getInt('nova') === 1;
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar as aulas.';
}

drawHeader('Gestão de aulas');
if ($error_msg === null) {
    include __DIR__ . '/templates/admin_aulas_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
drawFooter();
