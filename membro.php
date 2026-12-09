<?php
// Área de membro — uma secção de cada vez, escolhida por ?sec=
require_once __DIR__ . '/utils/session.php';
require_once __DIR__ . '/database/connection.php';
require_once __DIR__ . '/database/aula.php';
require_once __DIR__ . '/database/gestao.php';
require_once __DIR__ . '/templates/common.php';

requerPapel('MEMBRO');

$db = getDatabaseConnection();

// chave => array(separador, título, descrição, função que desenha a secção)
$seccoes = array(
    'aulas' => array('As minhas aulas', 'As minhas aulas', 'Consulta e gere as tuas inscrições.', 'secAulas'),
    'pt' => array('Personal training', 'Personal Training', 'Agenda sessões individuais com os nossos treinadores.', 'secPT'),
    'avaliacoes' => array('Avaliações físicas', 'Avaliações físicas', 'As medições registadas pelos treinadores ao longo do tempo.', 'secAvaliacoes'),
    'plano' => array('Plano de treino', 'Plano de treino', 'Os exercícios, séries e repetições do teu plano atual.', 'secPlano')
);

$sec = isset($_GET['sec']) && isset($seccoes[$_GET['sec']]) ? $_GET['sec'] : 'aulas';

drawHeader($seccoes[$sec][1]);
drawCabecalhoPagina('Área de membro', $seccoes[$sec][1], $seccoes[$sec][2]);
drawSeparadores('/membro.php', $seccoes, $sec);
$seccoes[$sec][3]($db);
drawFooter();

// ---------------------------------------------------------------------
// Secções
// ---------------------------------------------------------------------

