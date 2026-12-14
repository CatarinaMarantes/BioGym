<?php
// O administrador cria uma aula e atribui-lhe um treinador
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/aula.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

$destino = 'admin_aulas.php';

$formulario = lerFormularioAula(); // array(campos, erros)
$c = $formulario[0];
if (!empty($formulario[1])) guardarFormAula($c, 0); // para repor os campos
terminarSeErros($formulario[1], 'admin_aulas.php?nova=1'); // volta ao formulário aberto

try {
    $db = getDatabaseConnection();
    $erro = criarAula($db, $c['idModalidade'], $c['idSala'], $c['idTreinador'], $c['data'], $c['inicio'], $c['fim'], $c['nivel'], $c['lotacao']);
} catch (PDOException $e) {
    $erro = 'Não foi possível criar a aula.';
}

if ($erro !== null) guardarFormAula($c, 0);
terminar($erro, 'Aula criada.', $erro === null ? $destino : 'admin_aulas.php?nova=1');
