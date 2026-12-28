<!-- Usa as variáveis preparadas em aulas.php: $aulas, $filtros, $filtrosAtivos, $niveis, 
$modalidades, $treinadores, $ehMembro, $totalAulas, $pagina e $totalPaginas. --> 
<?php
// Topo da página: título e descrição (função em templates/common.php)
drawCabecalhoPagina('Explora as nossas aulas', 'Encontra a atividade ideal para ti e desafia os teus limites.');
?>
<!-- Secção do formulário de filtros 
 method="get": os filtros vão no URL (aulas.php?modalidade=2&nivel=INICIANTE) -->
<section>
    <h2>Filtrar aulas</h2>
    <form id="filtros" action="aulas.php" method="get">
        <!-- value="" = sem filtro; selected mantém escolhida a opção filtrada antes -->
        <select name="modalidade">
            <option value="">Todas as modalidades</option>
            <?php foreach ($modalidades as $m) { ?>
            <!-- <option value="[ID]"[SELECTED?]>[NOME]</option> -->
                <option value="<?= e($m['id']) ?>"<?= $filtros['modalidade'] == $m['id'] ? ' selected' : '' ?>><?= e($m['nome']) ?></option> 
            <?php } ?>
        </select>
        <select name="nivel">
            <option value="">Todos os níveis</option>
            <?php foreach ($niveis as $n) { ?>
                <option value="<?= e($n) ?>"<?= $filtros['nivel'] == $n ? ' selected' : '' ?>><?= e(nomeNivel($n)) ?></option>
            <?php } ?>
        </select>
        <input type="date" name="data" value="<?= e($filtros['data']) ?>">
        <select name="treinador">
            <option value="">Todos os treinadores</option>
            <?php foreach ($treinadores as $t) { ?>
                <option value="<?= e($t['id']) ?>"<?= $filtros['treinador'] == $t['id'] ? ' selected' : '' ?>><?= e($t['nome']) ?></option>
            <?php } ?>
        </select>
        <button class="botao">Filtrar</button>
        <a href="aulas.php">Limpar</a>
    </form>
</section>
<!-- Verifica se vieram aulas para mostrar ou se a lista está vazia -->
<?php if (empty($aulas)) { ?>
    <p>Nenhuma aula encontrada.</p>
<?php } else { ?><p>Aulas encontradas: <?= $totalAulas ?> (página <?= $pagina ?> de <?= $totalPaginas ?>)</p>
<!-- Grelha de cartões das aulas da página atual -->
<!-- .grelha = 3 colunas; .cartao = cada caixa, com o footer sempre em baixo -->
    <ul class="grelha">
        <?php foreach ($aulas as $aula) { ?>
            <li class="cartao">
                <h2><?= e($aula['modalidade']) ?></h2>
                <p><strong>Nível:</strong> <?= e(nomeNivel($aula['nivel'])) ?></p>
                <!-- <time datetime="..."> guarda a data no formato do computador; formatarData mostra-a como 18/12/2026 -->
                <p><strong>Data:</strong> <time datetime="<?= e($aula['data']) ?>"><?= formatarData($aula['data']) ?></time></p>
                <p><strong>Horário:</strong> <?= e($aula['horaInicio']) ?>–<?= e($aula['horaFim']) ?></p>
                <p><strong>Treinador:</strong> <?= e($aula['treinador']) ?></p>
                <p><strong>Sala:</strong> <?= e($aula['sala']) ?></p>
                <!-- Rodapé do cartão: vagas e o botão certo para quem está a ver -->
                <footer>
                    <!-- Vagas: verde se ainda há lugar, vermelho se a aula está lotada -->
                    <?php if ($aula['vagas'] > 0) { ?>
                        <p> <strong>Vagas disponíveis:</strong> <?= $aula['vagas'] ?></p>
                    <?php } else { ?>
                        <p class="erro">Aula lotada</p>
                    <?php } ?>

                    <!-- O que aparece aqui depende de quem está a ver (a ordem dos if conta):
                         1. treinador desta aula -> «Lecionas esta aula»
                         2. membro já inscrito -> «Estás inscrito» + botão para cancelar
                         3. membro, com vagas -> botão «Inscrever-me»
                         4. visitante sem sessão -> link para o login
                         (admin, treinador que não leciona a aula ou membro numa aula lotada: não aparece botão) -->
                    <?php if ($aula['leciona']) { ?>
                        <?php drawEstado('Lecionas esta aula', 'erro'); ?>
                    <?php } elseif ($ehMembro && $aula['inscrito']) { ?>
                        <?php drawEstado('Estás inscrito', 'sucesso'); ?>
                        <?php // drawFormAcao desenha um formulário POST de um só botão, com o token CSRF e os campos escondidos
                        drawFormAcao('actions/action_cancelar_inscricao.php', array('idAula' => $aula['id'], 'origem' => 'aulas'), 'Cancelar inscrição', 'botao-perigo'); ?>
                    <?php } elseif ($ehMembro && $aula['vagas'] > 0) { ?>
                        <?php drawFormAcao('actions/action_inscrever.php', array('idAula' => $aula['id']), 'Inscrever-me'); ?>
                    <?php } elseif (!isset($_SESSION['id'])) { ?>
                        <a href="login.php" class="botao-secundario">Entrar para te inscreveres</a>
                    <?php } ?>
                </footer>
            </li>
        <?php } ?>
    </ul>

    <!-- Paginação: < página atual >, mantendo os filtros no URL -->
    <div id="paginacao">
      <?php if ($pagina > 1) { ?>
        <a href="aulas.php?<?= e(http_build_query($filtrosAtivos + array('pagina' => $pagina - 1))) ?>">&lt;</a>
      <?php } ?>
        <?php echo $pagina ?>
      <?php if ($pagina < $totalPaginas) { ?>
        <a href="aulas.php?<?= e(http_build_query($filtrosAtivos + array('pagina' => $pagina + 1))) ?>">&gt;</a>
      <?php } ?>
    </div>
<?php } ?>