<!-- Página inicial para quem ainda não entrou -->
<!-- Os dados ($modalidades, $totalTreinadores, $totalAulas, $proximasAulas) vêm do index.php -->
<!-- Um template (_tpl) só tem HTML e pequenos pedaços de PHP para mostrar dados: não faz consultas à BD.
     A etiqueta curta "abre PHP com =" é o mesmo que um echo: escreve o valor no HTML. -->

<!-- 1. Banner do topo: logótipo, frase, botões e números do ginásio (estilos em css/layout.css, .banner) -->
<section class="banner">
    <!-- width e height dizem ao browser a proporção da imagem antes de ela carregar; o CSS define o tamanho real -->
    <img src="images/logo-biogym-inicio.png" alt="BioGym" width="2172" height="724">
    <h1>Treina ao teu ritmo, com quem percebe do assunto.</h1>
    <!-- Os dois botões lado a lado: criar conta e entrar -->
    <!-- São links (<a>) com aspeto de botão: as classes botao e botao-claro estão em css/style.css -->
    <div class="acoes">
        <a href="registo.php" class="botao">Criar conta</a>
        <a href="login.php" class="botao-claro">Já tenho conta</a>
    </div>
    <!-- Números do ginásio: cada item tem o número e o rótulo; o aspeto está em css/layout.css (.numeros) -->
    <ul class="numeros">
        <li><strong><?= count($modalidades) ?></strong> Modalidades</li> <!-- count conta quantas modalidades há -->
        <li><strong><?= $totalTreinadores ?></strong> Treinadores</li>
        <li><strong><?= $totalAulas ?></strong> Aulas agendadas</li>
        <!-- o horário não vem da base de dados: está escrito aqui diretamente -->
        <li><strong>07:00–22:00</strong> Aberto todos os dias</li>
    </ul>
</section>

<!-- 2. Lista das modalidades, em cartões -->
<!-- .grelha põe os cartões em 3 colunas e .cartao é cada caixa branca (css/layout.css) -->
<section class="bloco">
    <h2>Modalidades</h2>
    <ul class="grelha">
        <?php foreach ($modalidades as $m) { // um cartão por modalidade ?>
            <li class="cartao">
                <!-- e() protege contra XSS: se o nome tiver HTML, aparece como texto e não é executado -->
                <strong><?= e($m['nome']) ?></strong>
                <?php // a descrição só aparece se a modalidade tiver uma
                if ($m['descricao']) { ?><p><?= e($m['descricao']) ?></p><?php } ?>
            </li>
        <?php } ?>
    </ul>
</section>