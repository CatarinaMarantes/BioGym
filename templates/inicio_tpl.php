<!-- Página inicial para quem ainda não entrou -->
<section class="inicio-hero">
    <img src="images/logo-biogym-inicio.png" alt="BioGym" class="inicio-logo" width="2172" height="724">
    <h1>Treina ao teu ritmo, com quem percebe do assunto.</h1>
    <p>
        Aulas de grupo, personal training e avaliações físicas com acompanhamento,
        tudo marcado aqui.
    </p>
    <div class="acoes">
        <a href="registo.php" class="botao">Criar conta</a>
        <a href="login.php" class="botao-claro">Já tenho conta</a>
    </div>
    <ul class="inicio-numeros">
        <li><strong>Modalidades</strong><span><?= count($modalidades) ?></span></li>
        <li><strong>Treinadores</strong><span><?= $totalTreinadores ?></span></li>
        <li><strong>Aulas agendadas</strong><span><?= $totalAulas ?></span></li>
        <li><strong>Aberto todos os dias</strong><span>07:00–22:00</span></li>
    </ul>
</section>

<section class="bloco">
    <h2>Como funciona</h2>
    <ul class="inicio-passos">
        <li>
            <span class="passo">1</span>
            <strong>Cria a tua conta</strong>
            <p>Só precisas do nome, email, telemóvel e data de nascimento.</p>
        </li>
        <li>
            <span class="passo">2</span>
            <strong>Inscreve-te nas aulas</strong>
            <p>Filtra por modalidade, nível, dia ou treinador e vê logo quantas vagas há.</p>
        </li>
        <li>
            <span class="passo">3</span>
            <strong>Treina com acompanhamento</strong>
            <p>Marca sessões de personal training e avaliações físicas e recebe um plano de treino feito para ti.</p>
        </li>
    </ul>
</section>

<section class="bloco">
    <h2>Modalidades</h2>
    <ul class="inicio-modalidades">
        <?php foreach ($modalidades as $m) { ?>
            <li>
                <strong><?= e($m['nome']) ?></strong>
                <?php if ($m['descricao']) { ?><span><?= e($m['descricao']) ?></span><?php } ?>
            </li>
        <?php } ?>
    </ul>
</section>

<section class="bloco">
    <header class="bloco-topo">
        <h2>Próximas aulas</h2>
        <a href="aulas.php" class="botao-secundario">Ver todas as aulas</a>
    </header>
    <?php if (empty($proximasAulas)) { ?>
        <p class="vazio">Não há aulas agendadas de momento.</p>
    <?php } else { ?>
        <section class="grelha-aulas">
            <?php foreach ($proximasAulas as $aula) { ?>
                <article class="cartao-aula">
                    <?php drawIlustracaoAula($aula['modalidade']); ?>
                    <header>
                        <h3><?= e($aula['modalidade']) ?></h3>
                        <span class="etiqueta-nivel"><?= e(nomeNivel($aula['nivel'])) ?></span>
                    </header>
                    <ul class="detalhes">
                        <li>
                            <strong><?php drawIconePainel('calendario'); ?> Data</strong>
                            <span><time datetime="<?= e($aula['data']) ?>"><?= formatarData($aula['data']) ?></time></span>
                        </li>
                        <li>
                            <strong><?php drawIconePainel('relogio'); ?> Horário</strong>
                            <span><?= e($aula['horaInicio']) ?>–<?= e($aula['horaFim']) ?></span>
                        </li>
                        <li>
                            <strong><?php drawIconePainel('perfil'); ?> Treinador</strong>
                            <span><?= e($aula['treinador']) ?></span>
                        </li>
                    </ul>
                    <footer>
                        <?php if ($aula['vagas'] > 0) { ?>
                            <p class="vagas-disponiveis"><?= $aula['vagas'] ?> <?= $aula['vagas'] === 1 ? 'vaga disponível' : 'vagas disponíveis' ?></p>
                        <?php } else { ?>
                            <p class="sem-vagas">Aula lotada</p>
                        <?php } ?>
                        <a href="login.php" class="botao-secundario">Entrar para te inscreveres</a>
                    </footer>
                </article>
            <?php } ?>
        </section>
    <?php } ?>
</section>

<section class="inicio-final">
    <h2>Pronto para começar?</h2>
    <p>Cria a tua conta e marca já a primeira aula.</p>
    <a href="registo.php" class="botao">Criar conta</a>
</section>
