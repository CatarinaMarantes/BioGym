<?php
$titulo = 'Minhas aulas';
$descricao = 'As aulas que lecionas e os membros inscritos em cada uma.';
include __DIR__ . '/treinador_separadores_tpl.php';
?>

<!-- Percorre os dois grupos preparados no controlador: 'Próximas aulas' e 'Aulas já realizadas' -->

<?php foreach ($grupos as $tituloGrupo => $lista) { ?>
<section class="bloco">
    <h2><?= e($tituloGrupo) ?></h2>
    <?php if (empty($lista)) { ?>
        <p class="vazio">Não há aulas nesta secção.</p>
    <?php } else { ?>
        <section class="grelha-aulas">
            <?php foreach ($lista as $aula) {
                // Vai buscar a lista de inscritos desta aula ao mapa pré-carregado no controlador
                $inscritos = $inscritosPorAula[$aula['id']]; ?>
                <article class="cartao-aula" id="aula-<?= e($aula['id']) ?>">
                    <header>
                        <h3><?= e($aula['modalidade']) ?></h3>
                        <span class="etiqueta-nivel"><?= e(nomeNivel($aula['nivel'])) ?></span>
                        <?php if ($aula['cancelada']) drawEstado('Cancelada', 'erro'); ?>
                    </header>
                    <!-- Detalhes principais da aula -->
                    <ul class="detalhes">
                        <li>
                            <strong>Data</strong>
                            <span><time datetime="<?= e($aula['data']) ?>"><?= formatarData($aula['data']) ?></time></span>
                        </li>
                        <li>
                            <strong>Horário</strong>
                            <span><?= e($aula['horaInicio']) ?>–<?= e($aula['horaFim']) ?></span>
                        </li>
                        <li>
                            <strong>Sala</strong>
                            <span><?= e($aula['sala']) ?></span>
                        </li>
                        <li>
                            <strong>Inscritos</strong>
                            <span><?= count($inscritos) ?> / <?= e($aula['lotacao']) ?></span>
                        </li>
                        <?php if ($aula['totalNotas'] > 0) { ?>
                            <li>
                                <strong>Avaliação média</strong>
                                <span><?= e(number_format($aula['mediaAula'], 1, ',', '')) ?> / 5 (<?= e($aula['totalNotas']) ?>)</span>
                            </li>
                        <?php } ?>
                    </ul>
                    <footer>
                        <?php if (!aulaJaComecou($aula) && !$aula['cancelada']) { ?>
                            <?php if ($aula['id'] == $editar) { ?>
                                <!-- Editar a aula: só o nível e a lotação (a sala e o horário são do administrador) -->
                                <form action="actions/action_treinador_editar_aula.php" method="post">
                                    <?php drawCsrf(); ?>
                                    <input type="hidden" name="idAula" value="<?= e($aula['id']) ?>">
                                    <label for="nivel">Nível</label>
                                    <select id="nivel" name="nivel" required>
                                        <?php foreach (array('INICIANTE', 'INTERMEDIO', 'AVANCADO') as $n) { ?>
                                            <option value="<?= e($n) ?>"<?= $aula['nivel'] === $n ? ' selected' : '' ?>><?= e(nomeNivel($n)) ?></option>
                                        <?php } ?>
                                    </select>
                                    <label for="lotacao">Lotação (máx. <?= e($aula['capacidadeSala']) ?>)</label>
                                    <input type="number" id="lotacao" name="lotacao" value="<?= e($aula['lotacao']) ?>"
                                        min="<?= max(1, count($inscritos)) ?>" max="<?= e($aula['capacidadeSala']) ?>" required>
                                    <button type="submit" class="botao">Guardar alterações</button>
                                </form>
                                <p><a href="treinador_aulas.php#aula-<?= e($aula['id']) ?>">Cancelar</a></p>
                            <?php } else { ?>
                                <div class="acoes">
                                    <a href="treinador_aulas.php?editar=<?= e($aula['id']) ?>#aula-<?= e($aula['id']) ?>" class="botao-secundario">Editar</a>
                                    <!-- Cancelar a aula: só com pelo menos 1 dia de antecedência (a action volta a verificar) -->
                                    <?php if (faltaUmDiaParaAula($aula)) {
                                        drawFormAcao('actions/action_treinador_cancelar_aula.php', array('idAula' => $aula['id']), 'Cancelar aula', 'botao-perigo');
                                    } ?>
                                </div>
                                <?php if (!faltaUmDiaParaAula($aula)) { ?>
                                    <p class="nota-tabela">Falta menos de 1 dia para esta aula: já não a podes cancelar.</p>
                                <?php } ?>
                            <?php } ?>
                        <?php } ?>
                        <!-- 2) LISTA DE INSCRITOS E REGISTO DE PRESENÇAS -->
                        <?php if (empty($inscritos)) { ?>
                            <p class="nota-tabela">Sem membros inscritos.</p>
                        <?php } else { ?>
                            <?php $registaPresencas = aulaJaComecou($aula) && !$aula['cancelada']; ?>
                            <?php if ($registaPresencas) { ?>
                                <p class="nota-tabela">Registo de presenças.</p>
                            <?php } ?>
                            <ul class="lista-inscritos">
                                <?php foreach ($inscritos as $m) { ?>
                                    <li>
                                        <?= e($m['nome']) ?>
                                        <?php if ($registaPresencas) { ?>
                                            <span class="presenca">
                                                <?php if ($m['presente'] === null) {
                                                    drawEstado('Por registar', 'aviso');
                                                } elseif ((int) $m['presente'] === 1) {
                                                    drawEstado('Presente', 'sucesso');
                                                } else {
                                                    drawEstado('Faltou', 'erro');
                                                } ?>
                                                <?php if ($aula['id'] == $confirmarAula && $m['id'] == $confirmarMembro && (int) $m['presente'] !== 1) { ?>
                                                    <?php drawFormAcao('actions/action_presenca.php', array('idAula' => $aula['id'], 'idMembro' => $m['id'], 'presente' => 1), 'Confirmar presença', 'botao-secundario'); ?>
                                                    <a href="treinador_aulas.php#aula-<?= e($aula['id']) ?>">Cancelar</a>
                                                <?php } else { ?>
                                                    <?php if ($m['presente'] === null || (int) $m['presente'] === 0) { ?>
                                                        <a href="treinador_aulas.php?confirmarAula=<?= e($aula['id']) ?>&amp;confirmarMembro=<?= e($m['id']) ?>#aula-<?= e($aula['id']) ?>" class="botao-secundario">Marcar presente</a>
                                                    <?php } ?>
                                                    <?php if ($m['presente'] === null) {
                                                        drawFormAcao('actions/action_presenca.php', array('idAula' => $aula['id'], 'idMembro' => $m['id'], 'presente' => 0), 'Marcar falta', 'botao-secundario');
                                                    } ?>
                                                <?php } ?>
                                            </span>
                                        <?php } ?>
                                    </li>
                                <?php } ?>
                            </ul>
                        <?php } ?>
                    </footer>
                </article>
            <?php } ?>
        </section>
    <?php } ?>
</section>
<?php } ?>
