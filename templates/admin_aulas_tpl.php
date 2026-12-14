<?php
$titulo = 'Gestão de aulas';
$descricao = 'Cria aulas e atribui treinadores. O treinador precisa de certificação validada para a modalidade.';
include __DIR__ . '/admin_separadores_tpl.php';
?>

<?php if ($mostrarFormulario) { ?>
    <?php include __DIR__ . '/aula_form_tpl.php'; ?>
<?php } else { ?>
    <p><a href="admin_aulas.php?nova=1" class="botao">+ Nova aula</a></p>
<?php } ?>

<?php
// Duas tabelas iguais: primeiro as próximas aulas, depois as que já passaram
$grupos = array('Próximas aulas' => $proximas, 'Aulas passadas' => $passadas);
foreach ($grupos as $tituloGrupo => $aulas) { ?>
<section class="bloco">
    <h2><?= e($tituloGrupo) ?></h2>
    <?php if (empty($aulas)) { ?>
        <p class="vazio">Não há aulas.</p>
    <?php } else { ?>
        <div class="tabela-scroll">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Modalidade</th>
                        <th>Data</th>
                        <th>Horário</th>
                        <th>Sala</th>
                        <th>Treinador</th>
                        <th>Inscritos</th>
                        <th>Estado</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($aulas as $a) { ?>
                        <tr>
                            <td><?= e($a['modalidade']) ?> <span class="nota-tabela">(<?= e(nomeNivel($a['nivel'])) ?>)</span></td>
                            <td><time datetime="<?= e($a['data']) ?>"><?= formatarData($a['data']) ?></time></td>
                            <td><?= e($a['horaInicio']) ?>–<?= e($a['horaFim']) ?></td>
                            <td><?= e($a['sala']) ?></td>
                            <td><?= e($a['treinador']) ?></td>
                            <td><?= e($a['totalInscritos']) ?> / <?= e($a['lotacao']) ?></td>
                            <td>
                                <?php if ($a['cancelada']) {
                                    drawEstado('Cancelada', 'erro');
                                } elseif (aulaJaComecou($a)) {
                                    drawEstado('Realizada', 'neutro');
                                } else {
                                    drawEstado('Agendada', 'sucesso');
                                } ?>
                            </td>
                            <td>
                                <?php if (!$a['cancelada'] && !aulaJaComecou($a)) { ?>
                                    <span class="acoes">
                                        <a href="admin_aulas.php?editar=<?= e($a['id']) ?>" class="botao-secundario">Editar</a>
                                        <?php drawFormAcao('actions/action_cancelar_aula.php', array('idAula' => $a['id']), 'Cancelar aula', 'botao-perigo'); ?>
                                        <?php if ($a['totalRegistos'] == 0) {
                                            drawFormAcao('actions/action_apagar_aula.php', array('idAula' => $a['id']), 'Apagar', 'botao-perigo');
                                        } ?>
                                    </span>
                                <?php } else { ?>
                                    <span class="nota-tabela">—</span>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>
<?php } ?>
