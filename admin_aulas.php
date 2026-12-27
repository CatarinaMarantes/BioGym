<?php
// Página principal de administração para gerir aulas: criar novas, editar existentes, cancelar ou apagar.
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
require_once __DIR__ . '/database/aula.php';
require_once __DIR__ . '/database/modalidade.php';
require_once __DIR__ . '/database/sala.php';
require_once __DIR__ . '/templates/common.php';

// Só permite o acesso a utilizadores com perfil de administrador.
requerPapel('ADMIN');

// Marca o separador «Aulas» como ativo no cabeçalho/navegação.
$separador = 'admin_aulas.php';

// Filtros da pesquisa de aulas (no URL), como na página pública de aulas;
// os valores inválidos são ignorados
$niveis = array('INICIANTE', 'INTERMEDIO', 'AVANCADO');
$filtros = array(
    'modalidade' => getInt('modalidade'),
    'treinador'  => getInt('treinador'),
    'nivel'      => get('nivel'),
    'data'       => get('data')
);
if (!in_array($filtros['nivel'], $niveis)) $filtros['nivel'] = '';
if (!dataValida($filtros['data'])) $filtros['data'] = '';
$temFiltros = $filtros['modalidade'] > 0 || $filtros['treinador'] > 0
    || $filtros['nivel'] !== '' || $filtros['data'] !== '';

// Variável de controlo de erro; se ficar a null, a página carrega o template normal.
$error_msg = null;
try {

    $db = getDatabaseConnection();
    // Vai buscar as listas necessárias para mostrar as aulas e preencher os campos do formulário.
    $proximas = getProximasAulas($db, $filtros);
    $passadas = getAulasPassadas($db, $filtros);
    $modalidades = getModalidades($db);
    $salas = getSalas($db);
    $treinadores = getTreinadores($db);

    // Começa sem nenhuma aula selecionada para edição.

    $aula = null;
    if (getInt('editar') > 0) {
        $aula = getAulaPorId($db, getInt('editar'));
        // Só deixa editar se a aula existir, não estiver cancelada e ainda não ter começado.
        // Se falhar alguma destas condições, limpa $aula para não abrir em modo de edição.
        if (!$aula || $aula['cancelada'] || aulaJaComecou($aula)) $aula = null;
    }
    
    // Decide se o formulário fica visível: aparece se estivermos a editar uma aula válida
    // ou se o utilizador tiver clicado em «Nova aula» (?nova=1).
    $mostrarFormulario = $aula !== null || getInt('nova') === 1;

    // Prepara os dados do formulário (o HTML está em templates/aula_form_tpl.php)
    if ($mostrarFormulario) {
        $edita = $aula !== null;
        // Se a aula já tem inscritos, a modalidade, a data e o horário ficam bloqueados
        $bloqueado = $edita && $aula['totalInscritos'] > 0;
        // $v: valores dos campos. São os da aula a editar, ou vazios numa aula nova
        $v = $edita ? $aula : array(
            'idModalidade' => '', 'idTreinador' => '', 'nivel' => 'INICIANTE', 'idSala' => '',
            'lotacao' => '', 'data' => '', 'horaInicio' => '', 'horaFim' => ''
        );
        // Depois de um erro ao guardar, repõe o que o administrador tinha escrito (ver guardarFormAula)
        if (isset($_SESSION['formAula'])) {
            $guardado = $_SESSION['formAula'];
            unset($_SESSION['formAula']);
            // Só repõe se for a mesma aula (idAula = 0 numa aula nova)
            if ((int) $guardado['idAula'] === ($edita ? (int) $aula['id'] : 0)) {
                $v = $guardado;
                $v['horaInicio'] = $guardado['inicio'];
                $v['horaFim'] = $guardado['fim'];
            }
        }
    }
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar as aulas.';
}

include __DIR__ . '/templates/header_tpl.php';

// Se correu tudo bem, carrega o template de gestão com as variáveis preparadas;
// se deu erro na BD, carrega o template de erro.
if ($error_msg === null) {
    include __DIR__ . '/templates/admin_aulas_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
include __DIR__ . '/templates/footer_tpl.php';
