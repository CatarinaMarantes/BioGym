<?php
// Topo das páginas de administração: linha de navegação e título.
// A página define antes $separador (a página onde estamos), $titulo e $descricao.
$separadores = array(
    'admin_utilizadores.php'  => 'Utilizadores',
    'admin_aulas.php'         => 'Aulas',
    'admin_modalidades.php'   => 'Modalidades',
    'admin_espacos.php'       => 'Salas e equipamentos',
    'admin_certificacoes.php' => 'Certificações'
);
drawTopoArea($separadores, $separador, $titulo, $descricao);
?>
