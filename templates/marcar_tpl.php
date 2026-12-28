<!-- Escolher o dia e a hora de uma sessão de PT ou de uma avaliação, em dois passos.
     Recebe $paginaMarcar (a página) e $acaoMarcar (a action que marca) -->
<?php if ($data === '') { ?>
    <!-- 1. O dia: vai no URL (method="get"), como nos filtros das aulas -->
    <form id="filtros" action="<?= e($paginaMarcar) ?>" method="get">
        <input type="date" name="data" min="<?= $hoje ?>" max="<?= $limite ?>" required>
        <button class="botao">Ver&nbsp;horas</button>
    </form>
<?php } else { ?>
    <!-- 2. A hora: o dia já não se muda aqui, para as horas serem sempre as do dia que se vê -->
    <p>Dia: <strong><?= formatarData($data) ?></strong> (<a href="<?= e($paginaMarcar) ?>">escolher outro dia</a>)</p>
    <!-- $horasLivres vem de getHorasLivres (database/horario.php) -->
    <?php if (empty($horasLivres)) { ?>
        <p>Não há horas livres neste dia.</p>
    <?php } else { ?>
        <form action="<?= e($acaoMarcar) ?>" method="post">
            <?php echo csrf_field(); ?>
            <!-- O treinador não vai no formulário: a action usa sempre o treinador do membro -->
            <input type="hidden" name="data" value="<?= e($data) ?>">
            <p>
                <label for="horaInicio">Horas livres</label>
                <select id="horaInicio" name="horaInicio">
                    <?php foreach ($horasLivres as $hora) { ?>
                        <option><?= e($hora) ?></option>
                    <?php } ?>
                </select>
            </p>
            <button type="submit" class="botao">Marcar</button>
        </form>
        <p>A marcação fica pendente até o treinador a confirmar.</p>
    <?php } ?>
<?php } ?>
