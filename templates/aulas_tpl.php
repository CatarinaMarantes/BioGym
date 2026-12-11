<?php
$titulo = 'Explora as nossas aulas';
$descricao = 'Encontra a atividade ideal para ti e desafia os teus limites.';
if ($veioDosTreinadores) {
    drawCabecalhoPagina('BioGym · Atividades', $titulo, $descricao, 'treinadores.php', 'Voltar aos treinadores');
} else {
    drawCabecalhoPagina('BioGym · Atividades', $titulo, $descricao);
}
?>

<section class="formulario largo">
    <h2>Filtrar aulas</h2>

    <form action="aulas.php" method="get">
        <fieldset class="campos">
            <p>
                <label for="modalidade">Modalidade</label>
                <select id="modalidade" name="modalidade">
                    <option value="">Todas</option>
                    <?php foreach ($modalidades as $m) { ?>
                        <option value="<?= e($m['id']) ?>"<?= $filtros['modalidade'] === (int) $m['id'] ? ' selected' : '' ?>><?= e($m['nome']) ?></option>
                    <?php } ?>
                </select>
            </p>
            <p>
                <label for="nivel">Nível</label>
                <select id="nivel" name="nivel">
                    <option value="">Todos</option>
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
            <?php if (!empty($filtrosAtivos)) { ?>
                <a href="aulas.php" class="botao-secundario">Limpar filtros</a>
            <?php } ?>
        </div>
    </form>
</section>

<?php if (empty($aulas)) { ?>

    <p class="vazio"><?= !empty($filtrosAtivos) ? 'Nenhuma aula corresponde aos filtros escolhidos.' : 'Não existem aulas agendadas.' ?></p>

<?php } else { ?>

    <p class="resultados"><?= $totalAulas ?> <?= $totalAulas === 1 ? 'aula encontrada' : 'aulas encontradas' ?><?= $totalPaginas > 1 ? ' · página ' . $pagina . ' de ' . $totalPaginas : '' ?></p>

    <section class="grelha-aulas">

        <?php foreach ($aulas as $aula) { ?>

            <article class="cartao-aula">

                <?php drawIlustracaoAula($aula['modalidade']); ?>

                <header>
                    <h2><?= e($aula['modalidade']) ?></h2>
                    <span class="etiqueta-nivel"><?= e(nomeNivel($aula['nivel'])) ?></span>
                </header>

                <ul class="detalhes">
                    <li>
                        <strong>
                            <?php drawIconePainel('calendario'); ?>
                            Data
                        </strong>
                        <span><time datetime="<?= e($aula['data']) ?>"><?= formatarData($aula['data']) ?></time></span>
                    </li>
                    <li>
                        <strong>
                            <?php drawIconePainel('relogio'); ?>
                            Horário
                        </strong>
                        <span><?= e($aula['horaInicio']) ?>–<?= e($aula['horaFim']) ?></span>
                    </li>
                    <li>
                        <strong>
                            <?php drawIconePainel('perfil'); ?>
                            Treinador
                        </strong>
                        <span><?= e($aula['treinador']) ?></span>
                    </li>
                    <li>
                        <strong>
                            <?php drawIconePainel('localizacao'); ?>
                            Sala
                        </strong>
                        <span><?= e($aula['sala']) ?></span>
                    </li>
                </ul>

                <footer>
                    <?php if ($aula['vagas'] > 0) { ?>
                        <p class="vagas-disponiveis"><?= $aula['vagas'] ?> <?= $aula['vagas'] === 1 ? 'vaga disponível' : 'vagas disponíveis' ?></p>
                    <?php } else { ?>
                        <p class="sem-vagas">Aula lotada</p>
                    <?php } ?>

                    <?php if ($aula['leciona']) { ?>
                        <?php drawEstado('Lecionas esta aula', 'neutro'); ?>
                    <?php } elseif ($ehMembro && $aula['inscrito']) { ?>
                        <?php drawEstado('Estás inscrito', 'sucesso'); ?>
                        <?php drawFormAcao('actions/action_cancelar_inscricao.php', array('idAula' => $aula['id'], 'origem' => 'aulas'), 'Cancelar inscrição', 'botao-perigo'); ?>
                    <?php } elseif ($ehMembro && $aula['vagas'] > 0) { ?>
                        <?php drawFormAcao('actions/action_inscrever.php', array('idAula' => $aula['id']), 'Inscrever-me'); ?>
                    <?php } elseif (!isset($_SESSION['id'])) { ?>
                        <a href="login.php" class="botao-secundario">Entrar para te inscreveres</a>
                    <?php } ?>
                </footer>

            </article>

        <?php } ?>

    </section>

    <?php drawPaginacao('aulas.php', $filtrosAtivos, $pagina, $totalPaginas); ?>

<?php } ?>
