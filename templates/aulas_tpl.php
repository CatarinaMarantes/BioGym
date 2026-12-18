<?php
// Template da página de aulas (aulas.php).
// Usa as variáveis preparadas em aulas.php: $aulas, $filtros, $filtrosAtivos, $niveis,
// $modalidades, $treinadores, $ehMembro, $totalAulas, $pagina e $totalPaginas.
$titulo = 'Explora as nossas aulas';
$descricao = 'Encontra a atividade ideal para ti e desafia os teus limites.';

// Caixa do topo da página: etiqueta pequena, título e descrição (função em templates/common.php)
drawCabecalhoPagina('BioGym · Atividades', $titulo, $descricao);
?>
<!-- Secção do formulário de filtros -->
<!-- method="get": os filtros vão no URL (aulas.php?modalidade=2&nivel=INICIANTE),
     por isso a pesquisa pode ser guardada nos favoritos ou partilhada -->
<section class="formulario largo">
    <h2>Filtrar aulas</h2>
    <form action="aulas.php" method="get">
        <!-- .campos põe os 4 filtros lado a lado (css/forms.css) -->
        <fieldset class="campos">
            <p>
                <label for="modalidade">Modalidade</label>
                <select id="modalidade" name="modalidade">
                    <!-- value="" = sem filtro -->
                    <option value="">Todas</option>
                    <?php foreach ($modalidades as $m) { ?>

                    <!-- Mantém selecionada a modalidade filtrada anteriormente -->
                        <option value="<?= e($m['id']) ?>"<?= $filtros['modalidade'] === (int) $m['id'] ? ' selected' : '' ?>><?= e($m['nome']) ?></option>
                    <?php } ?>
                </select>
            </p>
            <p>
                <label for="nivel">Nível</label>
                <select id="nivel" name="nivel">
                    <option value="">Todos</option>
                    <!-- nomeNivel() passa 'INTERMEDIO' (como está na BD) para 'Intermédio' (como aparece) -->
                    <?php foreach ($niveis as $n) { ?>
                        <option value="<?= e($n) ?>"<?= $filtros['nivel'] === $n ? ' selected' : '' ?>><?= e(nomeNivel($n)) ?></option>
                    <?php } ?>
                </select>
            </p>
            <p>
                <label for="data">Data</label>
                <input type="date" id="data" name="data" value="<?= e($filtros['data']) ?>">
            </p>
            <p>
                <label for="treinador">Treinador</label>
                <select id="treinador" name="treinador">
                    <option value="">Todos</option>
                    <?php foreach ($treinadores as $t) { ?>
                        <option value="<?= e($t['id']) ?>"<?= $filtros['treinador'] === (int) $t['id'] ? ' selected' : '' ?>><?= e($t['nome']) ?></option>
                    <?php } ?>
                </select>
            </p>
        </fieldset>
        <div class="acoes">
            <button type="submit" class="botao">Filtrar</button>
            <!-- O botão "Limpar filtros" só aparece quando há pelo menos um filtro ativo -->
            <!-- É só um link para aulas.php sem nada no URL, ou seja, sem filtros -->
            <?php if (!empty($filtrosAtivos)) { ?>
                <a href="aulas.php" class="botao-secundario">Limpar filtros</a>
            <?php } ?>
        </div>
    </form>
