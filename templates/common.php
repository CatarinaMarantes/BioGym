<?php
// Cabeçalho, rodapé e pequenos componentes usados em todas as páginas

// Troca os caracteres perigosos por "códigos" que o browser mostra como texto em vez de os executar
function e($texto) {
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}
// Data em formato português
function formatarData($data) {
    return date('d/m/Y', strtotime($data));
}

// $cssPagina: ficheiro de CSS só desta página (ex.: 'dashboard.css'); vazio se a página não tiver
function drawHeader($cssPagina = '') { ?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8"> <!-- os acentos aparecem bem -->
    <title>BioGym</title>
    <!-- folhas de estilo comuns a todas as páginas -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/forms.css">
    <link rel="stylesheet" href="css/tables.css">
    <link rel="stylesheet" href="css/cards.css">
    <?php // CSS próprio da página que chamou drawHeader() (só o painel e a página inicial têm um)
    if ($cssPagina !== '') { ?>
        <link rel="stylesheet" href="css/<?= e($cssPagina) ?>">
    <?php } ?>
</head>
<body>
    <header>
        <a href="index.php"> <!-- Logótipo do BioGym, clicar na imagem leva à página inicial -->
            <img src="images/logo-biogym.png"
                alt="BioGym"
                class="header-logo"> <!-- o nome que o CSS usa para definir o tamanho do logótipo -->
        </a>
        <nav>
             <?php // $_SESSION é uma superglobal do PHP que guarda os dados da pessoa entre páginas
                  // se existe um id na sessão, a pessoa tem login feito
            if (isset($_SESSION['id'])) { ?>
                <!-- Menu de quem tem login feito -->
                <a href="dashboard.php">Início</a>
                <a href="aulas.php">Aulas</a>
                <a href="treinadores.php">Treinadores</a>
                <a href="equipamentos.php">Equipamentos</a>
                <!-- fotografia (ou iniciais) em vez do nome; leva ao perfil -->
                <a href="perfil.php" class="perfil-cabecalho" title="O meu perfil">
                    <?php // mostra a foto da pessoa ou as iniciais, com os dados da sessão
                    drawAvatar($_SESSION['id'], $_SESSION['nome']); ?>
                </a>
                <!-- Logout: formulário por POST, protegido com o token CSRF -->
                <form action="actions/action_logout.php" method="post">
                    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                    <button type="submit" class="botao-secundario">Sair</button>
                </form>
            <?php } else { // não há id na sessão: visitante sem login ?>
                <a href="index.php">Início</a>
                <a href="aulas.php">Aulas</a>
                <a href="treinadores.php">Treinadores</a>
                <a href="login.php">Entrar</a>
                <a href="registo.php">Registar</a>
            <?php } ?>
        </nav>
    </header>
    <main>
        <?php drawMensagens(); ?>
<?php }

function drawMensagens() {
    if (empty($_SESSION['mensagens'])) return; // se não houver mensagens guardadas na sessão, sai da função e não mostra nada
    foreach ($_SESSION['mensagens'] as $mensagem) { ?> <!-- percorre a lista de mensagens, uma de cada vez -->
        <p class="mensagem <?= e($mensagem['tipo']) ?>"><?= e($mensagem['texto']) ?></p>  <!-- cada mensagem tem um tipo, ex: sucesso, erro -->
    <?php }
    unset($_SESSION['mensagens']); // apaga as mensagens da sessão, para não voltarem a aparecer quando mudas de página
}

function drawFooter() { ?>
    </main>
    <footer>
        <p>BioGym · Projeto ESIN 2026/27</p>
    </footer>
</body>
</html>
<?php }

