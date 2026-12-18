<?php
// Template de membro_plano.php. Recebe $plano (ou null, se ainda não tiver) e $exercicios.
$titulo = 'Plano de treino';
$descricao = 'Os exercícios, séries e repetições do teu plano atual.';
include __DIR__ . '/membro_separadores_tpl.php';
?>

<section class="bloco">
    <?php if (!$plano) { ?>
        <p class="vazio">Ainda não tens um plano de treino atribuído.</p>
    <?php } else { ?>
        <!-- Nome, objetivo, quantas vezes por semana e durante quantas semanas -->
        <h2><?= e($plano['nome']) ?></h2>
        <p>
            <?= e($plano['objetivo']) ?>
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
                        <?php $numero = 1; // numeração sem buracos, mesmo que o treinador tenha removido exercícios
                        foreach ($exercicios as $x) { ?>
                            <tr>
                                <!-- $numero++ mostra o número e só depois lhe soma 1 (1, 2, 3, ...) -->
                                <td><?= $numero++ ?></td>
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
