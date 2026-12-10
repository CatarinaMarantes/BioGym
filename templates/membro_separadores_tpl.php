<?php
// Separadores da área de membro. $separador: a página onde estamos
$separadores = array(
    'membro_aulas.php'      => 'As minhas aulas',
    'membro_pt.php'         => 'Personal training',
    'membro_avaliacoes.php' => 'Avaliações físicas',
    'membro_plano.php'      => 'Plano de treino'
);
?>
<nav class="separadores" aria-label="Secções">
    <?php foreach ($separadores as $url => $texto) { ?>
        <?php if ($url === $separador) { ?>
            <a href="<?= e($url) ?>" class="ativo" aria-current="page"><?= e($texto) ?></a>
        <?php } else { ?>
            <a href="<?= e($url) ?>"><?= e($texto) ?></a>
        <?php } ?>
    <?php } ?>
</nav>
