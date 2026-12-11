<?php
// Devolve a fotografia de perfil de um utilizador.
// As fotografias dos treinadores ativos são públicas (aparecem na página Treinadores);
// as dos outros utilizadores só se veem com sessão iniciada.
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/utilizador.php';

$id = isset($_GET['id']) && is_string($_GET['id']) && ctype_digit($_GET['id']) ? (int) $_GET['id'] : 0;
$dados = null;
try {
    $db = getDatabaseConnection();
    $utilizador = $id > 0 ? getUtilizadorPorId($db, $id) : false;
    $treinadorAtivo = $utilizador && $utilizador['ativo'] && treinadorExiste($db, $id);
    if ($utilizador && (isset($_SESSION['id']) || $treinadorAtivo)) $dados = getFotografia($db, $id);
} catch (PDOException $e) {
    $dados = null;
}
$tipo = $dados !== null ? tipoImagemFoto($dados) : null;

if ($tipo === null) die(); // sem fotografia (ou sem permissão): não devolve nada

// Diz ao browser que a resposta é uma imagem, e de que tipo
header('Content-Type: ' . $tipo);
// Proteção: proíbe o browser de "adivinhar" outro tipo para este conteúdo
// (por exemplo, tratar como página HTML com código malicioso um ficheiro enviado como foto)
header('X-Content-Type-Options: nosniff');
echo $dados;
