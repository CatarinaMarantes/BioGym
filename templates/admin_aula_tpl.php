<?php

$titulo = 'Gestão de aulas';
$descricao = 'Dados da aula, membros inscritos e ações.';
include __DIR__ . '/admin_separadores_tpl.php';
// Verifica se a aula ainda pode ser alterada: só se não estiver cancelada e ainda não tiver começado.
$futura = !$a['cancelada'] && !aulaJaComecou($a);

// Estado da aula em texto
if ($a['cancelada']) {
    $estado = 'Cancelada';
} elseif (aulaJaComecou($a)) {
    $estado = 'Realizada';
} else {
    $estado = 'Agendada';
}
?>

<p><a href="admin_aulas.php">← Voltar às aulas</a></p>

<!-- Página simples: só os dados, sem cartões -->
<h2><?= e($a['modalidade']) ?></h2>

<p><strong>Nível:</strong> <?= e(nomeNivel($a['nivel'])) ?></p>
<p><strong>Estado:</strong> <?= e($estado) ?></p>
<p><strong>Data:</strong> <time datetime="<?= e($a['data']) ?>"><?= formatarData($a['data']) ?></time></p>
<p><strong>Horário:</strong> <?= e($a['horaInicio']) ?>–<?= e($a['horaFim']) ?></p>
<p><strong>Sala:</strong> <?= e($a['sala']) ?> (<?= e($a['capacidadeSala']) ?> lugares)</p>
<p><strong>Treinador:</strong> <?= e($a['treinador']) ?></p>
<p><strong>Inscritos:</strong> <?= e($a['totalInscritos']) ?> / <?= e($a['lotacao']) ?></p>
<?php if ($a['totalNotas'] > 0) { ?>
    <p><strong>Avaliação média:</strong> <?= e(number_format($a['mediaAula'], 1, ',', '')) ?> / 5 (<?= e($a['totalNotas']) ?>)</p>
<?php } ?>

<h3>Membros inscritos</h3>
<?php if (empty($inscritos)) { ?>
    <p>Sem membros inscritos.</p>
<?php } else { ?>
    <ul>
        <?php foreach ($inscritos as $m) { ?>
            <li><?= e($m['nome']) ?></li>
        <?php } ?>
    </ul>
<?php } ?>

<h3>Ações</h3>
<?php if ($futura) { ?>
    <div class="acoes">
        <a href="admin_aulas.php?editar=<?= e($a['id']) ?>" class="botao-secundario">Editar</a>
        <?php drawFormAcao('actions/action_cancelar_aula.php', array('idAula' => $a['id']), 'Cancelar aula', 'botao-perigo'); ?>
        <?php if ($a['totalRegistos'] == 0) {
            drawFormAcao('actions/action_apagar_aula.php', array('idAula' => $a['id']), 'Apagar aula', 'botao-perigo');
        } ?>
    </div>
<?php } else { ?>
    <p>Esta aula já começou ou foi cancelada: não pode ser alterada.</p>
<?php } ?>
