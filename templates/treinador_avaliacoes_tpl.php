<?php
$titulo = 'Avaliações físicas';
$descricao = 'Regista as medições de um membro e atribui-lhe um plano de treino.';
include __DIR__ . '/treinador_separadores_tpl.php';
?>

<section class="formulario largo">
    <h2>Registar avaliação</h2>

    <?php if (empty($planos)) { ?>
        <p>É preciso existir pelo menos um plano de treino com exercícios. <a href="treinador_planos.php">Gerir planos</a>.</p>
    <?php } elseif (empty($membros)) { ?>
        <p>Não existem membros registados.</p>
    <?php } else { ?>
        <form action="actions/action_registar_avaliacao.php" method="post">
            <?php drawCsrf(); ?>

            <fieldset class="campos">
                <p>
                    <label for="idMembro">Membro</label>
                    <select id="idMembro" name="idMembro" required>
                        <option value="">Escolher…</option>
                        <?php foreach ($membros as $m) { ?>
                            <option value="<?= e($m['id']) ?>"><?= e($m['nome']) ?> (<?= e($m['email']) ?>)</option>
                        <?php } ?>
                    </select>
                </p>
                <p>
                    <label for="idPlano">Plano de treino</label>
                    <select id="idPlano" name="idPlano" required>
                        <option value="">Escolher…</option>
                        <?php foreach ($planos as $p) { ?>
                            <option value="<?= e($p['id']) ?>"><?= e($p['nome']) ?></option>
                        <?php } ?>
                    </select>
                </p>
                <p>
                    <label for="data">Data</label>
                    <input type="date" id="data" name="data" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required>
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
