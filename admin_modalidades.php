<?php

// Página de administração para gerir modalidades (listar, criar, 
// editar e remover via template/ações).
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
require_once __DIR__ . '/database/modalidade.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('ADMIN');
// Define o separador «Modalidades» como ativo na barra de navegação.
$separador = 'admin_modalidades.php';

$error_msg = null;
try {
    $db = getDatabaseConnection();
    $modalidades = getModalidadesComTotais($db);
    // Começa sem nenhuma modalidade selecionada para edição.
    $editar = null;
    // Se vier ?editar=ID no URL com um número inteiro maior que 0,
    // carrega os dados dessa modalidade para pré-preencher o formulário no template.
    if (getInt('editar') > 0) {
        $editar = getModalidade($db, getInt('editar'));
    }
    // Se a modalidade a editar já tem aulas ou certificações, o nome fica bloqueado (só a descrição muda)
    $nomeBloqueado = $editar && modalidadeEmUso($db, $editar['id']);
    // ?nova=1 abre o formulário de criação (como o botão «+ Nova aula» em admin_aulas.php)
    $nova = getInt('nova') === 1;
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar as modalidades.';
}

include __DIR__ . '/templates/header_tpl.php';
// Se não houve falhas, mostra o template das modalidades com $modalidades e $editar;
// se houve erro de BD, mostra o template de erro com $error_msg.
if ($error_msg === null) {
    include __DIR__ . '/templates/admin_modalidades_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
include __DIR__ . '/templates/footer_tpl.php';