function secAulas($db) {
$inscricoes = getInscricoesMembro($db, $_SESSION['id']);

// Próximas: inscrição ativa numa aula que ainda não começou. Resto: histórico.
$proximas = array();
$historico = array();
foreach ($inscricoes as $inscricao) {
    if ($inscricao['estado'] === 'ATIVA' && dataHoraNoFuturo($inscricao['data'], $inscricao['horaInicio'])) {
        $proximas[] = $inscricao;
    } else {
        $historico[] = $inscricao;
    }
}
$historico = array_reverse($historico);
?>

<section class="bloco">
    <h2>Próximas aulas</h2>
    <?php if (empty($proximas)) { ?>
        <p class="vazio">Não tens inscrições em aulas futuras. <a href="/aulas.php">Ver aulas disponíveis</a>.</p>
    <?php } else { ?>
        <div class="tabela-scroll">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Modalidade</th>
                        <th>Data</th>
                        <th>Horário</th>
                        <th>Treinador</th>
                        <th>Sala</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($proximas as $i) { ?>
                        <tr>
                            <td><?= e($i['modalidade']) ?></td>
                            <td><time datetime="<?= e($i['data']) ?>"><?= formatarData($i['data']) ?></time></td>
                            <td><?= e($i['horaInicio']) ?>–<?= e($i['horaFim']) ?></td>
                            <td><?= e($i['treinador']) ?></td>
                            <td><?= e($i['sala']) ?></td>
                            <td><?php drawFormAcao('/actions/action_gestao.php', array('op' => 'cancelar', 'idAula' => $i['idAula'], 'origem' => 'minhas_aulas'), 'Cancelar', 'botao-perigo'); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>

<section class="bloco">
    <h2>Histórico</h2>
    <?php if (empty($historico)) { ?>
        <p class="vazio">Ainda não tens aulas no histórico.</p>
    <?php } else { ?>
        <div class="tabela-scroll">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Modalidade</th>
                        <th>Data</th>
                        <th>Horário</th>
                        <th>Treinador</th>
                        <th>Estado</th>
                        <th>Avaliação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($historico as $i) {
                        $inscrita = $i['estado'] === 'ATIVA' && !$i['cancelada'];
                        $presente = $i['presente'] !== null && (int) $i['presente'] === 1;
                        $terminou = dataHoraJaComecou($i['data'], $i['horaFim']);
                        $avaliada = $i['notaAula'] !== null; ?>
                        <tr>
                            <td><?= e($i['modalidade']) ?></td>
                            <td><time datetime="<?= e($i['data']) ?>"><?= formatarData($i['data']) ?></time></td>
                            <td><?= e($i['horaInicio']) ?>–<?= e($i['horaFim']) ?></td>
                            <td><?= e($i['treinador']) ?></td>
                            <td>
                                <?php if ($i['cancelada']) {
                                    drawEstado('Aula cancelada', 'erro');
                                } elseif ($i['estado'] === 'CANCELADA') {
                                    drawEstado('Inscrição cancelada', 'erro');
                                } elseif ($i['presente'] === null) {
                                    drawEstado('Presença por registar', 'aviso');
                                } elseif ($presente) {
                                    drawEstado('Presente', 'sucesso');
                                } else {
                                    drawEstado('Faltou', 'erro');
                                } ?>
                            </td>
                            <td>
                                <?php if (!$inscrita || !$terminou || !$presente) { ?>
                                    <span class="nota-tabela">—</span>
                                <?php } elseif ($avaliada) { ?>
                                    Aula <?= e($i['notaAula']) ?>/5 · Treinador <?= e($i['notaTreinador']) ?>/5
                                    <?php if ($i['comentario']) { ?>
                                        <br><span class="nota-tabela">«<?= e($i['comentario']) ?>»</span>
                                    <?php } ?>
                                <?php } else { ?>
                                    <details class="avaliar">
                                        <summary>Avaliar</summary>
                                        <form action="/actions/action_gestao.php" method="post">
                                            <?php drawCsrf(); ?>
                                            <input type="hidden" name="op" value="avaliar_aula">
                                            <input type="hidden" name="idAula" value="<?= e($i['idAula']) ?>">
                                            <?php drawNota('notaAula', 'Aula (1 a 5)'); ?>
                                            <?php drawNota('notaTreinador', 'Treinador (1 a 5)'); ?>
                                            <label for="comentario-<?= e($i['idAula']) ?>">Comentário (opcional)</label>
                                            <textarea id="comentario-<?= e($i['idAula']) ?>" name="comentario" rows="3" maxlength="500"></textarea>
                                            <button type="submit" class="botao">Enviar avaliação</button>
                                        </form>
                                    </details>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>
<?php }

function secPT($db) {
$treinadores = getTreinadores($db, $_SESSION['id']);

// Treinador e semana escolhidos (vêm no URL, ex.: ?sec=pt&treinador=2&semana=1)
$idTreinador = isset($_GET['treinador']) ? (int) $_GET['treinador'] : 0;
$semana = isset($_GET['semana']) ? (int) $_GET['semana'] : 0;
if ($semana < 0 || $semana > 3) $semana = 0;   // só deixa ver 4 semanas


// As sessões de PT deste membro (para as tabelas "Próximas sessões" e "Histórico")
$sessoes = getSessoesMembro($db, $_SESSION['id']);

// Próximas: pendentes ou confirmadas que ainda não começaram. Resto: histórico.
$proximas = array();
$historico = array();
foreach ($sessoes as $s) {
    if (in_array($s['estado'], array('PENDENTE', 'CONFIRMADA')) && dataHoraNoFuturo($s['data'], $s['horaInicio'])) {
        $proximas[] = $s;
    } else {
        $historico[] = $s;
    }
}
$historico = array_reverse($historico);
?>

<section class="formulario largo">
    <h2>Marcar sessão</h2>
    <?php if (empty($treinadores)) { ?>
        <p>Não existem treinadores disponíveis.</p>
    <?php } else { ?>
        <!-- 1.º passo: escolher o treinador (uma ligação para cada um) -->
        <p>Escolhe o treinador:</p>
        <div class="escolher-treinador">
            <?php foreach ($treinadores as $t) {
                // O treinador escolhido fica com o botão verde
                $classe = $t['id'] == $idTreinador ? 'botao' : 'botao-secundario'; ?>
                <a class="<?= $classe ?>" href="/membro.php?sec=pt&treinador=<?= e($t['id']) ?>"><?= e($t['nome']) ?></a>
            <?php } ?>
        </div>

        <!-- 2.º passo: escolher um bloco livre no calendário -->
        <?php if ($idTreinador > 0) drawCalendarioPT($db, $idTreinador, $semana); ?>
    <?php } ?>
</section>

<section class="bloco">
    <h2>Próximas sessões</h2>
    <?php if (empty($proximas)) { ?>
        <p class="vazio">Não tens sessões agendadas.</p>
    <?php } else { ?>
        <div class="tabela-scroll">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Horário</th>
                        <th>Treinador</th>
                        <th>Estado</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($proximas as $s) {
                        $estado = estadoSessaoPT($s['estado']); ?>
                        <tr>
                            <td><time datetime="<?= e($s['data']) ?>"><?= formatarData($s['data']) ?></time></td>
                            <td><?= e($s['horaInicio']) ?>–<?= e($s['horaFim']) ?></td>
                            <td>
                                <?= e($s['treinador']) ?>
                                <?php if ($s['tipo'] === 'AVALIACAO') drawEstado('Avaliação física', 'neutro'); ?>
                            </td>                            
                            <td><?php drawEstado($estado[0], $estado[1]); ?></td>
                            <td><?php drawFormAcao('/actions/action_gestao.php', array('op' => 'pt_cancelar', 'idSessao' => $s['id']), 'Cancelar', 'botao-perigo'); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>

<section class="bloco">
    <h2>Histórico</h2>
    <?php if (empty($historico)) { ?>
        <p class="vazio">Ainda não tens sessões no histórico.</p>
    <?php } else { ?>
        <div class="tabela-scroll">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Horário</th>
                        <th>Treinador</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($historico as $s) {
                        $estado = estadoSessaoPT($s['estado']); ?>
                        <tr>
                            <td><time datetime="<?= e($s['data']) ?>"><?= formatarData($s['data']) ?></time></td>
                            <td><?= e($s['horaInicio']) ?>–<?= e($s['horaFim']) ?></td>
                            <td>
                                <?= e($s['treinador']) ?>
                                <?php if ($s['tipo'] === 'AVALIACAO') drawEstado('Avaliação física', 'neutro'); ?>
                            </td>
                            <td><?php drawEstado($estado[0], $estado[1]); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>
<?php }

// Calendário de uma semana (segunda a domingo, das 8h às 21h) em blocos de 1 hora.
// Cada bloco livre é um pequeno formulário que marca a sessão (op=marcar).
// Um bloco está ocupado se o treinador tiver aula ou sessão nessa hora,
// ou se o próprio membro já tiver outra aula ou sessão.
function drawCalendarioPT($db, $idTreinador, $semana) {
$segunda = strtotime('monday this week +' . ($semana * 7) . ' days');
$dias = array('Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom');
?>
<div class="semanas">
    <?php if ($semana > 0) { ?>
        <a class="botao-secundario" href="/membro.php?sec=pt&treinador=<?= e($idTreinador) ?>&semana=<?= $semana - 1 ?>">← Semana anterior</a>
    <?php } ?>
    <strong>Semana de <?= date('d/m', $segunda) ?> a <?= date('d/m', strtotime('+6 days', $segunda)) ?></strong>
    <?php if ($semana < 3) { ?>
        <a class="botao-secundario" href="/membro.php?sec=pt&treinador=<?= e($idTreinador) ?>&semana=<?= $semana + 1 ?>">Semana seguinte →</a>
    <?php } ?>
</div>

<div class="tabela-scroll">
    <table class="calendario">
        <thead>
            <tr>
                <th>Hora</th>
                <?php for ($d = 0; $d < 7; $d++) { ?>
                    <th><?= $dias[$d] ?><br><?= date('d/m', strtotime('+' . $d . ' days', $segunda)) ?></th>
                <?php } ?>
            </tr>
        </thead>
        <tbody>
            <?php for ($h = 8; $h < 21; $h++) {
                $inicio = sprintf('%02d:00', $h);
                $fim = sprintf('%02d:00', $h + 1); ?>
                <tr>
                    <th><?= $inicio ?></th>
                    <?php for ($d = 0; $d < 7; $d++) {
                        $data = date('Y-m-d', strtotime('+' . $d . ' days', $segunda));

                        if (!dataHoraNoFuturo($data, $inicio)) { ?>
                            <td class="bloco-passado">–</td>
                        <?php } elseif (treinadorOcupado($db, $idTreinador, $data, $inicio, $fim)) { ?>
                            <td class="bloco-ocupado">Ocupado</td>
                        <?php } elseif (membroOcupado($db, $_SESSION['id'], $data, $inicio, $fim)) { ?>
                            <td class="bloco-ocupado">Tens outra marcação</td>
                        <?php } else { ?>
                            <td class="bloco-livre">
                                <?php drawFormAcao('/actions/action_gestao.php', array(
                                    'op' => 'marcar', 'idTreinador' => $idTreinador, 'semana' => $semana,
                                    'data' => $data, 'horaInicio' => $inicio, 'horaFim' => $fim
                                ), 'Marcar'); ?>
                            </td>
                        <?php }
                    } ?>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<p class="ajuda">A sessão fica pendente até o treinador a confirmar.</p>
<?php }

function secAvaliacoes($db) {
$avaliacoes = getAvaliacoesMembro($db, $_SESSION['id']);

// Mostra um valor opcional, ou um traço se não foi medido
function valorOuTraco($valor, $unidade) {
    return $valor === null ? '—' : e($valor) . ' ' . $unidade;
}
?>

<section class="bloco">
    <h2>Avaliações físicas</h2>
    <?php if (empty($avaliacoes)) { ?>
        <p class="vazio">Ainda não tens avaliações físicas registadas. Fala com um dos nossos treinadores.</p>
    <?php } else { ?>
        <div class="tabela-scroll">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Peso</th>
                        <th>Altura</th>
                        <th>IMC</th>
                        <th>Gordura</th>
                        <th>Cintura</th>
                        <th>Peito</th>
                        <th>Braço</th>
                        <th>Coxa</th>
                        <th>Treinador</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($avaliacoes as $a) { ?>
                        <tr>
                            <td><time datetime="<?= e($a['data']) ?>"><?= formatarData($a['data']) ?></time></td>
                            <td><?= e($a['peso']) ?> kg</td>
                            <td><?= e($a['altura']) ?> m</td>
                            <td><?= number_format(calcularImc($a['peso'], $a['altura']), 1, ',', '') ?></td>
                            <td><?= valorOuTraco($a['percentagemGordura'], '%') ?></td>
                            <td><?= valorOuTraco($a['perimetroCintura'], 'cm') ?></td>
                            <td><?= valorOuTraco($a['perimetroPeito'], 'cm') ?></td>
                            <td><?= valorOuTraco($a['perimetroBraco'], 'cm') ?></td>
                            <td><?= valorOuTraco($a['perimetroCoxa'], 'cm') ?></td>
                            <td><?= e($a['treinador']) ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>
<?php }

// Diferença com sinal e vírgula decimal (ex.: -2,3 ou +0,5)
function comSinal($valor) {
    return ($valor > 0 ? '+' : '') . number_format($valor, 1, ',', '');
}

function secPlano($db) {
$avaliacoes = getAvaliacoesMembro($db, $_SESSION['id']);

// O plano de treino atual é o da avaliação mais recente
$plano = null;
$itens = array();
if (!empty($avaliacoes)) {
    $plano = getPlano($db, $avaliacoes[0]['idPlanoTreino']);
    $itens = getItensPlano($db, $plano['id']);
}

// O objetivo atual também é o da avaliação mais recente.
// O progresso compara a primeira avaliação (a última da lista) com a mais recente.
$atual = empty($avaliacoes) ? null : $avaliacoes[0];
$primeira = empty($avaliacoes) ? null : $avaliacoes[count($avaliacoes) - 1];
?>

<?php if ($atual) { ?>
<section class="bloco">
    <h2>Objetivo e progresso</h2>
    <?php if ($atual['objetivo']) {
        // Dias que faltam até ao prazo (negativo se já passou)
        $dias = (int) round((strtotime($atual['prazoObjetivo']) - strtotime(date('Y-m-d'))) / 86400); ?>
        <p>
            <strong><?= e($atual['objetivo']) ?></strong>
            · prazo <time datetime="<?= e($atual['prazoObjetivo']) ?>"><?= formatarData($atual['prazoObjetivo']) ?></time>
            <?php if ($dias >= 0) {
                drawEstado('Faltam ' . $dias . ' dias', 'aviso');
            } else {
                drawEstado('Prazo ultrapassado', 'erro');
            } ?>
        </p>
    <?php } else { ?>
        <p class="vazio">O teu treinador ainda não definiu um objetivo.</p>
    <?php } ?>

    <?php if (count($avaliacoes) > 1) { ?>
        <p>
            Desde a primeira avaliação (<?= formatarData($primeira['data']) ?>):
            peso <?= comSinal($atual['peso'] - $primeira['peso']) ?> kg
            <?php if ($atual['percentagemGordura'] !== null && $primeira['percentagemGordura'] !== null) { ?>
                · gordura <?= comSinal($atual['percentagemGordura'] - $primeira['percentagemGordura']) ?> %
            <?php } ?>
        </p>
    <?php } ?>
</section>
<?php } ?>

<section class="bloco">
    <h2>Plano de treino</h2>
    <?php if (!$plano) { ?>
        <p class="vazio">Ainda não tens um plano de treino atribuído.</p>
<?php } else { ?>
        <p>
            <strong><?= e($plano['nome']) ?></strong>
            <?php if ($plano['objetivo']) { ?> · <?= e($plano['objetivo']) ?><?php } ?>
            · <?= e($plano['frequenciaSemanal']) ?>× por semana · <?= e($plano['duracaoSemanas']) ?> semanas
        </p>
        <?php if (empty($itens)) { ?>
            <p class="vazio">Este plano ainda não tem exercícios.</p>
        <?php } else { ?>
            <div class="tabela-scroll">
                <table class="tabela">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Exercício</th>
                            <th>Séries</th>
                            <th>Repetições</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($itens as $item) { ?>
                            <tr>
                                <td><?= e($item['ordem']) ?></td>
                                <td><?= e($item['exercicio']) ?></td>
                                <td><?= e($item['series']) ?></td>
                                <td><?= e($item['repeticoes']) ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    <?php } ?>
</section>
<?php }
