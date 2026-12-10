<?php drawCabecalhoPagina('Área de membro', 'Avaliações físicas', 'As medições registadas pelos treinadores ao longo do tempo.'); ?>
<?php include __DIR__ . '/membro_separadores_tpl.php'; ?>

<section class="bloco">
    <h2>Avaliações físicas</h2>
    <?php if (empty($avaliacoes)) { ?>
        <p class="vazio">Ainda não tens avaliações físicas registadas. Fala com um dos nossos treinadores.</p>
    <?php } else { ?>
        <div class="tabela-scroll">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Peso</th>
                        <th>Altura</th>
                        <th>IMC</th>
                        <th>Gordura</th>
                        <th>Cintura</th>
                        <th>Peito</th>
                        <th>Braço</th>
                        <th>Coxa</th>
                        <th>Treinador</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($avaliacoes as $a) { ?>
                        <tr>
                            <td><time datetime="<?= e($a['data']) ?>"><?= formatarData($a['data']) ?></time></td>
                            <td><?= e($a['peso']) ?> kg</td>
                            <td><?= e($a['altura']) ?> m</td>
                            <td><?= number_format(calcularImc($a['peso'], $a['altura']), 1, ',', '') ?></td>
                            <td><?= valorOuTraco($a['percentagemGordura'], '%') ?></td>
                            <td><?= valorOuTraco($a['perimetroCintura'], 'cm') ?></td>
                            <td><?= valorOuTraco($a['perimetroPeito'], 'cm') ?></td>
                            <td><?= valorOuTraco($a['perimetroBraco'], 'cm') ?></td>
                            <td><?= valorOuTraco($a['perimetroCoxa'], 'cm') ?></td>
                            <td><?= e($a['treinador']) ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>
