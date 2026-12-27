<?php
$titulo = 'Minhas aulas';
$descricao = 'As aulas que lecionas e os membros inscritos em cada uma.';
include __DIR__ . '/treinador_separadores_tpl.php';
?>

<!-- Percorre os dois grupos preparados no controlador: 'Próximas aulas' e 'Aulas já concluídas' -->

<?php foreach ($grupos as $tituloGrupo => $lista) { ?>
<section>
    <h2><?= e($tituloGrupo) ?></h2>
    <?php if (empty($lista)) { ?>
        <p>Não há aulas nesta secção.</p>
    <?php } else { ?>
        <ul class="grelha">
            <?php foreach ($lista as $aula) {
                // Vai buscar a lista de inscritos desta aula ao mapa pré-carregado no controlador
                $inscritos = $inscritosPorAula[$aula['id']]; ?>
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
                        <?php if (!aulaJaComecou($aula) && !$aula['cancelada']) { ?>
                            <?php if ($aula['id'] == $editar) { ?>
                                <!-- Editar a aula: só o nível e a lotação (a sala e o horário são do administrador) -->
                                <form action="actions/action_treinador_editar_aula.php" method="post">
                                    <?php echo csrf_field(); ?>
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
                                <p><a href="treinador_aulas.php#aula-<?= e($aula['id']) ?>">Voltar</a></p>
                                <!-- Cancelar a aula: só com pelo menos 1 dia de antecedência (a action volta a verificar).
                                     Fica fora do formulário de cima porque o botão tem o seu próprio form -->
                                <?php if (faltaUmDiaParaAula($aula)) {
                                    drawFormAcao('actions/action_treinador_cancelar_aula.php', array('idAula' => $aula['id']), 'Cancelar aula', 'botao-perigo');
                                } else { ?>
                                    <p>Falta menos de 1 dia para esta aula: já não a podes cancelar.</p>
                                <?php } ?>
                            <?php } else { ?>
                                <a href="treinador_aulas.php?editar=<?= e($aula['id']) ?>#aula-<?= e($aula['id']) ?>" class="botao-secundario">Editar</a>
                            <?php } ?>
                        <?php } ?>
                        <!-- 2) LISTA DE INSCRITOS E REGISTO DE PRESENÇAS -->
                        <?php if (empty($inscritos)) { ?>
                            <p>Sem membros inscritos.</p>
                        <?php } else { ?>
                            <?php $registaPresencas = aulaJaComecou($aula) && !$aula['cancelada']; ?>
                            <?php if ($registaPresencas) { ?>
                                <p>Registo de presenças.</p>
                            <?php } ?>
                            <ul>
                                <?php foreach ($inscritos as $m) { ?>
                                    <li>
                                        <?= e($m['nome']) ?>
                                        <?php if ($registaPresencas) { ?>
                                            <div class="acoes">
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
