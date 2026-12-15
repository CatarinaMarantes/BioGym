<?php
$titulo = 'Salas e equipamentos';
$descricao = 'Gere os espaços do ginásio e o estado de cada equipamento.';
include __DIR__ . '/admin_separadores_tpl.php';
?>

<!-- Os formulários de edição ficam no topo da página: ao carregar em «Editar», a página
     abre de novo e o formulário é a primeira coisa que aparece. -->

<?php if ($editarSala) { ?>
<section class="formulario largo">
    <h2>Editar sala</h2>
    <form action="actions/action_editar_sala.php" method="post">
        <?php drawCsrf(); ?>
        <input type="hidden" name="idSala" value="<?= e($editarSala['id']) ?>">
        <fieldset class="campos">
            <p>
                <label for="editNomeSala">Nome</label>
                <input type="text" id="editNomeSala" name="nome" value="<?= e($editarSala['nome']) ?>" required>
            </p>
            <p>
                <label for="editCapacidade">Capacidade</label>
                <input type="number" id="editCapacidade" name="capacidade" min="1" value="<?= e($editarSala['capacidade']) ?>" required>
            </p>
        </fieldset>
        <button type="submit" class="botao">Guardar alterações</button>
        <a href="admin_espacos.php" class="botao-secundario">Cancelar</a>
    </form>
</section>
<?php } ?>


<!-- Formulário de edição de equipamento: só aparece quando $editarEquipamento está preenchido -->
<?php if ($editarEquipamento) { ?>
<section class="formulario largo">
    <h2>Editar equipamento</h2>
    <form action="actions/action_editar_equipamento.php" method="post">
        <?php drawCsrf(); ?>
        <input type="hidden" name="idEquipamento" value="<?= e($editarEquipamento['id']) ?>">
        <fieldset class="campos">
            <p>
                <label for="editNomeEquipamento">Nome</label>
                <input type="text" id="editNomeEquipamento" name="nome" value="<?= e($editarEquipamento['nome']) ?>" required>
            </p>
            <p>
                <label for="editEstadoEquipamento">Estado</label>
                <select id="editEstadoEquipamento" name="estado" required>
                    <?php foreach ($estadosEquipamento as $valor => $texto) { ?>
                        <option value="<?= e($valor) ?>"<?= $valor === $editarEquipamento['estado'] ? ' selected' : '' ?>><?= e($texto) ?></option>
                    <?php } ?>
                </select>
            </p>
            <p>
                <label for="editSalaEquipamento">Sala</label>
                <select id="editSalaEquipamento" name="idSala">
                    <option value="0"<?= $editarEquipamento['idSala'] === null ? ' selected' : '' ?>>Armazém (sem sala)</option>
                    <?php foreach ($salas as $sl) { ?>
                        <option value="<?= e($sl['id']) ?>"<?= (int) $editarEquipamento['idSala'] === (int) $sl['id'] ? ' selected' : '' ?>><?= e($sl['nome']) ?></option>
                    <?php } ?>
                </select>
            </p>
        </fieldset>
        <button type="submit" class="botao">Guardar alterações</button>
        <a href="admin_espacos.php" class="botao-secundario">Cancelar</a>
    </form>
</section>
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


<!-- Formulário para criar uma nova sala -->
<section class="formulario largo">
    <h2>Nova sala</h2>
    <form action="actions/action_criar_sala.php" method="post">
        <?php drawCsrf(); ?>
        <fieldset class="campos">
            <p>
                <label for="nomeSala">Nome</label>
                <input type="text" id="nomeSala" name="nome" required>
            </p>
            <p>
                <label for="capacidade">Capacidade</label>
                <input type="number" id="capacidade" name="capacidade" min="1" required>
            </p>
        </fieldset>
        <button type="submit" class="botao">Criar sala</button>
    </form>
</section>

<!-- Tabela de equipamentos existentes -->
<section class="bloco">
    <h2>Equipamentos</h2>
    <?php if (empty($equipamentos)) { ?>
        <p class="vazio">Ainda não existem equipamentos.</p>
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
                            <td><?= $q['sala'] === null ? 'Armazém' : e($q['sala']) ?></td>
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

<!-- Formulário para adicionar um novo equipamento -->
<section class="formulario largo">
    <h2>Novo equipamento</h2>
    <form action="actions/action_criar_equipamento.php" method="post">
        <?php drawCsrf(); ?>
        <fieldset class="campos">
            <p>
                <label for="nomeEquipamento">Nome</label>
                <input type="text" id="nomeEquipamento" name="nome" required>
            </p>
            <p>
                <label for="estadoNovo">Estado</label>
                <select id="estadoNovo" name="estado" required>
                    <?php foreach ($estadosEquipamento as $valor => $texto) { ?>
                        <option value="<?= e($valor) ?>"><?= e($texto) ?></option>
                    <?php } ?>
                </select>
            </p>
            <p>
                <label for="idSalaEquip">Sala</label>
                <select id="idSalaEquip" name="idSala">
                    <option value="0">Armazém (sem sala)</option>
                    <?php foreach ($salas as $s) { ?>
                        <option value="<?= e($s['id']) ?>"><?= e($s['nome']) ?></option>
                    <?php } ?>
                </select>
            </p>
        </fieldset>
        <button type="submit" class="botao">Adicionar equipamento</button>
    </form>
</section>
