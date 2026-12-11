<section class="painel-hero">
    <div class="painel-hero-conteudo">
        <p class="painel-hero-etiqueta">O teu espaço de treino</p>
        <h1>Olá, <?= e($_SESSION['nome']) ?>!</h1>
        <p class="painel-hero-descricao">Cada treino é um passo em direção aos teus objetivos.</p>
        <?php if (temPapel('MEMBRO')) { ?>
            <a href="aulas.php" class="botao">Explorar aulas &rarr;</a>
        <?php } ?>
    </div>
    <div class="painel-hero-ilustracao" aria-hidden="true">
        <?php drawIconePainel('treino'); ?>
    </div>
</section>

<?php if (temPapel('MEMBRO')) { ?>
    <!-- Cada cartão mostra um resumo e leva à página respetiva -->
    <section class="painel-area">
        <h2>A minha área</h2>

        <a href="membro_aulas.php" class="painel-metrica">
            <span class="painel-metrica-icone"><?php drawIconePainel('calendario'); ?></span>
            <strong>As minhas aulas</strong>
            <span class="valor"><?= e($resumo['aulas']) ?></span>
            <small><?= $resumo['aulas'] == 1 ? 'próxima aula inscrita' : 'próximas aulas inscritas' ?></small>
        </a>

        <a href="membro_pt.php" class="painel-metrica">
            <span class="painel-metrica-icone"><?php drawIconePainel('treino'); ?></span>
            <strong>Personal training</strong>
            <span class="valor"><?= e($resumo['sessoes']) ?></span>
            <small><?= $resumo['sessoes'] == 1 ? 'sessão agendada' : 'sessões agendadas' ?></small>
        </a>

        <a href="membro_avaliacoes.php" class="painel-metrica">
            <span class="painel-metrica-icone"><?php drawIconePainel('avaliacao'); ?></span>
            <strong>Avaliações físicas</strong>
            <?php if ($resumo['avaliacao']) { ?>
                <span class="valor"><?= valorOuTraco($resumo['avaliacao']['peso'], 'kg') ?></span>
                <small>em <time datetime="<?= e($resumo['avaliacao']['data']) ?>"><?= formatarData($resumo['avaliacao']['data']) ?></time></small>
            <?php } else { ?>
                <span class="valor">—</span>
                <small>sem avaliações registadas</small>
            <?php } ?>
        </a>

        <a href="membro_plano.php" class="painel-metrica">
            <span class="painel-metrica-icone"><?php drawIconePainel('plano'); ?></span>
            <strong>Plano de treino</strong>
            <span class="valor"><?= $plano ? e($plano['frequenciaSemanal']) . '×' : '—' ?></span>
            <small><?= $plano ? 'por semana · ' . e($plano['nome']) : 'sem plano atribuído' ?></small>
        </a>
    </section>
<?php } ?>

