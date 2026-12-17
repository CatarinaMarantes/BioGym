<!-- Página inicial para quem ainda não entrou -->
<!-- Os dados ($modalidades, $totalTreinadores, $totalAulas, $proximasAulas) vêm do index.php -->

<!-- 1. Banner do topo: logótipo, frase, botões e números do ginásio (estilos em css/inicio.css) -->
<section class="inicio-hero">
    <!-- width e height dizem ao browser a proporção da imagem antes de ela carregar; o CSS define o tamanho real -->
    <img src="images/logo-biogym-inicio.png" alt="BioGym" class="inicio-logo" width="2172" height="724">
    <h1>Treina ao teu ritmo, com quem percebe do assunto.</h1>
    <!-- Os dois botões lado a lado: criar conta e entrar -->
    <div class="acoes">
        <a href="registo.php" class="botao">Criar conta</a>
        <a href="login.php" class="botao-claro">Já tenho conta</a>
    </div>
    <!-- Números do ginásio: cada item tem o número e o rótulo; o aspeto de cada um está todo em css/inicio.css -->
    <ul class="inicio-numeros">
        <li><span class="numero"><?= count($modalidades) ?></span><span class="rotulo">Modalidades</span></li> <!-- count conta quantas modalidades há -->
        <li><span class="numero"><?= $totalTreinadores ?></span><span class="rotulo">Treinadores</span></li>
        <li><span class="numero"><?= $totalAulas ?></span><span class="rotulo">Aulas agendadas</span></li>
        <li><span class="numero">07:00–22:00</span><span class="rotulo">Aberto todos os dias</span></li>
    </ul>
</section>

<!-- 2. Lista das modalidades, em cartões -->
<section class="bloco">
    <h2>Modalidades</h2>
    <ul class="inicio-modalidades">
        <?php foreach ($modalidades as $m) { // um cartão por modalidade ?>
            <li>
                <strong><?= e($m['nome']) ?></strong>
                <?php // a descrição só aparece se a modalidade tiver uma
                if ($m['descricao']) { ?><span><?= e($m['descricao']) ?></span><?php } ?>
            </li>
        <?php } ?>
    </ul>
</section>

<!-- 3. As 3 próximas aulas -->
<section class="bloco">
    <!-- Título da secção com o link para a lista completa ao lado -->
    <header class="bloco-topo">
        <h2>Próximas aulas</h2>
        <a href="aulas.php" class="botao-secundario">Ver todas as aulas</a>
    </header>
    <?php // se não houver aulas, mostra um aviso em vez dos cartões
    if (empty($proximasAulas)) { ?>
        <p class="vazio">Não há aulas agendadas de momento.</p>
    <?php } else { ?>
        <!-- Grelha de cartões (estilos em css/cards.css) -->
        <ul class="grelha-aulas">
            <?php foreach ($proximasAulas as $aula) { // um cartão por aula ?>
                <li><article class="cartao-aula">
                    <!-- Topo do cartão: modalidade e nível -->
                    <header>
                        <h3><?= e($aula['modalidade']) ?></h3>
                        <!-- nomeNivel transforma o nível guardado na BD no nome que aparece (ex.: Iniciante) -->
                        <span class="etiqueta-nivel"><?= e(nomeNivel($aula['nivel'])) ?></span>
                    </header>
                    <!-- Detalhes da aula: data, horário e treinador -->
                    <ul class="detalhes">
                        <li>
                            <strong>Data</strong>
                            <!-- time: a data no formato da BD para o browser, e formatada (dd/mm/aaaa) para quem lê -->
                            <span><time datetime="<?= e($aula['data']) ?>"><?= formatarData($aula['data']) ?></time></span>
                        </li>
                        <li>
                            <strong>Horário</strong>
                            <span><?= e($aula['horaInicio']) ?>–<?= e($aula['horaFim']) ?></span>
                        </li>
                        <li>
                            <strong>Treinador</strong>
                            <span><?= e($aula['treinador']) ?></span>
                        </li>
                    </ul>
                    <!-- Rodapé do cartão: vagas e link para entrar -->
                    <footer>
                        <?php // as vagas foram calculadas no index.php (lotação - inscritos)
                        if ($aula['vagas'] > 0) { ?>
                            <!-- singular ou plural conforme o número de vagas -->
                            <p class="vagas-disponiveis"><?= $aula['vagas'] ?> <?= $aula['vagas'] === 1 ? 'vaga disponível' : 'vagas disponíveis' ?></p>
                        <?php } else { ?>
                            <p class="sem-vagas">Aula lotada</p>
                        <?php } ?>
                        <!-- Quem não tem login não se pode inscrever: o link leva ao login -->
                        <a href="login.php" class="botao-secundario">Entrar para te inscreveres</a>
                    </footer>
                </article></li>
            <?php } ?>
        </ul>
    <?php } ?>
</section>
