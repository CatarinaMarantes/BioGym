<?php
// Administração: os dados de uma aula (?id=), com os inscritos e as ações
// Página de administração para ver os detalhes de uma aula específica (passada por ?id=),
// quem está inscrito e que ações podem ser feitas sobre ela.

// Carrega as dependências necessárias
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
require_once __DIR__ . '/database/aula.php';
require_once __DIR__ . '/templates/common.php';

// Garante que apenas utilizadores com papel de ADMIN podem aceder a esta página.
requerPapel('ADMIN');

// Define qual o separador do menu que deve ficar ativo/destacado na navegação. Neste caso é o separador
//  aulas
$separador = 'admin_aulas.php'; 
// Inicializa a variável de erro a null; se continuar null, significa que correu tudo bem e podemos 
// mostrar a aula.
$error_msg = null;
try {
    $db = getDatabaseConnection();
    // Lê o parâmetro 'id' do URL de forma segura como inteiro e vai buscar os dados dessa aula.
    $a = getAulaPorId($db, getInt('id'));
    // Se não vier nenhuma aula (ex: id inválido ou inexistente na BD), regista mensagem de erro.
    if (!$a) {
        $error_msg = 'A aula não existe.';
    } else {
        // Caso a aula exista, vai buscar os utilizadores inscritos nessa aula usando o id real do registo.
        $inscritos = getInscritosAula($db, $a['id']);
    }
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar a aula.';
}

include __DIR__ . '/templates/header_tpl.php';
// Se não houve erro, mostra o template com os dados da aula ($a) e inscritos ($inscritos);
// caso contrário, mostra o template de erro com a mensagem ($error_msg).
if ($error_msg === null) {
    include __DIR__ . '/templates/admin_aula_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
include __DIR__ . '/templates/footer_tpl.php';