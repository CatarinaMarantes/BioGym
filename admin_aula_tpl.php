<?php

$titulo = 'Gestão de aulas';
$descricao = 'Dados da aula, membros inscritos e ações.';
include __DIR__ . '/admin_separadores_tpl.php';
// Verifica se a aula ainda pode ser alterada: só se não estiver cancelada e ainda não tiver começado.
$futura = !$a['cancelada'] && !aulaJaComecou($a); 
?>

<p><a href="admin_aulas.php" class="botao-secundario">← Voltar às aulas</a></p>

<!-- Dois cartões lado a lado, como na página de um utilizador -->
<section class="grelha-aulas">
    <article class="cartao-aula">
        <?php drawIlustracaoAula($a['modalidade']); ?>
        <header>
            <h2><?= e($a['modalidade']) ?></h2>
            <span class="etiqueta-nivel"><?= e(nomeNivel($a['nivel'])) ?></span>
        </header>
        <ul class="detalhes">
            <li><strong>Data</strong> <span><time datetime="<?= e($a['data']) ?>"><?= formatarData($a['data']) ?></time></span></li>
            <li><strong>Horário</strong> <span><?= e($a['horaInicio']) ?>–<?= e($a['horaFim']) ?></span></li>
            <li><strong>Sala</strong> <span><?= e($a['sala']) ?> (<?= e($a['capacidadeSala']) ?> lugares)</span></li>
            <li><strong>Treinador</strong> <span><?= e($a['treinador']) ?></span></li>
            <li><strong>Inscritos</strong> <span><?= e($a['totalInscritos']) ?> / <?= e($a['lotacao']) ?></span></li>
            <?php if ($a['totalNotas'] > 0) { ?>
                <li><strong>Avaliação média</strong> <span><?= e(number_format($a['mediaAula'], 1, ',', '')) ?> / 5 (<?= e($a['totalNotas']) ?>)</span></li>
            <?php } ?>
        </ul>
    </article>

    <article class="cartao-aula">
        <header>
            <h2>Estado e ações</h2>
            <?php if ($a['cancelada']) {
                drawEstado('Cancelada', 'erro');
            } elseif (aulaJaComecou($a)) {
                drawEstado('Realizada', 'neutro');
            } else {
                drawEstado('Agendada', 'sucesso');
            } ?>
        </header>
        <footer>
            <p><strong>Membros inscritos</strong></p>
            <?php if (empty($inscritos)) { ?>
                <p class="nota-tabela">Sem membros inscritos.</p>
            <?php } else { ?>
                <ul class="lista-inscritos">
                    <?php foreach ($inscritos as $m) { ?>
                        <li><?= e($m['nome']) ?></li>
                    <?php } ?>
                </ul>
            <?php } ?>

            <?php if ($futura) { ?>
                <a href="admin_aulas.php?editar=<?= e($a['id']) ?>" class="botao-secundario">Editar</a>
                <?php drawFormAcao('actions/action_cancelar_aula.php', array('idAula' => $a['id']), 'Cancelar aula', 'botao-perigo'); ?>
                <?php if ($a['totalRegistos'] == 0) {
                    drawFormAcao('actions/action_apagar_aula.php', array('idAula' => $a['id']), 'Apagar aula', 'botao-perigo');
                } ?>
            <?php } else { ?>
                <p class="nota-tabela">Esta aula já começou ou foi cancelada: não pode ser alterada.</p>
            <?php } ?>
        </footer>
    </article>
</section>