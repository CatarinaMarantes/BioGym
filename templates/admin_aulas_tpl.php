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

<!-- Pesquisa de aulas: os filtros vão no URL (GET), como em admin_utilizadores.php -->
<section>
    <h2>Procurar aulas</h2>
    <form id="filtros" action="admin_aulas.php" method="get">
        <select name="modalidade">
            <option value="">Todas as modalidades</option>
            <?php foreach ($modalidades as $m) { ?>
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
        <button class="botao">Procurar</button>
        <a href="admin_aulas.php">Limpar</a>
    </form>
</section>

<?php
// Duas tabelas iguais: primeiro as próximas aulas, depois as que já passaram
$grupos = array('Próximas aulas' => $proximas, 'Aulas passadas' => $passadas);
foreach ($grupos as $tituloGrupo => $aulas) { ?>
<section>
    <h2><?= e($tituloGrupo) ?></h2>
    <?php if (empty($aulas)) { ?>
        <p><?= $temFiltros ? 'Nenhuma aula corresponde à pesquisa.' : 'Não há aulas.' ?></p>
    <?php } else { ?>
        <div class="tabela-scroll">
            <table>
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
                            <td><?= e($a['modalidade']) ?> <small>(<?= e(nomeNivel($a['nivel'])) ?>)</small></td>
                            <td><time datetime="<?= e($a['data']) ?>"><?= formatarData($a['data']) ?></time></td>
                            <td><?= e($a['horaInicio']) ?>–<?= e($a['horaFim']) ?></td>
                            <td><?= e($a['treinador']) ?></td>
                            <td>
                                <?php if ($a['cancelada']) {
                                    drawEstado('Cancelada', 'erro');
                                } elseif (aulaJaComecou($a)) {
                                    drawEstado('Concluída', 'neutro');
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
