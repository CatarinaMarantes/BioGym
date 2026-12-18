<?php
$titulo = 'Salas e equipamentos';
$descricao = 'Gere os espaços do ginásio e o estado de cada equipamento.';
include __DIR__ . '/admin_separadores_tpl.php';
?>

<!-- Como em admin_aulas.php: os botões «+ Nova sala» e «+ Novo equipamento» abrem o
     formulário no topo da página. «Editar» abre o mesmo formulário já preenchido. -->

<?php if ($editarSala || $novaSala) { ?>
<section class="formulario largo">
    <h2><?= $editarSala ? 'Editar sala' : 'Nova sala' ?></h2>
    <form action="actions/<?= $editarSala ? 'action_editar_sala.php' : 'action_criar_sala.php' ?>" method="post">
        <?php echo csrf_field(); ?>
        <?php if ($editarSala) { ?>
            <input type="hidden" name="idSala" value="<?= e($editarSala['id']) ?>">
        <?php } ?>
        <fieldset class="campos">
            <p>
                <label for="nomeSala">Nome</label>
                <input type="text" id="nomeSala" name="nome" value="<?= $editarSala ? e($editarSala['nome']) : '' ?>" required>
            </p>
            <p>
                <label for="capacidade">Capacidade</label>
                <input type="number" id="capacidade" name="capacidade" min="1" value="<?= $editarSala ? e($editarSala['capacidade']) : '' ?>" required>
            </p>
        </fieldset>
        <button type="submit" class="botao"><?= $editarSala ? 'Guardar alterações' : 'Criar sala' ?></button>
        <a href="admin_espacos.php" class="botao-secundario">Cancelar</a>
    </form>
</section>

<?php } elseif ($editarEquipamento || $novoEquipamento) {
    // Valores do formulário: os do equipamento a editar, ou os de um equipamento novo
    $estadoAtual = $editarEquipamento ? $editarEquipamento['estado'] : 'DISPONIVEL';
    $salaAtual   = $editarEquipamento ? (int) $editarEquipamento['idSala'] : 0; // 0 = nenhuma sala escolhida ?>
<section class="formulario largo">
    <h2><?= $editarEquipamento ? 'Editar equipamento' : 'Novo equipamento' ?></h2>
    <form action="actions/<?= $editarEquipamento ? 'action_editar_equipamento.php' : 'action_criar_equipamento.php' ?>" method="post">
        <?php echo csrf_field(); ?>
        <?php if ($editarEquipamento) { ?>
            <input type="hidden" name="idEquipamento" value="<?= e($editarEquipamento['id']) ?>">
        <?php } ?>
        <fieldset class="campos">
            <p>
                <label for="nomeEquipamento">Nome</label>
                <input type="text" id="nomeEquipamento" name="nome" value="<?= $editarEquipamento ? e($editarEquipamento['nome']) : '' ?>" required>
            </p>
            <p>
                <label for="salaEquipamento">Sala</label>
                <select id="salaEquipamento" name="idSala" required>
                    <option value="">Escolhe uma sala</option>
                    <?php foreach ($salas as $sl) { ?>
                        <option value="<?= e($sl['id']) ?>"<?= $salaAtual === (int) $sl['id'] ? ' selected' : '' ?>><?= e($sl['nome']) ?></option>
                    <?php } ?>
                </select>
            </p>
            <p>
                <label for="estadoEquipamento">Estado</label>
                <select id="estadoEquipamento" name="estado" required>
                    <?php foreach ($estadosEquipamento as $valor => $texto) { ?>
                        <option value="<?= e($valor) ?>"<?= $valor === $estadoAtual ? ' selected' : '' ?>><?= e($texto) ?></option>
                    <?php } ?>
                </select>
            </p>
        </fieldset>
        <button type="submit" class="botao"><?= $editarEquipamento ? 'Guardar alterações' : 'Adicionar equipamento' ?></button>
        <a href="admin_espacos.php" class="botao-secundario">Cancelar</a>
    </form>
</section>

<?php } else { ?>
    <p class="acoes">
        <a href="admin_espacos.php?nova_sala=1" class="botao">+ Nova sala</a>
        <a href="admin_espacos.php?novo_equipamento=1" class="botao">+ Novo equipamento</a>
    </p>
<?php } ?>


<!-- Tabela de salas existentes -->
<section class="bloco">
    <h2>Salas</h2>
    <?php if (empty($salas)) { ?>
        <p class="vazio">Ainda não existem salas.</p>
    <?php } else { ?>
        <div class="tabela-scroll">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Capacidade</th>
                        <th>Equipamentos</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($salas as $s) { ?>
                        <tr>
                            <td><?= e($s['nome']) ?></td>
                            <td><?= e($s['capacidade']) ?> lugares</td>
                            <td><?= e($s['totalEquipamentos']) ?></td>
                            <td>
                                <span class="acoes">
                                    <a href="admin_espacos.php?editar_sala=<?= e($s['id']) ?>" class="botao-secundario">Editar</a>
                                    <?php drawFormAcao('actions/action_apagar_sala.php', array('idSala' => $s['id']), 'Apagar', 'botao-perigo'); ?>
                                </span>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>


<!-- Filtros por estado e por sala: o mesmo formulário da página pública, em drawFiltroEquipamentos() (common.php) -->
<?php drawFiltroEquipamentos('admin_espacos.php', $salas, $estadosEquipamento, $filtroEstado, $filtroSala); ?>

<!-- Tabela de equipamentos existentes -->
<section class="bloco">
    <h2>Equipamentos</h2>
    <?php if (empty($equipamentos)) { ?>
        <p class="vazio"><?= $temFiltros ? 'Nenhum equipamento corresponde à pesquisa.' : 'Ainda não existem equipamentos.' ?></p>
    <?php } else { ?>
        <div class="tabela-scroll">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Sala</th>
                        <th>Estado</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($equipamentos as $q) {
                        $estado = estadoEquipamento($q['estado']); ?>
                        <tr>
                            <td><?= e($q['nome']) ?></td>
                            <td><?= e($q['sala']) ?></td>
                            <td><?php drawEstado($estado[0], $estado[1]); ?></td>
                            <td>
                                <span class="acoes">
                                    <a href="admin_espacos.php?editar_equipamento=<?= e($q['id']) ?>" class="botao-secundario">Editar</a>
                                    <?php drawFormAcao('actions/action_apagar_equipamento.php', array('idEquipamento' => $q['id']), 'Apagar', 'botao-perigo'); ?>
                                </span>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>
