<?php
// Topo das páginas de treinador: linha de navegação e título.
// A página define antes $separador (a página onde estamos), $titulo e $descricao.
$separadores = array(
    'treinador_aulas.php'         => 'Minhas aulas',
    'treinador_pt.php'            => 'Sessões de PT',
    'treinador_avaliacoes.php'    => 'Avaliações físicas',
    'treinador_planos.php'        => 'Planos de treino',
    'treinador_certificacoes.php' => 'Certificações'
);
drawTopoArea($separadores, $separador, $titulo, $descricao);
?>
