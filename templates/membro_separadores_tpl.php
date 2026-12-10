<?php
// Topo das páginas de membro: linha de navegação e título.
// A página define antes $separador (a página onde estamos), $titulo e $descricao.
$separadores = array(
    'membro_aulas.php'      => 'As minhas aulas',
    'membro_pt.php'         => 'Personal training',
    'membro_avaliacoes.php' => 'Avaliações físicas',
    'membro_plano.php'      => 'Plano de treino'
);
?>
<nav class="navegacao-membro" aria-label="Área de membro">
    <a href="dashboard.php" class="voltar">&larr; Início</a>
    <?php foreach ($separadores as $url => $texto) { ?>
        <a href="<?= e($url) ?>"<?= $url === $separador ? ' aria-current="page"' : '' ?>><?= e($texto) ?></a>
    <?php } ?>
</nav>

<header class="cabecalho-pagina">
    <h1><?= e($titulo) ?></h1>
    <p><?= e($descricao) ?></p>
</header>
