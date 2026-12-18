<?php
// O administrador cria uma aula e atribui-lhe um treinador
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/aula.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

$destino = 'admin_aulas.php';

// Lê os campos do formulário e corre as validações iniciais (devolve [campos, erros]).
$formulario = lerFormularioAula();
$c = $formulario[0];
// Se houver erros de formulário, guarda os campos na sessão (idAula = 0 por ser aula nova)
// para repor no formulário e interrompe redirecionando de volta para o formulário aberto.
if (!empty($formulario[1])) guardarFormAula($c, 0); 
terminarSeErros($formulario[1], 'admin_aulas.php?nova=1'); 

try {
    $db = getDatabaseConnection();
    // Abre a ligação à base de dados e tenta inserir a aula (validando regras como certificação e conflitos).
    $erro = criarAula($db, $c['idModalidade'], $c['idSala'], $c['idTreinador'], $c['data'], $c['inicio'], $c['fim'], $c['nivel'], $c['lotacao']);
} catch (PDOException $e) {
    $erro = 'Não foi possível criar a aula.';
}

if ($erro !== null) guardarFormAula($c, 0);
terminar($erro, 'Aula criada.', $erro === null ? $destino : 'admin_aulas.php?nova=1');
