<?php
$titulo = 'Avaliações físicas';
$descricao = 'Confirma as avaliações marcadas pelos membros, regista as medições e atribui um plano de treino.';
include __DIR__ . '/treinador_separadores_tpl.php';
?>

<section class="bloco">
    <h2>Avaliações marcadas</h2>
    <?php if (empty($marcacoes)) { ?>
        <p class="vazio">Não tens avaliações marcadas por tratar. Os membros marcam-nas na página «Avaliações físicas» da sua área.</p>
    <?php } else { ?>
        <div class="tabela-scroll">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Horário</th>
                        <th>Membro</th>
                        <th>Estado</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($marcacoes as $s) {
                        $estado = estadoSessaoPT($s);
                        $comecou = dataHoraJaComecou($s['data'], $s['horaInicio']); ?>
                        <tr>
                            <td><time datetime="<?= e($s['data']) ?>"><?= formatarData($s['data']) ?></time></td>
                            <td><?= e($s['horaInicio']) ?>–<?= e($s['horaFim']) ?></td>
                            <td><?= e($s['membro']) ?></td>
                            <td><?php drawEstado($estado[0], $estado[1]); ?></td>
                            <td>
                                <div class="acoes">
                                    <?php if ($s['estado'] === 'PENDENTE' && !$comecou) {
                                        drawFormAcao('actions/action_confirmar_avaliacao.php', array('idAvaliacao' => $s['id']), 'Confirmar');
                                    }
                                    if ($s['estado'] === 'CONFIRMADA' && $comecou) { ?>
                                        <a href="treinador_avaliacoes.php?avaliacao=<?= e($s['id']) ?>#registar" class="botao">Registar</a>
                                    <?php }
                                    if (!$comecou) {
                                        drawFormAcao('actions/action_recusar_avaliacao.php', array('idAvaliacao' => $s['id']), $s['estado'] === 'PENDENTE' ? 'Recusar' : 'Cancelar', 'botao-perigo');
                                    } ?>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>

<section class="formulario largo" id="registar">
    <h2>Registar avaliação</h2>

    <?php if ($marcacaoEscolhida === null) { ?>
        <p>As medições registam-se a partir de uma avaliação marcada: quando uma avaliação confirmada começa, carrega em «Registar» na tabela acima.</p>
    <?php } elseif (empty($planos)) { ?>
        <p>Para registar uma avaliação é preciso ter pelo menos um plano de treino com exercícios, porque cada avaliação atribui um plano ao membro.</p>
        <p><a href="treinador_planos.php" class="botao">Gerir planos de treino</a></p>
    <?php } else { ?>
        <p>
            Avaliação de <strong><?= e($marcacaoEscolhida['membro']) ?></strong>,
            marcada para <?= formatarData($marcacaoEscolhida['data']) ?>, <?= e($marcacaoEscolhida['horaInicio']) ?>–<?= e($marcacaoEscolhida['horaFim']) ?>.
        </p>
        <form action="actions/action_registar_avaliacao.php" method="post">
            <?php drawCsrf(); ?>
            <input type="hidden" name="idAvaliacao" value="<?= e($marcacaoEscolhida['id']) ?>">

            <fieldset class="campos">
                <p>
                    <label for="idPlano">Plano de treino</label>
                    <select id="idPlano" name="idPlano" required>
                        <option value="">Escolher…</option>
                        <?php foreach ($planos as $p) { ?>
                            <option value="<?= e($p['id']) ?>"><?= e($p['nome']) ?></option>
                        <?php } ?>
                    </select>
                </p>
            </fieldset>

            <fieldset class="campos">
                <p>
                    <label for="peso">Peso (kg)</label>
                    <input type="text" id="peso" name="peso" placeholder="75.5" required>
                </p>
                <p>
                    <label for="altura">Altura (m)</label>
                    <input type="text" id="altura" name="altura" placeholder="1.78" required>
                </p>
                <p>
                    <label for="gordura">Gordura (%)</label>
                    <input type="text" id="gordura" name="gordura" placeholder="opcional">
                </p>
            </fieldset>

            <fieldset class="campos">
                <p>
                    <label for="cintura">Cintura (cm)</label>
                    <input type="text" id="cintura" name="cintura" placeholder="opcional">
                </p>
                <p>
                    <label for="peito">Peito (cm)</label>
                    <input type="text" id="peito" name="peito" placeholder="opcional">
                </p>
                <p>
                    <label for="braco">Braço (cm)</label>
                    <input type="text" id="braco" name="braco" placeholder="opcional">
                </p>
                <p>
                    <label for="coxa">Coxa (cm)</label>
                    <input type="text" id="coxa" name="coxa" placeholder="opcional">
                </p>
            </fieldset>

            <button type="submit" class="botao">Registar avaliação</button>
            <a href="treinador_avaliacoes.php" class="botao-secundario">Cancelar</a>
        </form>
    <?php } ?>
</section>

<section class="bloco">
    <h2>Avaliações registadas por mim</h2>
    <?php if (empty($avaliacoes)) { ?>
        <p class="vazio">Ainda não registaste avaliações.</p>
    <?php } else { ?>
        <div class="tabela-scroll">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Membro</th>
                        <th>Peso</th>
                        <th>Altura</th>
                        <th>IMC</th>
                        <th>Gordura</th>
                        <th>Plano</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($avaliacoes as $a) { ?>
                        <tr>
                            <td><time datetime="<?= e($a['data']) ?>"><?= formatarData($a['data']) ?></time></td>
                            <td><?= e($a['membro']) ?></td>
                            <td><?= e($a['peso']) ?> kg</td>
                            <td><?= e($a['altura']) ?> m</td>
                            <td><?= number_format(calcularImc($a['peso'], $a['altura']), 1, ',', '') ?></td>
                            <td><?= $a['percentagemGordura'] === null ? '—' : e($a['percentagemGordura']) . ' %' ?></td>
                            <td><?= e($a['plano']) ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>
