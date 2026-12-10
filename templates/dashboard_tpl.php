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
    <section class="painel-membro">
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
    <section class="painel-seccao">
        <header>
            <h2>Área de treinador</h2>
        </header>

        <?php
        drawCartaoPainel('Minhas aulas', 'treinador.php?sec=aulas', 'calendario', 'Aulas e presenças');
        drawCartaoPainel('Sessões de PT', 'treinador.php?sec=pt', 'treino', 'Confirma e conclui sessões');
        drawCartaoPainel('Acompanhamento físico', 'treinador.php?sec=avaliacoes', 'avaliacao', 'Regista avaliações físicas');
        drawCartaoPainel('Planos de treino', 'treinador.php?sec=planos', 'plano', 'Cria e edita planos');
        drawCartaoPainel('Certificações', 'treinador.php?sec=certificacoes', 'inscricoes', 'Regista as tuas certificações');
        ?>
    </section>
<?php } ?>

<?php if (temPapel('ADMIN')) { ?>
    <section class="painel-seccao">
        <header>
            <h2>Administração</h2>
        </header>

        <?php
        drawCartaoPainel('Utilizadores', 'admin.php?sec=utilizadores', 'equipa', 'Papéis e contas');
        drawCartaoPainel('Gestão de aulas', 'admin.php?sec=aulas', 'calendario', 'Cria, edita e cancela aulas');
        drawCartaoPainel('Modalidades', 'admin.php?sec=modalidades', 'treino', 'Cria e edita modalidades');
        drawCartaoPainel('Salas e equipamentos', 'admin.php?sec=espacos', 'equipamento', 'Espaços e estado dos equipamentos');
        drawCartaoPainel('Validar certificações', 'admin.php?sec=certificacoes', 'inscricoes', 'Aprova ou rejeita certificações');
        ?>
    </section>
<?php } ?>
