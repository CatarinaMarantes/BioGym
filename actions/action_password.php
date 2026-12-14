<?php
// Alteração da palavra-passe de quem tem sessão iniciada (qualquer papel)
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/utilizador.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirecionar('perfil.php');
verificarCsrf();
requerLogin();

$atual       = postPassword('passwordAtual');
$nova        = postPassword('passwordNova');
$confirmacao = postPassword('confirmacao');

$erros = array();
if (strlen($nova) < 8) $erros[] = 'A nova palavra-passe deve ter pelo menos 8 caracteres.';
if ($nova !== $confirmacao) $erros[] = 'As novas palavras-passe não coincidem.';
if ($nova === $atual) $erros[] = 'A nova palavra-passe tem de ser diferente da atual.';
terminarSeErros($erros, 'perfil.php?alterar_password=1'); // volta ao formulário aberto

$erro = null;
try {
    $db = getDatabaseConnection();
    $utilizador = getUtilizadorPorId($db, $_SESSION['id']);
    if (password_verify($atual, $utilizador['passwordHash'])) {
        alterarPassword($db, $_SESSION['id'], $nova);
        // Novo código de sessão depois de mudar a palavra-passe (ver o comentário em action_login.php)
        session_regenerate_id(true);
    } else {
        $erro = 'A palavra-passe atual está incorreta.';
    }
} catch (PDOException $e) {
    $erro = 'Não foi possível alterar a palavra-passe.';
}
terminar($erro, 'Palavra-passe alterada.', $erro === null ? 'perfil.php' : 'perfil.php?alterar_password=1');
