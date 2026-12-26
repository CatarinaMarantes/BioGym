<?php
// =====================================================================
// PÁGINA INICIAL PÚBLICA
// =====================================================================

// require_once inclui o ficheiro só uma vez (se já foi incluído, não o volta a incluir)
// __DIR__ é a pasta onde está este ficheiro (a raiz do projeto), para os caminhos funcionarem sempre
require_once __DIR__ . '/includes/security.php'; // inicia a sessão ($_SESSION) e tem o CSRF, as mensagens e o redirecionar()
require_once __DIR__ . '/database/init.php'; // o getDatabaseConnection(), que abre a base de dados.
require_once __DIR__ . '/database/modalidade.php'; // as consultas das modalidades, que a página inicial mostra
require_once __DIR__ . '/templates/common.php'; // as funções que desenham partes do HTML

// $_SESSION['id'] só existe depois do login (é guardado em action_login.php).
// Quem já tem sessão não precisa da apresentação do ginásio: vai diretamente para o seu painel.
if (isset($_SESSION['id'])) redirecionar('dashboard.php');

$error_msg = null;// começa sem erro
// try/catch: se alguma consulta à base de dados falhar, o PHP lança uma PDOException
// e salta logo para o catch, em vez de mostrar um erro feio ao utilizador
try {
    $db = getDatabaseConnection(); // abre a ligação à base de dados
    $modalidades = getModalidadesAtivas($db); // só as modalidades que o ginásio oferece neste momento, com a descrição
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar a página inicial.'; // se a base de dados der erro, guarda uma mensagem em $error_msg, que o template mostra.
}

// Desenha a página. A variável $modalidades, criada acima, fica
// disponível dentro dos templates, porque include "cola" o ficheiro neste sítio.
include __DIR__ . '/templates/header_tpl.php'; // <html>, <head>, o menu do topo e as mensagens
if ($error_msg === null) {
    include __DIR__ . '/templates/inicio_tpl.php'; // o conteúdo da página inicial
} else {
    include __DIR__ . '/templates/erro_tpl.php'; // só a mensagem de erro
}
include __DIR__ . '/templates/footer_tpl.php'; // o rodapé e o fecho do </body></html>
