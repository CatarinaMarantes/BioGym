<?php
// Cabeçalho, rodapé e pequenos componentes usados em todas as páginas
require_once __DIR__ . '/icones.php';

// Escapa texto para HTML
function e($texto) {
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

function formatarData($data) {
    return date('d/m/Y', strtotime($data));
}

function drawHeader($titulo) { ?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> · BioGym</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/forms.css">
    <link rel="stylesheet" href="css/tables.css">
    <link rel="stylesheet" href="css/cards.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>
<body>
    <header>
        <a href="index.php" class="logo">
            <img src="images/logo-biogym.png"
                alt="BioGym"
                class="header-logo">
        </a>
        <nav>
            <?php if (isset($_SESSION['id'])) { ?>
                <a href="dashboard.php">Início</a>
                <a href="aulas.php">Aulas</a>
                <a href="treinadores.php">Treinadores</a>
                <a href="equipamentos.php">Equipamentos</a>
                <!-- Fotografia (ou iniciais) em vez do nome; leva ao perfil -->
                <a href="perfil.php" class="perfil-cabecalho" title="O meu perfil">
                    <?php drawAvatar($_SESSION['id'], $_SESSION['temFoto'], $_SESSION['nome']); ?>
                </a>
                <form action="actions/action_logout.php" method="post">
                    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                    <button type="submit" class="botao-secundario">Sair</button>
                </form>
            <?php } else { ?>
                <a href="aulas.php">Aulas</a>
                <a href="login.php">Entrar</a>
                <a href="registo.php">Registar</a>
            <?php } ?>
        </nav>
    </header>
    <main>
        <?php drawMensagens(); ?>
<?php }

function drawMensagens() {
    if (empty($_SESSION['mensagens'])) return;
    foreach ($_SESSION['mensagens'] as $mensagem) { ?>
        <p class="mensagem <?= e($mensagem['tipo']) ?>"><?= e($mensagem['texto']) ?></p>
    <?php }
    unset($_SESSION['mensagens']);
}

function drawFooter() { ?>
    </main>
    <footer>
        <p>&copy; 2026 BioGym · Projeto ESIN</p>
    </footer>
</body>
</html>
<?php }

// Cabeçalho de uma página: ligação para voltar, etiqueta pequena, título e descrição
function drawCabecalhoPagina($etiqueta, $titulo, $descricao = '', $urlVoltar = 'dashboard.php', $textoVoltar = 'Voltar ao início') { ?>
<header class="cabecalho-pagina">
    <?php if (isset($_SESSION['id'])) { ?>
        <a href="<?= e($urlVoltar) ?>" class="voltar">&larr; <?= e($textoVoltar) ?></a>
    <?php } ?>
    <p class="etiqueta"><?= e($etiqueta) ?></p>
    <h1><?= e($titulo) ?></h1>
    <?php if ($descricao !== '') { ?>
        <p><?= e($descricao) ?></p>
    <?php } ?>
</header>
<?php }

// Campo escondido com o token CSRF (para usar dentro de formulários POST)
function drawCsrf() { ?>
<input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
<?php }

// Pequeno formulário de um só botão (inscrever, cancelar, confirmar, ...)
// $campos: array(nome => valor) enviados como campos escondidos
function drawFormAcao($action, $campos, $texto, $classe = 'botao') { ?>
<form action="<?= e($action) ?>" method="post">
    <?php drawCsrf(); ?>
    <?php foreach ($campos as $nome => $valor) { ?>
        <input type="hidden" name="<?= e($nome) ?>" value="<?= e($valor) ?>">
    <?php } ?>
    <button type="submit" class="<?= e($classe) ?>"><?= e($texto) ?></button>
</form>
<?php }

// Etiqueta colorida de estado. $tipo: sucesso, aviso, erro ou neutro
function drawEstado($texto, $tipo) { ?>
<span class="estado estado-<?= e($tipo) ?>"><?= e($texto) ?></span>
<?php }

// Valor com a unidade, ou um traço se não existir (ex.: medição que não foi feita)
function valorOuTraco($valor, $unidade) {
    return $valor === null ? '—' : e(str_replace('.', ',', $valor)) . ' ' . $unidade;
}

function nomeNivel($nivel) {
    $niveis = array('INICIANTE' => 'Iniciante', 'INTERMEDIO' => 'Intermédio', 'AVANCADO' => 'Avançado');
    return isset($niveis[$nivel]) ? $niveis[$nivel] : $nivel;
}

// Estado de uma sessão de PT: devolve array(texto, tipo)
function estadoSessaoPT($estado) {
    $estados = array(
        'PENDENTE'   => array('Pendente', 'aviso'),
        'CONFIRMADA' => array('Confirmada', 'sucesso'),
        'CANCELADA'  => array('Cancelada', 'erro'),
        'CONCLUIDA'  => array('Concluída', 'neutro')
    );
    return isset($estados[$estado]) ? $estados[$estado] : array($estado, 'neutro');
}

// Estado de um equipamento: devolve array(texto, tipo)
function estadoEquipamento($estado) {
    $estados = array(
        'DISPONIVEL'    => array('Disponível', 'sucesso'),
        'EM_MANUTENCAO' => array('Em manutenção', 'erro')
    );
    return isset($estados[$estado]) ? $estados[$estado] : array($estado, 'neutro');
}

// Fotografia de perfil, ou as iniciais do nome se o utilizador não tiver fotografia
function drawAvatar($idUtilizador, $temFoto, $nome) {
    if ($temFoto) { ?>
<img class="avatar" src="foto.php?id=<?= e($idUtilizador) ?>" alt="Fotografia de <?= e($nome) ?>" width="72" height="72">
<?php } else {
        // Iniciais do primeiro e do último nome (sem depender da extensão mbstring)
        preg_match_all('/\p{L}+/u', $nome, $palavras);
        $palavras = $palavras[0];
        $iniciais = '';
        if (!empty($palavras)) {
            preg_match('/^./su', $palavras[0], $primeira);
            $iniciais = $primeira[0];
            if (count($palavras) > 1) {
                preg_match('/^./su', end($palavras), $ultima);
                $iniciais .= $ultima[0];
            }
            $iniciais = strtoupper($iniciais);
        } ?>
<span class="avatar" role="img" aria-label="Sem fotografia de <?= e($nome) ?>"><?= e($iniciais) ?></span>
<?php }
}

// Notas de 1 a 5 (um grupo de botões de opção) para os formulários de avaliação
function drawNota($nome, $rotulo) { ?>
<fieldset class="nota">
    <legend><?= e($rotulo) ?></legend>
    <?php for ($i = 1; $i <= 5; $i++) { ?>
        <label><input type="radio" name="<?= e($nome) ?>" value="<?= $i ?>" required> <?= $i ?></label>
    <?php } ?>
</fieldset>
<?php }

// Cartão de ligação da dashboard
function drawCartaoPainel($titulo, $url, $icone = 'perfil', $descricao = '') { ?>
    <a href="<?= e($url) ?>" class="painel-cartao">

        <span class="painel-icone">
            <?php drawIconePainel($icone); ?>
        </span>

        <span class="painel-cartao-conteudo">
            <strong><?= e($titulo) ?></strong>

            <?php if ($descricao !== '') { ?>
                <small><?= e($descricao) ?></small>
            <?php } ?>
        </span>

        <span class="painel-seta" aria-hidden="true">
            &rarr;
        </span>

    </a>
<?php }

// Separadores de uma página com várias secções (admin.php, treinador.php)
function drawSeparadores($pagina, $seccoes, $atual) { ?>
<nav class="separadores" aria-label="Secções">
    <?php foreach ($seccoes as $chave => $s) { ?>
        <a href="<?= e($pagina) ?>?sec=<?= e($chave) ?>"<?= $chave === $atual ? ' class="ativo" aria-current="page"' : '' ?>><?= e($s[0]) ?></a>
    <?php } ?>
</nav>
<?php }

// Lê o número da página pedida por GET (?pagina=), entre 1 e $totalPaginas
function paginaAtual($totalPaginas) {
    $pagina = isset($_GET['pagina']) && is_string($_GET['pagina']) && ctype_digit($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
    return max(1, min($pagina, max(1, $totalPaginas)));
}

// Ligações de paginação. $parametros: os outros parâmetros GET a manter
// (por exemplo, os filtros), para não se perderem ao mudar de página.
function drawPaginacao($url, $parametros, $pagina, $totalPaginas) {
    if ($totalPaginas <= 1) return;
    // Início das ligações, com os filtros já incluídos (ex.: aulas.php?nivel=INICIANTE&pagina=)
    $parametros['pagina'] = '';
    $ligacao = $url . '?' . http_build_query($parametros); ?>
<nav class="paginacao" aria-label="Páginas">
    <?php if ($pagina > 1) { ?>
        <a href="<?= e($ligacao . ($pagina - 1)) ?>" rel="prev">&larr; Anterior</a>
    <?php } ?>
    <?php for ($p = 1; $p <= $totalPaginas; $p++) { ?>
        <?php if ($p === $pagina) { ?>
            <span aria-current="page"><?= $p ?></span>
        <?php } else { ?>
            <a href="<?= e($ligacao . $p) ?>"><?= $p ?></a>
        <?php } ?>
    <?php } ?>
    <?php if ($pagina < $totalPaginas) { ?>
        <a href="<?= e($ligacao . ($pagina + 1)) ?>" rel="next">Seguinte &rarr;</a>
    <?php } ?>
</nav>
<?php }