</section>
<!-- Verifica se vieram aulas para mostrar ou se a lista está vazia -->
<?php if (empty($aulas)) { ?>
<!-- Adapta a mensagem vazia consoante existam filtros ativos ou não haja mesmo aulas no sistema -->
    <p class="vazio"><?= !empty($filtrosAtivos) ? 'Nenhuma aula corresponde aos filtros escolhidos.' : 'Não existem aulas agendadas.' ?></p>
<?php } else { ?>
<!-- Resumo do total de resultados encontrados (singular/plural) e indicação da página atual se houver mais que uma -->
    <p class="resultados"><?= $totalAulas ?> <?= $totalAulas === 1 ? 'aula encontrada' : 'aulas encontradas' ?><?= $totalPaginas > 1 ? ' · página ' . $pagina . ' de ' . $totalPaginas : '' ?></p>
<!-- Grelha de cartões das aulas da página atual -->
<!-- .grelha = 3 colunas; .cartao = caixa branca em coluna, com o footer sempre em baixo (css/layout.css) -->
    <ul class="grelha">
        <?php foreach ($aulas as $aula) { ?>
            <li class="cartao">
                <!-- Topo do cartão: etiqueta do nível e nome da modalidade -->
                <header>
                    <span class="etiqueta-nivel"><?= e(nomeNivel($aula['nivel'])) ?></span>
                    <h2><?= e($aula['modalidade']) ?></h2>
                </header>
                <!-- .detalhes: cada linha tem o nome à esquerda e o valor à direita -->
                <ul class="detalhes">
                    <li>
                        <strong>Data</strong>
                        <!-- <time datetime="..."> guarda a data no formato do computador; formatarData mostra-a como 18/12/2026 -->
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
                    <li>
                        <strong>Sala</strong>
                        <span><?= e($aula['sala']) ?></span>
                    </li>
                </ul>
                <!-- Rodapé do cartão: vagas e o botão certo para quem está a ver -->
                <footer>
                    <!-- Vagas: verde se ainda há lugar, vermelho se a aula está lotada -->
                    <?php if ($aula['vagas'] > 0) { ?>
                        <p class="vagas-disponiveis"><?= $aula['vagas'] ?> <?= $aula['vagas'] === 1 ? 'vaga disponível' : 'vagas disponíveis' ?></p>
                    <?php } else { ?>
                        <p class="sem-vagas">Aula lotada</p>
                    <?php } ?>

                    <!-- O que aparece aqui depende de quem está a ver (a ordem dos if conta):
                         1. treinador desta aula -> «Lecionas esta aula»
                         2. membro já inscrito -> «Estás inscrito» + botão para cancelar
                         3. membro, com vagas -> botão «Inscrever-me»
                         4. visitante sem sessão -> link para o login
                         (admin, ou membro numa aula lotada: não aparece botão) -->
                    <?php if ($aula['leciona']) { ?>
                        <?php drawEstado('Lecionas esta aula', 'neutro'); ?>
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

    <!-- Paginação: ligações «Anterior 1 2 3 Seguinte» (só aparece se houver mais do que uma página) -->
    <?php if ($totalPaginas > 1) {
        // Início das ligações, com os filtros já incluídos (ex.: aulas.php?nivel=INICIANTE&pagina=),
        // para não se perderem ao mudar de página. Só falta juntar o número da página no fim.
        // http_build_query() junta os filtros no formato do URL (nome=valor&nome=valor)
        $ligacao = 'aulas.php?' . http_build_query($filtrosAtivos + array('pagina' => '')); ?>
        <nav class="paginacao">
            <!-- «Anterior» só a partir da página 2 -->
            <?php if ($pagina > 1) { ?>
                <a href="<?= e($ligacao . ($pagina - 1)) ?>">&larr; Anterior</a>
            <?php } ?>
            <!-- Um número por página; a página atual não é ligação (span com a classe atual) -->
            <?php for ($p = 1; $p <= $totalPaginas; $p++) { ?>
                <?php if ($p === $pagina) { ?>
                    <span class="atual"><?= $p ?></span>
                <?php } else { ?>
                    <a href="<?= e($ligacao . $p) ?>"><?= $p ?></a>
                <?php } ?>
            <?php } ?>
            <!-- «Seguinte» só se não estivermos na última página -->
            <?php if ($pagina < $totalPaginas) { ?>
                <a href="<?= e($ligacao . ($pagina + 1)) ?>">Seguinte &rarr;</a>
            <?php } ?>
        </nav>
    <?php } ?>
<?php } ?>
