<?php drawCabecalhoPagina('Área de membro', 'Plano de treino', 'Os exercícios, séries e repetições do teu plano atual.'); ?>
<?php include __DIR__ . '/membro_separadores_tpl.php'; ?>

<section class="bloco">
    <h2>Plano de treino</h2>
    <?php if (!$plano) { ?>
        <p class="vazio">Ainda não tens um plano de treino atribuído.</p>
    <?php } else { ?>
        <p>
            <strong><?= e($plano['nome']) ?></strong>
            <?php if ($plano['objetivo']) { ?> · <?= e($plano['objetivo']) ?><?php } ?>
            · <?= e($plano['frequenciaSemanal']) ?>× por semana · <?= e($plano['duracaoSemanas']) ?> semanas
        </p>
        <?php if (empty($exercicios)) { ?>
            <p class="vazio">Este plano ainda não tem exercícios.</p>
        <?php } else { ?>
            <div class="tabela-scroll">
                <table class="tabela">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Exercício</th>
                            <th>Séries</th>
                            <th>Repetições</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($exercicios as $x) { ?>
                            <tr>
                                <td><?= e($x['ordem']) ?></td>
                                <td><?= e($x['exercicio']) ?></td>
                                <td><?= e($x['series']) ?></td>
                                <td><?= e($x['repeticoes']) ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    <?php } ?>
</section>
