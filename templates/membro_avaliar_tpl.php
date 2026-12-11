<?php
$titulo = 'Avaliar aula';
$descricao = $aula['modalidade'] . ' com ' . $aula['treinador'] . ', ' . formatarData($aula['data']) . ' às ' . $aula['horaInicio'] . '.';
include __DIR__ . '/membro_separadores_tpl.php';
?>

<section class="formulario">
    <h2>A tua avaliação</h2>
    <form action="actions/action_avaliar_aula.php" method="post">
        <?php drawCsrf(); ?>
        <input type="hidden" name="idAula" value="<?= e($aula['idAula']) ?>">

        <?php drawNota('notaAula', 'Aula (1 a 5)'); ?>
        <?php drawNota('notaTreinador', 'Treinador (1 a 5)'); ?>

        <label for="comentario">Comentário (opcional)</label>
        <textarea id="comentario" name="comentario" rows="4"></textarea>
        <small class="ajuda">O comentário é anónimo: aparece na página do treinador sem o teu nome.</small>

        <button type="submit" class="botao">Enviar avaliação</button>
    </form>
    <p><a href="membro_aulas.php">Voltar às minhas aulas</a></p>
</section>
