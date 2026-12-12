<?php
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/utilizador.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirecionar('registo.php');
verificarCsrf();

$nome           = post('nome');
$email          = strtolower(post('email')); // maiúsculas e minúsculas contam como o mesmo email
$telemovel      = post('telemovel');
$dataNascimento = post('dataNascimento');
$password       = postPassword('password');
$confirmacao    = postPassword('confirmacao');

// Validação no servidor: a validação do HTML pode ser contornada
$erros = array();
if ($nome === '') $erros[] = 'O nome é obrigatório.';
// Email: texto sem espaços, um @, e um domínio com pelo menos um ponto (ex.: ana@gmail.com)
if (!preg_match('/^[^@\s]+@[^@\s]+\.[^@\s]+$/', $email)) $erros[] = 'Email inválido.';
if (!preg_match('/^9[0-9]{8}$/', $telemovel)) $erros[] = 'O telemóvel deve ter 9 dígitos e começar por 9.';
// Idade mínima para ser membro: quem nasceu depois desta data ainda não tem 16 anos
$dataLimite = date('Y-m-d', strtotime('-16 years'));
// Idade máxima aceite (100 anos): evita datas impossíveis, como um ano de 1800
$dataMaisAntiga = date('Y-m-d', strtotime('-100 years'));
if (!dataValida($dataNascimento)) {
    $erros[] = 'Data de nascimento inválida.';
} elseif ($dataNascimento > $dataLimite) {
    $erros[] = 'Tens de ter pelo menos 16 anos para te registares.';
} elseif ($dataNascimento < $dataMaisAntiga) {
    $erros[] = 'Data de nascimento inválida: confirma o ano.';
}
if (strlen($password) < 8) $erros[] = 'A palavra-passe deve ter pelo menos 8 caracteres.';
if ($password !== $confirmacao) $erros[] = 'As palavras-passe não coincidem.';
if (empty($erros)) {
    try {
        $db = getDatabaseConnection();
        if (emailExiste($db, $email)) {
            $erros[] = 'Já existe uma conta com esse email.';
        } else {
            criarMembro($db, $nome, $email, $telemovel, $password, $dataNascimento);
        }
    } catch (PDOException $e) {
        $erros[] = 'Não foi possível criar a conta.';
    }
}

if (!empty($erros)) {
    // Guarda o que foi escrito (nunca as palavras-passe) para repor no formulário
    $_SESSION['formRegisto'] = array(
        'nome' => $nome, 'email' => $email, 'telemovel' => $telemovel, 'dataNascimento' => $dataNascimento
    );
    terminarSeErros($erros, 'registo.php');
}

terminar(null, 'Conta criada com sucesso. Já podes entrar.', 'login.php');
