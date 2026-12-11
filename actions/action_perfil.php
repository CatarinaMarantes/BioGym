<?php
// Atualiza o perfil de quem tem sessão iniciada (qualquer papel)
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/utilizador.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirecionar('perfil.php');
verificarCsrf();
requerLogin();

$nome      = post('nome');
$telemovel = post('telemovel');
$biografia = post('biografia'); // só os treinadores têm este campo

$erros = array();
if ($nome === '') $erros[] = 'O nome é obrigatório.';
if (!preg_match('/^9[0-9]{8}$/', $telemovel)) $erros[] = 'O telemóvel deve ter 9 dígitos e começar por 9.';
if (strlen($biografia) > 500) $erros[] = 'A biografia não pode ter mais de 500 caracteres.';

// Fotografia: null = manter, '' = remover, outro valor = nova imagem
$foto = null;
if (post('removerFoto') === '1') {
    $foto = '';
}
if (isset($_FILES['fotografia']) && $_FILES['fotografia']['error'] !== UPLOAD_ERR_NO_FILE) {
    $ficheiro = $_FILES['fotografia'];
    if ($ficheiro['error'] !== UPLOAD_ERR_OK) {
        $erros[] = 'Não foi possível carregar a fotografia.';
    } elseif ($ficheiro['size'] > 1000000) {
        $erros[] = 'A fotografia não pode ter mais de 1 MB.';
    } elseif (!is_uploaded_file($ficheiro['tmp_name'])) {
        // Proteção: confirma que o ficheiro veio mesmo do formulário (foi enviado por
        // HTTP POST) e não é um ficheiro do servidor indicado por um atacante
        $erros[] = 'Ficheiro inválido.';
    } else {
        // Lê os bytes da imagem, que são guardados na base de dados (coluna fotografia)
        $dados = file_get_contents($ficheiro['tmp_name']);
        // Proteção: o nome do ficheiro e o tipo enviados pelo browser podem ser falsos
        // (um ficheiro PHP chamado foto.jpg). tipoImagemFoto() lê o próprio conteúdo
        // e só aceita o ficheiro se for mesmo uma imagem JPEG, PNG ou WebP.
        if (tipoImagemFoto($dados) === null) {
            $erros[] = 'A fotografia tem de ser uma imagem JPEG, PNG ou WebP.';
        } else {
            $foto = $dados;
        }
    }
}

terminarSeErros($erros, 'perfil.php');

$erro = null;
try {
    $db = getDatabaseConnection();
    atualizarPerfil($db, $_SESSION['id'], $nome, $telemovel, $foto);
    if (temPapel('TREINADOR')) atualizarBiografia($db, $_SESSION['id'], $biografia);
} catch (PDOException $e) {
    $erro = 'Não foi possível atualizar o perfil.';
}
terminar($erro, 'Perfil atualizado.', 'perfil.php');
