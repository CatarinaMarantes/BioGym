<?php drawCabecalhoPagina('Os nossos treinadores', 'Conhece quem te acompanha e as modalidades em que têm certificação validada.'); ?>

<!-- Formulário de pesquisa, filtragem por modalidade e ordenação -->

<section>
    <h2>Procurar treinadores</h2>
    <form id="filtros" action="treinadores.php" method="get">
        <input type="search" name="q" placeholder="Nome do treinador" value="<?= e($pesquisa) ?>">
        <select name="modalidade">
            <option value="">Todas as modalidades</option>
            <?php foreach ($modalidades as $m) { ?>
                <option value="<?= e($m['id']) ?>"<?= $idModalidade == $m['id'] ? ' selected' : '' ?>><?= e($m['nome']) ?></option>
            <?php } ?>
        </select>
        <select name="ordem">
            <option value="nome">Ordenar por nome</option>
            <option value="avaliacao"<?= $ordem == 'avaliacao' ? ' selected' : '' ?>>Ordenar por avaliação</option>
        </select>
        <button class="botao">Procurar</button>
        <a href="treinadores.php">Limpar</a>
    </form>
</section>

<!-- Verifica se a consulta devolveu treinadores ou se a lista veio vazia -->

<?php if (empty($treinadores)) { ?>

<!-- Distingue se não houve resultados por causa dos filtros ou por não existirem treinadores na BD -->
    <p><?= $temFiltros ? 'Nenhum treinador corresponde à pesquisa.' : 'Ainda não há treinadores registados.' ?></p>

<?php } else { ?>
<!-- Contador de resultados com concordância singular/plural -->
    <p><?= count($treinadores) ?> <?= count($treinadores) === 1 ? 'treinador' : 'treinadores' ?></p>
<!-- Grelha de cartões de perfil dos treinadores -->
    <ul class="grelha">
        <?php foreach ($treinadores as $t) { ?>
            <li class="cartao">
                <header>
                    <?php drawAvatar($t['id'], $t['nome']); ?>
                    <h2><?= e($t['nome']) ?></h2>
                </header>

                <?php if ($t['biografia']) { ?>
                    <p><?= e($t['biografia']) ?></p>
                <?php } ?>

                <p><strong>Modalidades:</strong> <?= $t['modalidades'] ? e($t['modalidades']) : '—' ?></p>
                <p>
                    <strong>Avaliação:</strong>
                    <?php if ($t['totalNotas'] > 0) { ?>
                        <?= e(number_format($t['mediaNota'], 1, ',', '')) ?> / 5
                        (<?= e($t['totalNotas']) ?> <?= (int) $t['totalNotas'] === 1 ? 'avaliação' : 'avaliações' ?>)
                    <?php } else { ?>
                        Ainda sem avaliações
                    <?php } ?>
                </p>

                <!-- Certificações validadas: uma lista (ul), com o nome da certificação e, entre parênteses, a entidade e a modalidade -->
                <?php if (!empty($t['certificacoes'])) { ?>
                    <p><strong>Certificações:</strong></p>
                    <ul>
                        <?php foreach ($t['certificacoes'] as $c) { ?>
                            <li><?= e($c['nome']) ?> (<?= e($c['entidadeEmissora']) ?>, <?= e($c['modalidade']) ?>)</li>
                        <?php } ?>
                    </ul>
                <?php } ?>

                <?php if (!empty($t['comentarios'])) { ?>
                    <p><strong>Comentários recentes:</strong></p>
                    <?php foreach ($t['comentarios'] as $c) { ?>
                        <p>«<?= e($c['comentario']) ?>» (<?= e($c['modalidade']) ?>, <?= e($c['notaTreinador']) ?>/5)</p>
                    <?php } ?>
                <?php } ?>

                <footer>
                    <a href="aulas.php?treinador=<?= e($t['id']) ?>" class="botao-secundario">Ver as aulas de <?= e(explode(' ', $t['nome'])[0]) ?></a>
                </footer>
            </li>
        <?php } ?>
    </ul>

<?php } ?>
