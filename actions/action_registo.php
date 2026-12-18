<?php
// =====================================================================
// actions/action_registo.php: CRIA UMA CONTA DE MEMBRO
// Recebe o formulário de registo.php (POST), valida tudo no servidor e,
// se estiver tudo bem, cria o utilizador com o papel MEMBRO (criarMembro).
// Se houver erros, volta ao registo com as mensagens e com o que a pessoa tinha escrito.
// =====================================================================
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/utilizador.php';

verify_csrf(); // recusa o pedido se o token não for o da sessão

// Lê os campos do formulário (post() tira os espaços das pontas)
$nome           = post('nome');
$email          = strtolower(post('email')); // maiúsculas e minúsculas contam como o mesmo email
$telemovel      = post('telemovel');
$dataNascimento = post('dataNascimento');
$password       = postPassword('password');
$confirmacao    = postPassword('confirmacao');

// Validação no servidor: a validação do HTML pode ser contornada
// (o required e o type="email" do formulário ajudam, mas qualquer pessoa pode enviar o pedido sem eles)
// Junta todos os erros numa lista, para os mostrar de uma vez
$erros = array();
if ($nome === '') $erros[] = 'O nome é obrigatório.';
// Email: texto sem espaços, um @, e um domínio com pelo menos um ponto (ex.: ana@gmail.com)
if (!preg_match('/^[^@\s]+@[^@\s]+\.[^@\s]+$/', $email)) $erros[] = 'Email inválido.';
// Telemóvel: ^9 = começa por 9; [0-9]{8} = mais 8 dígitos; $ = e acaba aí (9 dígitos no total)
if (!preg_match('/^9[0-9]{8}$/', $telemovel)) $erros[] = 'O telemóvel deve ter 9 dígitos e começar por 9.';
// Idade mínima para ser membro: quem nasceu depois desta data ainda não tem 16 anos
$dataLimite = date('Y-m-d', strtotime('-16 years'));
// Idade máxima aceite (100 anos): evita datas impossíveis, como um ano de 1800
$dataMaisAntiga = date('Y-m-d', strtotime('-100 years'));
// As datas estão no formato AAAA-MM-DD, por isso podem ser comparadas como texto com < e >
if (!dataValida($dataNascimento)) {
    $erros[] = 'Data de nascimento inválida.';
} elseif ($dataNascimento > $dataLimite) {
    $erros[] = 'Tens de ter pelo menos 16 anos para te registares.';
} elseif ($dataNascimento < $dataMaisAntiga) {
    $erros[] = 'Data de nascimento inválida: confirma o ano.';
}
if (strlen($password) < 8) $erros[] = 'A palavra-passe deve ter pelo menos 8 caracteres.';
if ($password !== $confirmacao) $erros[] = 'As palavras-passe não coincidem.';
// Só vai à base de dados se os dados estiverem bem
if (empty($erros)) {
    try {
        $db = getDatabaseConnection();
        if (emailExiste($db, $email)) {
            $erros[] = 'Já existe uma conta com esse email.';
        } else {
            // Cria o Utilizador (com password_hash) e o Membro, e sorteia-lhe um treinador
            criarMembro($db, $nome, $email, $telemovel, $password, $dataNascimento);
        }
    } catch (PDOException $e) {
        $erros[] = 'Não foi possível criar a conta.';
    }
}

if (!empty($erros)) {
    // Guarda o que foi escrito (nunca as palavras-passe) para repor no formulário
    // (registo.php lê $_SESSION['formRegisto'] e volta a preencher os campos)
    $_SESSION['formRegisto'] = array(
        'nome' => $nome, 'email' => $email, 'telemovel' => $telemovel, 'dataNascimento' => $dataNascimento
    );
    terminarSeErros($erros, 'registo.php'); // guarda as mensagens de erro e volta ao registo
}

// Correu bem: mensagem de sucesso e vai para o login (a conta não fica logo com sessão iniciada)
terminar(null, 'Conta criada com sucesso. Já podes entrar.', 'login.php');
