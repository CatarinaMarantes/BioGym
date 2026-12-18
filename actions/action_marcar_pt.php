<?php
// =====================================================================
// actions/action_marcar_pt.php: O MEMBRO MARCA UMA SESSÃO DE PERSONAL TRAINING
// Chamado pelo botão «Marcar» de um bloco livre do calendário em membro_pt.php.
// O botão envia a data, a hora de início e a semana do calendário (campos escondidos).
// A sessão fica PENDENTE até o treinador a confirmar.
// =====================================================================
// O membro marca uma sessão de personal training de 1 hora
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/sessao_pt.php';

// verificações de segurança
iniciarAction('MEMBRO'); // só por POST, com token CSRF e papel de membro
//lê o que o botão enviou
$idTreinador = postInt('idTreinador');

$data        = post('data');
$inicio      = post('horaInicio');

// Volta ao calendário da mesma semana
$destino = 'membro_pt.php?semana=' . postInt('semana');

// O calendário só mostra horas certas, das 8h às 20h, mas o pedido pode ser alterado
// volta a validar os dados, para não gravar nada inválido na base de dados
// (a expressão regular aceita 08:00, 09:00, 10:00 a 19:00 e 20:00)
$erros = array();
if (!dataValida($data)) $erros[] = 'Data inválida.';
if (!preg_match('/^(08|09|1[0-9]|20):00$/', $inicio)) $erros[] = 'Hora inválida.';
terminarSeErros($erros, $destino); // se houver erros, pára aqui e volta ao calendário

// A sessão dura 1 hora: se começa às 09:00, acaba às 10:00
// calcula a hora de fim
// substr($inicio, 0, 2) tira os 2 primeiros caracteres ('09'), (int) passa a número (9), +1 = 10
$horaFim = (int) substr($inicio, 0, 2) + 1;
$fim = ($horaFim < 10 ? '0' : '') . $horaFim . ':00'; // põe o zero à esquerda se for preciso: 9 -> '09:00'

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
// guarda a mensagem e volta ao calendário do mesmo treinador e da mesma semana
terminar($erro, 'Sessão marcada. Fica pendente até o treinador a confirmar.', $destino);
