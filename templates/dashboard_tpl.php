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
    <section class="painel-seccao">
        <header>
            <h2>A tua atividade</h2>
        </header>

        <dl class="painel-estatisticas">
            <div class="painel-metrica">
                <dt>
                    <span class="painel-metrica-icone"><?php drawIconePainel('calendario'); ?></span>
                    Próximas aulas inscritas
                </dt>
                <dd class="valor"><?= e($resumo['aulas']) ?></dd>
                <dd>Inscrições ativas em aulas futuras</dd>
            </div>

            <div class="painel-metrica">
                <dt>
                    <span class="painel-metrica-icone"><?php drawIconePainel('treino'); ?></span>
                    Sessões PT agendadas
                </dt>
                <dd class="valor"><?= e($resumo['sessoes']) ?></dd>
                <dd>Pendentes ou confirmadas</dd>
            </div>

            <div class="painel-metrica">
                <dt>
                    <span class="painel-metrica-icone"><?php drawIconePainel('peso'); ?></span>
                    Último peso registado
                </dt>
                <?php if ($resumo['avaliacao']) { ?>
                    <dd class="valor"><?= e($resumo['avaliacao']['peso']) ?> kg</dd>
                    <dd>
                        Avaliação de
                        <time datetime="<?= e($resumo['avaliacao']['data']) ?>"><?= formatarData($resumo['avaliacao']['data']) ?></time>
                    </dd>
                <?php } else { ?>
                    <dd class="valor">—</dd>
                    <dd>Sem avaliações registadas</dd>
                <?php } ?>
            </div>
        </dl>

        <header>
            <h2>Área de membro</h2>
        </header>

        <?php
        drawCartaoPainel('Explorar aulas', 'aulas.php', 'calendario', 'Descobre as modalidades');
        drawCartaoPainel('As minhas aulas', 'membro_aulas.php', 'inscricoes', 'Consulta as tuas inscrições');
        drawCartaoPainel('Personal Training', 'membro_pt.php', 'treino', 'Gere as tuas sessões');
        drawCartaoPainel('Avaliações físicas', 'membro_avaliacoes.php', 'avaliacao', 'Acompanha os teus resultados');
        drawCartaoPainel('Plano de treino', 'membro_plano.php', 'plano', 'Consulta o teu plano');
        drawCartaoPainel('Treinadores', 'treinadores.php', 'equipa', 'Conhece a nossa equipa');
        drawCartaoPainel('Estado dos equipamentos', 'equipamentos.php', 'equipamento', 'Consulta a disponibilidade');
        drawCartaoPainel('O meu perfil', 'perfil.php', 'perfil', 'Gere os teus dados');
        ?>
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
        // O cartão do perfil só aparece uma vez, mesmo para quem tem dois papéis
        if (!temPapel('MEMBRO')) drawCartaoPainel('O meu perfil', 'perfil.php', 'perfil', 'Gere os teus dados');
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
        if (!temPapel('MEMBRO') && !temPapel('TREINADOR')) drawCartaoPainel('O meu perfil', 'perfil.php', 'perfil', 'Gere os teus dados');
        ?>
    </section>
<?php } ?>
