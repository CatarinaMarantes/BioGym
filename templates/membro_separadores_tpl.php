<?php
// Topo das páginas de membro: linha de navegação e título.
// A página define antes $separador (a página onde estamos), $titulo e $descricao.
// É incluído no início dos 4 templates da área de membro, para não repetir este código.
// $separadores: array(ficheiro => texto do link), na ordem em que aparecem
$separadores = array(
    'membro_aulas.php'      => 'As minhas aulas',
    'membro_pt.php'         => 'Personal training',
    'membro_avaliacoes.php' => 'Avaliações físicas',
    'membro_plano.php'      => 'Plano de treino'
);
// drawTopoArea (templates/common.php) desenha os links, marca o atual com class="atual",
// e depois o título e a descrição
drawTopoArea($separadores, $separador, $titulo, $descricao);
?>
