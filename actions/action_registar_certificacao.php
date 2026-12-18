<?php
// O treinador regista uma certificação (fica por validar até um administrador a aprovar)
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/certificacao.php';

iniciarAction('TREINADOR'); // só por POST, com token CSRF e papel de treinador

$destino      = 'treinador_certificacoes.php';
$idModalidade = postInt('idModalidade');
$nome         = post('nome');
$entidade     = post('entidade');
$data         = post('dataObtencao');

$erros = array();
if ($idModalidade === 0) $erros[] = 'Escolha uma modalidade.';
if ($nome === '') $erros[] = 'O nome da certificação é obrigatório.';
if ($entidade === '') $erros[] = 'A entidade emissora é obrigatória.';
if (!dataValida($data) || $data > date('Y-m-d')) $erros[] = 'Data de obtenção inválida (não pode ser futura).';
terminarSeErros($erros, $destino);

try {
    $db = getDatabaseConnection();
    $erro = criarCertificacao($db, $_SESSION['id'], $idModalidade, $nome, $entidade, $data);
} catch (PDOException $e) {
    $erro = 'Não foi possível registar a certificação.';
}

terminar($erro, 'Certificação registada. Fica pendente até ser validada por um administrador.', $destino);
