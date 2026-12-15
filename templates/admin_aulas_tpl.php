<?php
// Define o cabeçalho interno da secção de administração (título, descrição e separadores).
$titulo = 'Gestão de aulas';
$descricao = 'Cria aulas e atribui treinadores. O treinador precisa de certificação validada para a modalidade.';
include __DIR__ . '/admin_separadores_tpl.php';
?>

<!-- Mostra o formulário (para criar nova aula ou editar uma existente) 
 ou apenas o botão para abrir o modo de criação -->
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
                        <th>Treinador</th>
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
                            <td><?= e($a['treinador']) ?></td>
                            <td>
                                <?php if ($a['cancelada']) {
                                    drawEstado('Cancelada', 'erro');
                                } elseif (aulaJaComecou($a)) {
                                    drawEstado('Realizada', 'neutro');
                                } else {
                                    drawEstado('Agendada', 'sucesso');
                                } ?>
                            </td>
                            <td><a href="admin_aula.php?id=<?= e($a['id']) ?>" class="botao-secundario">Ver</a></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>
<?php } ?>
