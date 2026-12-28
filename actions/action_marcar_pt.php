<?php
// =====================================================================
// actions/action_marcar_pt.php: O MEMBRO MARCA UMA SESSÃO DE PERSONAL TRAINING
// Chamado pelo botão «Marcar» em membro_pt.php, que envia a data e a hora de início.
// A sessão fica PENDENTE até o treinador a confirmar.
// =====================================================================

require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/sessao_pt.php';

// verificações de segurança
iniciarAction('MEMBRO'); // só por POST, com token CSRF e papel de membro
//lê o que o formulário enviou
$data   = post('data');
$inicio = post('horaInicio');

// Volta à página, no mesmo dia
$destino = 'membro_pt.php?data=' . urlencode($data);

// O formulário só mostra horas certas, das 8h às 20h, mas o pedido pode ser alterado
// volta a validar os dados, para não gravar nada inválido na base de dados
// (a expressão regular aceita 08:00, 09:00, 10:00 a 19:00 e 20:00)
$erros = array();
if (!dataValida($data)) $erros[] = 'Data inválida.';
if (!preg_match('/^(08|09|1[0-9]|20):00$/', $inicio)) $erros[] = 'Hora inválida.';
terminarSeErros($erros, $destino); // se houver erros, pára aqui e volta à página

// A sessão dura 1 hora: se começa às 09:00, acaba às 10:00
$fim = date('H:i', strtotime($inicio . ' +1 hour'));

// grava na base de dados
try {
    $db = getDatabaseConnection();
    // A marcação é sempre com o treinador do membro (o pedido não escolhe o treinador)
    $treinador = getTreinadorDoMembro($db, $_SESSION['id']);
    if (!$treinador) {
        $erro = 'Ainda não tens um treinador atribuído.';
    } else {
        // criarSessaoPT verifica se a hora ainda está livre e se é no futuro; devolve null ou o erro
        $erro = criarSessaoPT($db, $_SESSION['id'], $treinador['id'], $data, $inicio, $fim);
    }
} catch (PDOException $e) {
    $erro = 'Não foi possível marcar a sessão.';
}
// guarda a mensagem e volta à página, no mesmo dia
terminar($erro, 'Sessão marcada. Fica pendente até o treinador a confirmar.', $destino);
