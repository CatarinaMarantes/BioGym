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