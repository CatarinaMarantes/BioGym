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
                <small><?= $resumo['aulas'] == 1 ? 'próxima aula inscrita' : 'próximas aulas inscritas' ?></small>
            </a>

            <a href="membro_pt.php" class="cartao">
                <strong>Personal training</strong>
                <span class="valor"><?= e($resumo['sessoes']) ?></span>
                <small><?= $resumo['sessoes'] == 1 ? 'sessão agendada' : 'sessões agendadas' ?></small>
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
                <small><?= $treinador['aulas'] === 1 ? 'próxima aula' : 'próximas aulas' ?></small>
            </a>

            <a href="treinador_pt.php" class="cartao">
                <strong>Sessões de PT</strong>
                <span class="valor"><?= e($treinador['sessoes']) ?></span>
                <small><?= $treinador['sessoes'] === 1 ? 'sessão confirmada' : 'sessões confirmadas' ?></small>
                <?php if ($treinador['porConfirmar'] > 0) drawEstado($treinador['porConfirmar'] . ' por confirmar', 'aviso'); ?>
            </a>

            <a href="treinador_avaliacoes.php" class="cartao">
                <strong>Avaliações físicas</strong>
                <span class="valor"><?= e($treinador['avaliacoes']) ?></span>
                <small><?= $treinador['avaliacoes'] === 1 ? 'avaliação registada' : 'avaliações registadas' ?></small>
            </a>

            <a href="treinador_planos.php" class="cartao">
                <strong>Planos de treino</strong>
                <span class="valor"><?= e($treinador['planos']) ?></span>
                <small><?= $treinador['planos'] === 1 ? 'plano criado' : 'planos criados' ?></small>
            </a>

            <a href="treinador_certificacoes.php" class="cartao">
                <strong>Certificações</strong>
                <span class="valor"><?= e($treinador['certificacoes']) ?></span>
                <small><?= $treinador['certificacoes'] === 1 ? 'certificação validada' : 'certificações validadas' ?></small>
                <?php if ($treinador['porValidar'] > 0) drawEstado($treinador['porValidar'] . ' por validar', 'aviso'); ?>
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
                <small><?= $admin['ativos'] === 1 ? 'conta ativa' : 'contas ativas' ?></small>
                <?php if ($admin['desativados'] > 0) drawEstado($admin['desativados'] . ($admin['desativados'] === 1 ? ' desativada' : ' desativadas'), 'neutro'); ?>
            </a>

            <a href="admin_aulas.php" class="cartao">
                <strong>Gestão de aulas</strong>
                <span class="valor"><?= e($admin['aulas']) ?></span>
                <small><?= $admin['aulas'] === 1 ? 'próxima aula' : 'próximas aulas' ?></small>
            </a>

            <a href="admin_modalidades.php" class="cartao">
                <strong>Modalidades</strong>
                <span class="valor"><?= e($admin['modalidades']) ?></span>
                <small><?= $admin['modalidades'] === 1 ? 'modalidade' : 'modalidades' ?></small>
            </a>

            <a href="admin_espacos.php" class="cartao">
                <strong>Salas e equipamentos</strong>
                <span class="valor"><?= e($admin['equipamentos']) ?></span>
                <small><?= $admin['equipamentos'] === 1 ? 'equipamento' : 'equipamentos' ?></small>
                <?php if ($admin['manutencao'] > 0) drawEstado($admin['manutencao'] . ' em manutenção', 'aviso'); ?>
            </a>

            <a href="admin_certificacoes.php" class="cartao">
                <strong>Certificações</strong>
                <span class="valor"><?= e($admin['porValidar']) ?></span>
                <small>por validar</small>
            </a>
        </div>
    </section>
<?php } ?>
