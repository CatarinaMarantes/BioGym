<?php drawCabecalhoPagina('BioGym · Equipa', 'Os nossos treinadores', 'Conhece quem te acompanha e as modalidades em que têm certificação validada.'); ?>

<section class="formulario largo">
    <h2>Procurar treinadores</h2>
    <form action="treinadores.php" method="get">
        <fieldset class="campos">
            <p>
                <label for="q">Nome</label>
                <input type="search" id="q" name="q" value="<?= e($pesquisa) ?>" maxlength="100" placeholder="Ex.: Ana">
            </p>
            <p>
                <label for="modalidade">Modalidade</label>
                <select id="modalidade" name="modalidade">
                    <option value="">Todas</option>
                    <?php foreach ($modalidades as $m) { ?>
                        <option value="<?= e($m['id']) ?>"<?= $idModalidade === (int) $m['id'] ? ' selected' : '' ?>><?= e($m['nome']) ?></option>
                    <?php } ?>
                </select>
            </p>
            <p>
                <label for="ordem">Ordenar por</label>
                <select id="ordem" name="ordem">
                    <option value="nome">Nome</option>
                    <option value="avaliacao"<?= $ordem === 'avaliacao' ? ' selected' : '' ?>>Melhor avaliação</option>
                </select>
            </p>
        </fieldset>
        <div class="acoes">
            <button type="submit" class="botao">Procurar</button>
            <?php if ($temFiltros) { ?>
                <a href="treinadores.php" class="botao-secundario">Limpar</a>
            <?php } ?>
        </div>
    </form>
</section>

<?php if (empty($treinadores)) { ?>

    <p class="vazio"><?= $temFiltros ? 'Nenhum treinador corresponde à pesquisa.' : 'Ainda não há treinadores registados.' ?></p>

<?php } else { ?>

    <p class="resultados"><?= count($treinadores) ?> <?= count($treinadores) === 1 ? 'treinador' : 'treinadores' ?></p>

    <section class="grelha-aulas">
        <?php foreach ($treinadores as $t) { ?>
            <article class="cartao-aula perfil-treinador">
                <header>
                    <?php drawAvatar($t['id'], $t['temFoto'], $t['nome']); ?>
                    <h2><?= e($t['nome']) ?></h2>
                </header>

                <?php if ($t['biografia']) { ?>
                    <p><?= e($t['biografia']) ?></p>
                <?php } ?>

                <dl>
                    <div>
                        <dt>Modalidades</dt>
                        <dd><?= $t['modalidades'] ? e($t['modalidades']) : '—' ?></dd>
                    </div>
                    <div>
                        <dt>Avaliação</dt>
                        <dd>
                            <?php if ($t['totalNotas'] > 0) { ?>
                                <?= e(number_format($t['mediaNota'], 1, ',', '')) ?> / 5
                                (<?= e($t['totalNotas']) ?> <?= (int) $t['totalNotas'] === 1 ? 'avaliação' : 'avaliações' ?>)
                            <?php } else { ?>
                                Ainda sem avaliações
                            <?php } ?>
                        </dd>
                    </div>
                </dl>

                <?php if (!empty($t['comentarios'])) { ?>
                    <section class="comentarios">
                        <h3>Comentários recentes</h3>
                        <?php foreach ($t['comentarios'] as $c) { ?>
                            <blockquote>
                                <p>«<?= e($c['comentario']) ?>»</p>
                                <footer>
                                    <?= e(explode(' ', $c['membro'])[0]) ?> · <?= e($c['modalidade']) ?> · <?= e($c['notaTreinador']) ?>/5
                                </footer>
                            </blockquote>
                        <?php } ?>
                    </section>
                <?php } ?>

                <footer>
                    <a href="aulas.php?treinador=<?= e($t['id']) ?>&amp;origem=treinadores" class="botao-secundario">Ver as aulas de <?= e(explode(' ', $t['nome'])[0]) ?></a>
                </footer>
            </article>
        <?php } ?>
    </section>

<?php } ?>
