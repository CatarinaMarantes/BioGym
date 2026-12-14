<!-- Calendário de uma semana: cada bloco livre é um formulário que marca a sessão.
     Usado em membro_pt.php (por omissão) e em membro_avaliacoes.php, que definem antes
     $urlCalendario (a página), $acaoMarcar (a action) e $textoPendente. -->
<?php
if (!isset($urlCalendario)) $urlCalendario = 'membro_pt.php';
if (!isset($acaoMarcar)) $acaoMarcar = 'actions/action_marcar_pt.php';
if (!isset($textoPendente)) $textoPendente = 'A sessão fica pendente até o treinador a confirmar.';
?>
<div class="semanas">
    <?php if ($semana > 0) { ?>
        <a class="botao-secundario" href="<?= e($urlCalendario) ?>?treinador=<?= e($idTreinador) ?>&amp;semana=<?= $semana - 1 ?>">← Semana anterior</a>
    <?php } ?>
    <strong>Semana de <?= date('d/m', strtotime($dias[0]['data'])) ?> a <?= date('d/m', strtotime($dias[6]['data'])) ?></strong>
    <?php if ($semana < 3) { ?>
        <a class="botao-secundario" href="<?= e($urlCalendario) ?>?treinador=<?= e($idTreinador) ?>&amp;semana=<?= $semana + 1 ?>">Semana seguinte →</a>
    <?php } ?>
</div>

<div class="tabela-scroll">
    <table class="calendario">
        <thead>
            <tr>
                <th>Hora</th>
                <?php foreach ($dias as $dia) { ?>
                    <th><?= e($dia['nome']) ?><br><?= date('d/m', strtotime($dia['data'])) ?></th>
                <?php } ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($calendario as $hora => $blocos) { ?>
                <tr>
                    <th><?= e($hora) ?></th>
                    <?php foreach ($blocos as $data => $estado) { ?>
                        <?php if ($estado === 'passado') { ?>
                            <td class="bloco-passado">–</td>
                        <?php } elseif ($estado === 'ocupado') { ?>
                            <td class="bloco-ocupado">Ocupado</td>
                        <?php } elseif ($estado === 'membro_ocupado') { ?>
                            <td class="bloco-ocupado">Tens outra marcação</td>
                        <?php } else { ?>
                            <td class="bloco-livre">
                                <?php drawFormAcao($acaoMarcar, array(
                                    'idTreinador' => $idTreinador, 'semana' => $semana,
                                    'data' => $data, 'horaInicio' => $hora
                                ), 'Marcar'); ?>
                            </td>
                        <?php } ?>
                    <?php } ?>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<p class="ajuda"><?= e($textoPendente) ?></p>
