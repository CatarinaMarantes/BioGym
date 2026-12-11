<?php
// O membro marca uma sessão de personal training de 1 hora
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../database/sessao_pt.php';

iniciarAction('MEMBRO'); // só por POST, com token CSRF e papel de membro

$idTreinador = postInt('idTreinador');
$data        = post('data');
$inicio      = post('horaInicio');

// Volta ao calendário do mesmo treinador e da mesma semana
$destino = 'membro_pt.php?treinador=' . $idTreinador . '&semana=' . postInt('semana');

// O calendário só mostra horas certas, das 8h às 20h, mas o pedido pode ser alterado
$erros = array();
if (!dataValida($data)) $erros[] = 'Data inválida.';
if (!preg_match('/^(08|09|1[0-9]|20):00$/', $inicio)) $erros[] = 'Hora inválida.';
terminarSeErros($erros, $destino);

// A sessão dura 1 hora: se começa às 09:00, acaba às 10:00
$horaFim = (int) substr($inicio, 0, 2) + 1;
$fim = ($horaFim < 10 ? '0' : '') . $horaFim . ':00';

try {
    $db = getDatabaseConnection();
    $treinador = getUtilizadorPorId($db, $idTreinador);
    if (!$treinador || !$treinador['ativo']) {
        $erro = 'Esse treinador não está disponível.';
    } else {
        $erro = criarSessaoPT($db, $_SESSION['id'], $idTreinador, $data, $inicio, $fim);
    }
} catch (PDOException $e) {
    $erro = 'Não foi possível marcar a sessão.';
}

terminar($erro, 'Sessão marcada. Fica pendente até o treinador a confirmar.', $destino);
