<?php
// O administrador edita uma aula que ainda não começou
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/aula.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

$idAula     = postInt('idAula');
$destino    = 'admin_aula.php?id=' . $idAula;       // depois de guardar, volta à página da aula
$formulario = 'admin_aulas.php?editar=' . $idAula; // volta ao formulário se houver um erro

// Se o ID for inválido/ausente (0), interrompe e volta para a listagem de aulas.
if ($idAula === 0) terminar('Aula inválida.', '', 'admin_aulas.php');
$campos = lerFormularioAula(); // array(campos, erros)
$c = $campos[0];

// Se houver erros de validação no formulário, guarda os valores na sessão associados a $idAula
// para os repor e redireciona para o formulário de edição.
if (!empty($campos[1])) guardarFormAula($c, $idAula); 
terminarSeErros($campos[1], $formulario);

try {
    // Abre a ligação à base de dados e atualiza a aula (verificando regras como conflitos,
    // certificação do treinador e restrições quando já existem inscritos).
    $db = getDatabaseConnection();
    $erro = editarAula($db, $idAula, $c['idModalidade'], $c['idSala'], $c['idTreinador'], $c['data'], $c['inicio'], $c['fim'], $c['nivel'], $c['lotacao']);
} catch (PDOException $e) {
    $erro = 'Não foi possível guardar a aula.';
}

// Se editarAula() ou a BD devolver erro, guarda os campos na sessão e volta ao formulário de edição;
// caso contrário ($erro === null), mostra 'Aula atualizada.' e regressa à página da aula.
if ($erro !== null) guardarFormAula($c, $idAula);
terminar($erro, 'Aula atualizada.', $erro === null ? $destino : $formulario);
