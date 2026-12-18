<?php
// =====================================================================
// actions/action_marcar_avaliacao.php: O MEMBRO MARCA UMA AVALIAÇÃO FÍSICA
// É igual a action_marcar_pt.php, mas para avaliações físicas (membro_avaliacoes.php).
// A avaliação fica PENDENTE até o treinador a confirmar; depois de feita, o treinador
// regista as medições e atribui um plano de treino.
// =====================================================================
// O membro marca uma avaliação física de 1 hora
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/avaliacao.php';

iniciarAction('MEMBRO'); // só por POST, com token CSRF e papel de membro

// O que o botão «Marcar» do calendário enviou (campos escondidos)
$data        = post('data');
$inicio      = post('horaInicio');

// Volta ao calendário da mesma semana
$destino = 'membro_avaliacoes.php?semana=' . postInt('semana');

// O calendário só mostra horas certas, das 8h às 20h, mas o pedido pode ser alterado
$erros = array();
if (!dataValida($data)) $erros[] = 'Data inválida.';
if (!preg_match('/^(08|09|1[0-9]|20):00$/', $inicio)) $erros[] = 'Hora inválida.';
terminarSeErros($erros, $destino); // se houver erros, pára aqui e volta ao calendário

// A avaliação dura 1 hora: se começa às 09:00, acaba às 10:00
$horaFim = (int) substr($inicio, 0, 2) + 1;
$fim = ($horaFim < 10 ? '0' : '') . $horaFim . ':00'; // zero à esquerda: 9 -> '09:00'

try {
    $db = getDatabaseConnection();
    // A marcação é sempre com o treinador do membro (o pedido não escolhe o treinador)
    $treinador = getTreinadorDoMembro($db, $_SESSION['id']);
    if (!$treinador) {
        $erro = 'Ainda não tens um treinador atribuído.';
    } else {
        // marcarAvaliacao verifica se a hora está livre e é no futuro; devolve null ou o erro
        $erro = marcarAvaliacao($db, $_SESSION['id'], $treinador['id'], $data, $inicio, $fim);
    }
} catch (PDOException $e) {
    $erro = 'Não foi possível marcar a avaliação.';
}

terminar($erro, 'Avaliação marcada. Fica pendente até o treinador a confirmar.', $destino);