<?php if (temPapel('TREINADOR')) { ?>
    <section class="painel-area painel-cinco">
        <h2>Área de treinador</h2>

        <a href="treinador.php?sec=aulas" class="painel-metrica">
            <span class="painel-metrica-icone"><?php drawIconePainel('calendario'); ?></span>
            <strong>Minhas aulas</strong>
            <span class="valor"><?= e($treinador['aulas']) ?></span>
            <small><?= $treinador['aulas'] === 1 ? 'próxima aula' : 'próximas aulas' ?></small>
        </a>

        <a href="treinador.php?sec=pt" class="painel-metrica">
            <span class="painel-metrica-icone"><?php drawIconePainel('treino'); ?></span>
            <strong>Sessões de PT</strong>
            <span class="valor"><?= e($treinador['sessoes']) ?></span>
            <small><?= $treinador['sessoes'] === 1 ? 'sessão confirmada' : 'sessões confirmadas' ?></small>
            <?php if ($treinador['porConfirmar'] > 0) drawEstado($treinador['porConfirmar'] . ' por confirmar', 'aviso'); ?>
        </a>

        <a href="treinador.php?sec=avaliacoes" class="painel-metrica">
            <span class="painel-metrica-icone"><?php drawIconePainel('avaliacao'); ?></span>
            <strong>Avaliações físicas</strong>
            <span class="valor"><?= e($treinador['avaliacoes']) ?></span>
            <small><?= $treinador['avaliacoes'] === 1 ? 'avaliação registada' : 'avaliações registadas' ?></small>
        </a>

        <a href="treinador.php?sec=planos" class="painel-metrica">
            <span class="painel-metrica-icone"><?php drawIconePainel('plano'); ?></span>
            <strong>Planos de treino</strong>
            <span class="valor"><?= e($treinador['planos']) ?></span>
            <small><?= $treinador['planos'] === 1 ? 'plano criado' : 'planos criados' ?></small>
        </a>

        <a href="treinador.php?sec=certificacoes" class="painel-metrica">
            <span class="painel-metrica-icone"><?php drawIconePainel('inscricoes'); ?></span>
            <strong>Certificações</strong>
            <span class="valor"><?= e($treinador['certificacoes']) ?></span>
            <small><?= $treinador['certificacoes'] === 1 ? 'certificação validada' : 'certificações validadas' ?></small>
            <?php if ($treinador['porValidar'] > 0) drawEstado($treinador['porValidar'] . ' por validar', 'aviso'); ?>
        </a>
    </section>
<?php } ?>

<?php if (temPapel('ADMIN')) { ?>
    <section class="painel-area painel-cinco">
        <h2>Administração</h2>

        <a href="admin.php?sec=utilizadores" class="painel-metrica">
            <span class="painel-metrica-icone"><?php drawIconePainel('equipa'); ?></span>
            <strong>Utilizadores</strong>
            <span class="valor"><?= e($admin['ativos']) ?></span>
            <small><?= $admin['ativos'] === 1 ? 'conta ativa' : 'contas ativas' ?></small>
            <?php if ($admin['desativados'] > 0) drawEstado($admin['desativados'] . ($admin['desativados'] === 1 ? ' desativada' : ' desativadas'), 'neutro'); ?>
        </a>

        <a href="admin.php?sec=aulas" class="painel-metrica">
            <span class="painel-metrica-icone"><?php drawIconePainel('calendario'); ?></span>
            <strong>Gestão de aulas</strong>
            <span class="valor"><?= e($admin['aulas']) ?></span>
            <small><?= $admin['aulas'] === 1 ? 'próxima aula' : 'próximas aulas' ?></small>
        </a>

        <a href="admin.php?sec=modalidades" class="painel-metrica">
            <span class="painel-metrica-icone"><?php drawIconePainel('treino'); ?></span>
            <strong>Modalidades</strong>
            <span class="valor"><?= e($admin['modalidades']) ?></span>
            <small><?= $admin['modalidades'] === 1 ? 'modalidade' : 'modalidades' ?></small>
        </a>

        <a href="admin.php?sec=espacos" class="painel-metrica">
            <span class="painel-metrica-icone"><?php drawIconePainel('equipamento'); ?></span>
            <strong>Salas e equipamentos</strong>
            <span class="valor"><?= e($admin['equipamentos']) ?></span>
            <small><?= $admin['equipamentos'] === 1 ? 'equipamento' : 'equipamentos' ?></small>
            <?php if ($admin['manutencao'] > 0) drawEstado($admin['manutencao'] . ' em manutenção', 'aviso'); ?>
        </a>

        <a href="admin.php?sec=certificacoes" class="painel-metrica">
            <span class="painel-metrica-icone"><?php drawIconePainel('inscricoes'); ?></span>
            <strong>Certificações</strong>
            <span class="valor"><?= e($admin['porValidar']) ?></span>
            <small><?= $admin['porValidar'] === 1 ? 'por validar' : 'por validar' ?></small>
        </a>
    </section>
<?php } ?>
