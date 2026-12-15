<?php
$titulo = 'As minhas aulas';
$descricao = 'Consulta e gere as tuas inscrições.';
include __DIR__ . '/membro_separadores_tpl.php';
?>

<!-- SECÇÃO 1: Aulas futuras com inscrição ativa -->
<section class="bloco">
    <h2>Próximas aulas</h2>
    <?php if (empty($proximas)) { ?>
    <!-- Se não houver aulas futuras, dá logo um atalho para a página de aulas disponíveis -->
        <p class="vazio">Não tens inscrições em aulas futuras. <a href="aulas.php">Ver aulas disponíveis</a>.</p>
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
                            <td><?php drawFormAcao('actions/action_cancelar_inscricao.php', array('idAula' => $i['idAula'], 'origem' => 'minhas_aulas'), 'Cancelar', 'botao-perigo'); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>

<!-- SECÇÃO 2: Histórico de aulas (já realizadas, canceladas ou com falta) -->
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
                    <?php foreach ($historico as $i) { ?>
                        <tr id="aula-<?= e($i['idAula']) ?>">
                            <td><?= e($i['modalidade']) ?></td>
                            <td><time datetime="<?= e($i['data']) ?>"><?= formatarData($i['data']) ?></time></td>
                            <td><?= e($i['horaInicio']) ?>–<?= e($i['horaFim']) ?></td>
                            <td><?= e($i['treinador']) ?></td>
                            <td>
                    <!-- Coluna Estado: avalia por ordem de prioridade o que aconteceu à aula/inscrição -->
                                <?php if ($i['cancelada']) {
                                    drawEstado('Aula cancelada', 'erro');
                                } elseif ($i['estado'] === 'CANCELADA') {
                                    drawEstado('Inscrição cancelada', 'erro');
                                } elseif ($i['presente'] === null) {
                                    drawEstado('Presença por registar', 'aviso');
                                } elseif ($i['presente'] == 1) {
                                    drawEstado('Presente', 'sucesso');
                                } else {
                                    drawEstado('Faltou', 'erro');
                                } ?>
                    <!-- Coluna Avaliação: gere 4 estados possíveis para cada linha -->
                            </td>
                            <td>
                                <?php if (!$i['podeAvaliar']) { ?>
                                    <span class="nota-tabela">—</span>
                                <?php } elseif ($i['notaAula'] !== null) { ?>
                                    Aula <?= e($i['notaAula']) ?>/5 · Treinador <?= e($i['notaTreinador']) ?>/5
                                    <?php if ($i['comentario']) { ?>
                                        <br><span class="nota-tabela">«<?= e($i['comentario']) ?>»</span>
                                    <?php } ?>
                               <?php } elseif ($i['idAula'] == $avaliar) { ?>
                                    <form action="actions/action_avaliar_aula.php" method="post" class="avaliar">
                                        <?php drawCsrf(); ?>
                                        <input type="hidden" name="idAula" value="<?= e($i['idAula']) ?>">
                                        <?php drawNota('notaAula', 'Aula (1 a 5)'); ?>
                                        <?php drawNota('notaTreinador', 'Treinador (1 a 5)'); ?>
                                        <label for="comentario">Comentário (opcional, anónimo)</label>
                                        <textarea id="comentario" name="comentario" rows="3"></textarea>
                                        <button type="submit" class="botao">Enviar avaliação</button>
                                        <a href="membro_aulas.php#aula-<?= e($i['idAula']) ?>">Cancelar</a>
                                    </form>
                            <?php } else { ?>
                                <a href="membro_aulas.php?avaliar=<?= e($i['idAula']) ?>#aula-<?= e($i['idAula']) ?>" class="botao-secundario">Avaliar</a>
                            <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>
