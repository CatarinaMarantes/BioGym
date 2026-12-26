<?php
// Template de membro_aulas.php. Recebe $proximas, $historico e $avaliar (o id da aula a avaliar, ou 0).
// $titulo e $descricao são usados por membro_separadores_tpl.php (o menu e o título da área de membro)
$titulo = 'As minhas aulas';
$descricao = 'Consulta e gere as tuas inscrições.';
include __DIR__ . '/membro_separadores_tpl.php';

// Notas de 1 a 5 (um grupo de botões de opção, radio) para o formulário de avaliação de uma aula.
// Só é usada neste template, duas vezes: nota da aula e nota do treinador.
// $nome é o name dos botões (o que chega à action) e $rotulo o texto que aparece por cima.
// required: é obrigatório escolher uma nota; os radio com o mesmo name só deixam escolher um.
function drawNota($nome, $rotulo) { ?>
<fieldset>
    <legend><?= e($rotulo) ?></legend>
    <?php for ($i = 1; $i <= 5; $i++) { ?>
        <label><input type="radio" name="<?= e($nome) ?>" value="<?= $i ?>" required> <?= $i ?></label>
    <?php } ?>
</fieldset>
<?php }
?>

<!-- SECÇÃO 1: Aulas futuras com inscrição ativa -->
<section class="bloco">
    <h2>Próximas aulas</h2>
    <?php if (empty($proximas)) { ?>
    <!-- Se não houver aulas futuras, dá logo um atalho para a página de aulas disponíveis -->
        <p class="vazio">Não tens inscrições em aulas futuras. <a href="aulas.php">Ver aulas disponíveis</a>.</p>
    <?php } else { ?>
        <!-- .tabela-scroll: num ecrã estreito, a tabela desliza para o lado em vez de sair da página (css/tables.css) -->
        <div class="tabela-scroll">
            <table class="tabela">
                <!-- thead: a linha dos títulos das colunas; tbody: uma linha (tr) por inscrição -->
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
                            <!-- Botão «Cancelar»: um formulário POST com o id da aula; origem=minhas_aulas faz a action voltar a esta página -->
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
                        <!-- id="aula-ID": permite ir diretamente a esta linha com membro_aulas.php#aula-ID -->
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
                                <!-- 1. não pode avaliar (faltou, cancelada, ...) -> traço
                                     2. já avaliou -> mostra as notas e o comentário
                                     3. é a aula escolhida (?avaliar=ID) -> mostra o formulário
                                     4. pode avaliar -> botão «Avaliar», que recarrega a página com ?avaliar=ID -->
                                <?php if (!$i['podeAvaliar']) { ?>
                                    <span class="nota-tabela">—</span>
                                <?php } elseif ($i['notaAula'] !== null) { ?>
                                    Aula <?= e($i['notaAula']) ?>/5 · Treinador <?= e($i['notaTreinador']) ?>/5
                                    <?php if ($i['comentario']) { ?>
                                        <br><span class="nota-tabela">«<?= e($i['comentario']) ?>»</span>
                                    <?php } ?>
                               <?php } elseif ($i['idAula'] == $avaliar) { ?>
                                    <form action="actions/action_avaliar_aula.php" method="post">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="idAula" value="<?= e($i['idAula']) ?>">
                                        <?php // drawNota desenha 5 botões de opção (radio) de 1 a 5 (definida no início deste ficheiro)
                                        drawNota('notaAula', 'Aula (1 a 5)'); ?>
                                        <?php drawNota('notaTreinador', 'Treinador (1 a 5)'); ?>
                                        <p>
                                            <label for="comentario">Comentário (opcional, anónimo)</label>
                                            <textarea id="comentario" name="comentario" rows="3"></textarea>
                                        </p>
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
