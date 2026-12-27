<section id="painel-hero">
    <h1>Olá, <?= e($_SESSION['nome']) ?>!</h1>
    <p>Cada treino é um passo em direção aos teus objetivos.</p>
    <?php if (temPapel('MEMBRO')) { ?>
        <a href="aulas.php" class="botao">Explorar aulas</a>
    <?php } ?>
</section>

<?php if (temPapel('MEMBRO')) { ?>
    <!-- Cada cartão mostra um resumo e leva à página respetiva -->
    <section>
        <h2>A minha área</h2>
        <div class="resumos">
            <a href="membro_aulas.php" class="cartao">
                <strong>As minhas aulas</strong>
                <span class="valor"><?= e($resumo['aulas']) ?></span>
                <small>próximas aulas inscritas</small>
            </a>

            <a href="membro_pt.php" class="cartao">
                <strong>Personal training</strong>
                <span class="valor"><?= e($resumo['sessoes']) ?></span>
                <small>sessões agendadas</small>
            </a>

            <a href="membro_avaliacoes.php" class="cartao">
                <strong>Avaliações físicas</strong>
                <?php if ($resumo['avaliacao']) { ?>
                    <span class="valor"><?= valorOuTraco($resumo['avaliacao']['peso'], 'kg') ?></span>
                    <small>em <time datetime="<?= e($resumo['avaliacao']['data']) ?>"><?= formatarData($resumo['avaliacao']['data']) ?></time></small>
                <?php } else { ?>
                    <span class="valor">—</span>
                    <small>sem avaliações registadas</small>
                <?php } ?>
            </a>

            <a href="membro_plano.php" class="cartao">
                <strong>Plano de treino</strong>
                <span class="valor"><?= $plano ? e($plano['frequenciaSemanal']) . '×' : '—' ?></span>
                <small><?= $plano ? 'por semana (' . e($plano['nome']) . ')' : 'sem plano atribuído' ?></small>
            </a>
        </div>
    </section>
<?php } ?>

<?php if (temPapel('TREINADOR')) { ?>
    <section>
        <h2>Área de treinador</h2>
        <div class="resumos">
            <a href="treinador_aulas.php" class="cartao">
                <strong>Minhas aulas</strong>
                <span class="valor"><?= e($treinador['aulas']) ?></span>
                <small>próximas aulas</small>
            </a>

            <a href="treinador_pt.php" class="cartao">
                <strong>Sessões de PT</strong>
                <span class="valor"><?= e($treinador['sessoes']) ?></span>
                <small>sessões confirmadas</small>
                <?php if ($treinador['porConfirmar'] > 0) drawEstado($treinador['porConfirmar'] . ' por confirmar', 'erro'); ?>
            </a>

            <a href="treinador_avaliacoes.php" class="cartao">
                <strong>Avaliações físicas</strong>
                <span class="valor"><?= e($treinador['avaliacoes']) ?></span>
                <small>avaliações registadas</small>
            </a>

            <a href="treinador_planos.php" class="cartao">
                <strong>Planos de treino</strong>
                <span class="valor"><?= e($treinador['planos']) ?></span>
                <small>planos criados</small>
            </a>

            <a href="treinador_certificacoes.php" class="cartao">
                <strong>Certificações</strong>
                <span class="valor"><?= e($treinador['certificacoes']) ?></span>
                <small>certificações validadas</small>
                <?php if ($treinador['porValidar'] > 0) drawEstado($treinador['porValidar'] . ' por validar', 'erro'); ?>
            </a>
        </div>
    </section>
<?php } ?>

<?php if (temPapel('ADMIN')) { ?>
    <section>
        <h2>Administração</h2>
        <div class="resumos">
            <a href="admin_utilizadores.php" class="cartao">
                <strong>Utilizadores</strong>
                <span class="valor"><?= e($admin['ativos']) ?></span>
                <small>contas ativas</small>
            </a>

            <a href="admin_aulas.php" class="cartao">
                <strong>Gestão de aulas</strong>
                <span class="valor"><?= e($admin['aulas']) ?></span>
                <small>próximas aulas</small>
            </a>

            <a href="admin_modalidades.php" class="cartao">
                <strong>Modalidades</strong>
                <span class="valor"><?= e($admin['modalidades']) ?></span>
                <small>modalidades</small>
            </a>

            <a href="admin_espacos.php" class="cartao">
                <strong>Salas e equipamentos</strong>
                <span class="valor"><?= e($admin['equipamentos']) ?></span>
                <small>equipamentos</small>
                <?php if ($admin['manutencao'] > 0) drawEstado($admin['manutencao'] . ' em manutenção', 'erro'); ?>
            </a>

            <a href="admin_certificacoes.php" class="cartao">
                <strong>Certificações</strong>
                <span class="valor"><?= e($admin['certificacoes']) ?></span>
                <small>certificações validadas</small>
                <?php if ($admin['porValidar'] > 0) drawEstado($admin['porValidar'] . ' por validar', 'erro'); ?>
            </a>
        </div>
    </section>
<?php } ?>
