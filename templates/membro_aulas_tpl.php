<?php drawCabecalhoPagina('Área de membro', 'As minhas aulas', 'Consulta e gere as tuas inscrições.'); ?>
<?php include __DIR__ . '/membro_separadores_tpl.php'; ?>

<section class="bloco">
    <h2>Próximas aulas</h2>
    <?php if (empty($proximas)) { ?>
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
                                } elseif ($i['presente'] == 1) {
                                    drawEstado('Presente', 'sucesso');
                                } else {
                                    drawEstado('Faltou', 'erro');
                                } ?>
                            </td>
                            <td>
                                <?php if (!$i['podeAvaliar']) { ?>
                                    <span class="nota-tabela">—</span>
                                <?php } elseif ($i['notaAula'] !== null) { ?>
                                    Aula <?= e($i['notaAula']) ?>/5 · Treinador <?= e($i['notaTreinador']) ?>/5
                                    <?php if ($i['comentario']) { ?>
                                        <br><span class="nota-tabela">«<?= e($i['comentario']) ?>»</span>
                                    <?php } ?>
                                <?php } else { ?>
                                    <details class="avaliar">
                                        <summary>Avaliar</summary>
                                        <form action="actions/action_avaliar_aula.php" method="post">
                                            <?php drawCsrf(); ?>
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