// Cabeçalho de uma página: ligação para voltar, etiqueta pequena, título e descrição
// Usado nas páginas Aulas, Treinadores, Equipamentos e Perfil (as áreas pessoais usam drawTopoArea)
// Os parâmetros com "= ..." são opcionais: se a página não os passar, usam esse valor por defeito
function drawCabecalhoPagina($etiqueta, $titulo, $descricao = '', $urlVoltar = 'dashboard.php', $textoVoltar = 'Voltar ao início') { ?>
<!-- Caixa do topo da página; a classe serve para o CSS a estilizar -->
<header class="cabecalho-pagina">
    <?php // o link de voltar só aparece a quem tem login feito (o dashboard é só para membros)
    if (isset($_SESSION['id'])) { ?>
        <!-- &larr; é a seta ←; o destino e o texto vêm dos parâmetros -->
        <a href="<?= e($urlVoltar) ?>" class="voltar">&larr; <?= e($textoVoltar) ?></a>
    <?php } ?>
    <!-- Texto pequeno por cima do título (ex.: "BioGym · Equipa") -->
    <p class="etiqueta"><?= e($etiqueta) ?></p>
    <!-- Título principal da página -->
    <h1><?= e($titulo) ?></h1>
    <?php // a descrição só aparece se a página a tiver passado
    if ($descricao !== '') { ?>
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

// Estado de uma sessão de PT: devolve array(texto, tipo).
// Aceita o estado ('PENDENTE', ...) ou a linha inteira da sessão; com a linha inteira,
// um pedido que ninguém confirmou antes da hora aparece como «Sem resposta».
function estadoSessaoPT($sessao) {
    if (is_array($sessao)) {
        if ($sessao['estado'] === 'PENDENTE' && dataHoraJaComecou($sessao['data'], $sessao['horaInicio'])) {
            return array('Sem resposta', 'neutro');
        }
        $estado = $sessao['estado'];
    } else {
        $estado = $sessao;
    }
    $estados = array(
        'PENDENTE'   => array('Pendente', 'aviso'),
        'CONFIRMADA' => array('Confirmada', 'sucesso'),
        'CANCELADA'  => array('Cancelada', 'erro'),
        'CONCLUIDA'  => array('Concluída', 'neutro'),
        'REALIZADA'  => array('Realizada', 'neutro')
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

// Iniciais do nome (primeira letra do primeiro e do último nome), ex.: «Ana Silva» -> «AS»
function iniciais($nome) {
    $partes = preg_split('/\s+/', trim($nome));
    $escolhidas = array($partes[0]);
    if (count($partes) > 1) $escolhidas[] = end($partes);
    $iniciais = '';
    foreach ($escolhidas as $parte) {
        // /u: lê letras com acento (ex.: «É») como um só carácter
        if (preg_match('/^./u', $parte, $letra)) $iniciais .= $letra[0];
    }
    return $iniciais;
}

// Formulário de pesquisa de equipamentos por estado e por sala (no URL, GET).
// É o mesmo na página pública (equipamentos.php) e na do admin (admin_espacos.php):
// $pagina é a página para onde o formulário envia os filtros.
// Leva a âncora #equipamentos para, depois de procurar, a página abrir já neste sítio.
function drawFiltroEquipamentos($pagina, $salas, $estados, $filtroEstado, $filtroSala) {
    $temFiltros = $filtroEstado !== '' || $filtroSala > 0; ?>
<section class="formulario largo" id="equipamentos">
    <h2>Procurar equipamentos</h2>
    <form action="<?= e($pagina) ?>#equipamentos" method="get">
        <fieldset class="campos">
            <p>
                <label for="filtroEstado">Estado</label>
                <select id="filtroEstado" name="estado">
                    <option value="">Todos</option>
                    <?php foreach ($estados as $valor => $texto) { ?>
                        <option value="<?= e($valor) ?>"<?= $filtroEstado === $valor ? ' selected' : '' ?>><?= e($texto) ?></option>
                    <?php } ?>
                </select>
            </p>
            <p>
                <label for="filtroSala">Sala</label>
                <select id="filtroSala" name="sala">
                    <option value="">Todas</option>
                    <?php foreach ($salas as $sl) { ?>
                        <option value="<?= e($sl['id']) ?>"<?= $filtroSala === (int) $sl['id'] ? ' selected' : '' ?>><?= e($sl['nome']) ?></option>
                    <?php } ?>
                </select>
            </p>
        </fieldset>
        <div class="acoes">
            <button type="submit" class="botao">Procurar</button>
            <!-- «Limpar» só aparece quando há algum filtro escolhido -->
            <?php if ($temFiltros) { ?>
                <a href="<?= e($pagina) ?>#equipamentos" class="botao-secundario">Limpar</a>
            <?php } ?>
        </div>
    </form>
</section>
<?php }

// Fotografia de perfil (images/utilizadores/ID.jpg), ou as iniciais do nome se o utilizador não tiver fotografia
function drawAvatar($idUtilizador, $nome) {
    if (temFotografia($idUtilizador)) { ?>
<img class="avatar" src="<?= e(caminhoFotografia($idUtilizador)) ?>" alt="Fotografia de <?= e($nome) ?>" width="72" height="72">
<?php } else { ?>
<span class="avatar"><?= e(iniciais($nome)) ?></span>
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

// Topo das áreas de membro e de treinador: linha de navegação, título e descrição.
// $ligacoes: array(url => texto). $atual: o url da página onde estamos
function drawTopoArea($ligacoes, $atual, $titulo, $descricao) { ?>
<nav class="navegacao-area">
    <a href="dashboard.php" class="voltar">&larr; Início</a>
    <?php foreach ($ligacoes as $url => $texto) { ?>
        <a href="<?= e($url) ?>"<?= $url === $atual ? ' class="atual"' : '' ?>><?= e($texto) ?></a>
    <?php } ?>
</nav>

<header class="cabecalho-pagina">
    <h1><?= e($titulo) ?></h1>
    <p><?= e($descricao) ?></p>
</header>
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
    // Início das ligações, com os filtros já incluídos (ex.: aulas.php?nivel=INICIANTE&pagina=).
    // urlencode() codifica os valores escritos pelo utilizador para poderem ir no URL.
    $ligacao = $url . '?';
    foreach ($parametros as $nome => $valor) {
        $ligacao .= $nome . '=' . urlencode($valor) . '&';
    }
    $ligacao .= 'pagina='; ?>
<nav class="paginacao">
    <?php if ($pagina > 1) { ?>
        <a href="<?= e($ligacao . ($pagina - 1)) ?>">&larr; Anterior</a>
    <?php } ?>
    <?php for ($p = 1; $p <= $totalPaginas; $p++) { ?>
        <?php if ($p === $pagina) { ?>
            <span class="atual"><?= $p ?></span>
        <?php } else { ?>
            <a href="<?= e($ligacao . $p) ?>"><?= $p ?></a>
        <?php } ?>
    <?php } ?>
    <?php if ($pagina < $totalPaginas) { ?>
        <a href="<?= e($ligacao . ($pagina + 1)) ?>">Seguinte &rarr;</a>
    <?php } ?>
</nav>
<?php }
