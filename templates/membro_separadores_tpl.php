<?php
// Topo das páginas de membro: linha de navegação e título.
// A página define antes $separador (a página onde estamos), $titulo e $descricao.
$separadores = array(
    'membro_aulas.php'      => 'As minhas aulas',
    'membro_pt.php'         => 'Personal training',
    'membro_avaliacoes.php' => 'Avaliações físicas',
    'membro_plano.php'      => 'Plano de treino'
);
drawTopoArea($separadores, $separador, $titulo, $descricao);
?>
