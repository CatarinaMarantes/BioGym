<?php
$titulo = 'Minhas aulas';
$descricao = 'As aulas que lecionas e os membros inscritos em cada uma.';
include __DIR__ . '/treinador_separadores_tpl.php';
?>

<?php foreach ($grupos as $tituloGrupo => $lista) { ?>
<section>
    <h2><?= e($tituloGrupo) ?></h2>
    <?php if (empty($lista)) { ?>
        <p>Não há aulas nesta secção.</p>
    <?php } else { ?>
        <ul class="grelha">
            <?php foreach ($lista as $aula) {
                $inscritos = $inscritosPorAula[$aula['id']];
                $comecou = aulaJaComecou($aula); ?>
                <li class="cartao" id="aula-<?= e($aula['id']) ?>">
                    <h3><?= e($aula['modalidade']) ?></h3>
                    <?php if ($aula['cancelada']) { ?>
                        <p class="erro">Cancelada</p>
                    <?php } ?>
                    <p><strong>Nível:</strong> <?= e(nomeNivel($aula['nivel'])) ?></p>
                    <p><strong>Data:</strong> <time datetime="<?= e($aula['data']) ?>"><?= formatarData($aula['data']) ?></time></p>
                    <p><strong>Horário:</strong> <?= e($aula['horaInicio']) ?>–<?= e($aula['horaFim']) ?></p>
                    <p><strong>Sala:</strong> <?= e($aula['sala']) ?></p>
                    <p><strong>Inscritos:</strong> <?= count($inscritos) ?> / <?= e($aula['lotacao']) ?></p>
                    <?php if ($aula['totalNotas'] > 0) { ?>
                        <p><strong>Avaliação média:</strong> <?= e(number_format($aula['mediaAula'], 1, ',', '')) ?> / 5 (<?= e($aula['totalNotas']) ?>)</p>
                    <?php } ?>
                    <footer>
                        <?php if (!$comecou && !$aula['cancelada']) { ?>
                            <?php if ($aula['id'] == $editar) { ?>
                                <form action="actions/action_treinador_editar_aula.php" method="post">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="idAula" value="<?= e($aula['id']) ?>">
                                    <label for="nivel">Nível</label>
                                    <select id="nivel" name="nivel">
                                        <?php foreach (array('INICIANTE', 'INTERMEDIO', 'AVANCADO') as $n) { ?>
                                            <option value="<?= e($n) ?>"<?= $aula['nivel'] === $n ? ' selected' : '' ?>><?= e(nomeNivel($n)) ?></option>
                                        <?php } ?>
                                    </select>
                                    <label for="lotacao">Lotação (máx. <?= e($aula['capacidadeSala']) ?>)</label>
                                    <input type="number" id="lotacao" name="lotacao" value="<?= e($aula['lotacao']) ?>"
                                        min="<?= max(1, count($inscritos)) ?>" max="<?= e($aula['capacidadeSala']) ?>" required>
                                    <button type="submit" class="botao">Guardar alterações</button>
                                </form>
                                <p><a href="treinador_aulas.php#aula-<?= e($aula['id']) ?>">Voltar</a></p>
                                <?php if (faltaUmDiaParaAula($aula)) {
                                    drawFormAcao('actions/action_treinador_cancelar_aula.php', array('idAula' => $aula['id']), 'Cancelar aula', 'botao-perigo');
                                } else { ?>
                                    <p>Falta menos de 1 dia para esta aula: já não a podes cancelar.</p>
                                <?php } ?>
                            <?php } else { ?>
                                <a href="treinador_aulas.php?editar=<?= e($aula['id']) ?>#aula-<?= e($aula['id']) ?>" class="botao-secundario">Editar</a>
                            <?php } ?>
                        <?php } ?>
                        <!-- inscritos e, depois de a aula começar, as presenças -->
                        <?php if (empty($inscritos)) { ?>
                            <p>Sem membros inscritos.</p>
                        <?php } else { ?>
                            <?php $registaPresencas = $comecou && !$aula['cancelada']; ?>
                            <?php if ($registaPresencas) { ?>
                                <p>Registo de presenças.</p>
                            <?php } ?>
                            <ul>
                                <?php foreach ($inscritos as $m) { ?>
                                    <li>
                                        <?= e($m['nome']) ?>
                                        <?php if ($registaPresencas) { ?>
                                            <div class="acoes">
                                                <?php
                                                if ($m['presente'] === null) {
                                                    drawEstado('Por registar', 'aviso');
                                                } elseif ($m['presente'] == 0) {
                                                    drawEstado('Faltou', 'erro');
                                                } else {
                                                    drawEstado('Presente', 'sucesso');
                                                } ?>
                                                <?php if ($m['presente'] != 1) { ?>
                                                    <?php if ($aula['id'] == $confirmarAula && $m['id'] == $confirmarMembro) { ?>
                                                        <?php drawFormAcao('actions/action_presenca.php', array('idAula' => $aula['id'], 'idMembro' => $m['id'], 'presente' => 1), 'Confirmar presença', 'botao-secundario'); ?>
                                                        <a href="treinador_aulas.php#aula-<?= e($aula['id']) ?>">Cancelar</a>
                                                    <?php } else { ?>
                                                        <a href="treinador_aulas.php?confirmarAula=<?= e($aula['id']) ?>&amp;confirmarMembro=<?= e($m['id']) ?>#aula-<?= e($aula['id']) ?>" class="botao-secundario">Marcar presente</a>
                                                        <?php if ($m['presente'] === null) {
                                                            drawFormAcao('actions/action_presenca.php', array('idAula' => $aula['id'], 'idMembro' => $m['id'], 'presente' => 0), 'Marcar falta', 'botao-secundario');
                                                        } ?>
                                                    <?php } ?>
                                                <?php } ?>
                                            </div>
                                        <?php } ?>
                                    </li>
                                <?php } ?>
                            </ul>
                        <?php } ?>
                    </footer>
                </li>
            <?php } ?>
        </ul>
    <?php } ?>
</section>
<?php } ?>
