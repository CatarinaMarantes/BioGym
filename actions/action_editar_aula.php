<?php
// O administrador edita uma aula que ainda não começou
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/aula.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

$idAula     = postInt('idAula');
$destino    = 'admin_aulas.php';
$formulario = 'admin_aulas.php?editar=' . $idAula; // volta ao formulário se houver um erro

if ($idAula === 0) terminar('Aula inválida.', '', $destino);
$campos = lerFormularioAula(); // array(campos, erros)
$c = $campos[0];
if (!empty($campos[1])) guardarFormAula($c, $idAula); // para repor os campos
terminarSeErros($campos[1], $formulario);

try {
    $db = getDatabaseConnection();
    $erro = editarAula($db, $idAula, $c['idModalidade'], $c['idSala'], $c['idTreinador'], $c['data'], $c['inicio'], $c['fim'], $c['nivel'], $c['lotacao']);
} catch (PDOException $e) {
    $erro = 'Não foi possível guardar a aula.';
}

if ($erro !== null) guardarFormAula($c, $idAula);
terminar($erro, 'Aula atualizada.', $erro === null ? $destino : $formulario);
