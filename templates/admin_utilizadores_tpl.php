<?php
$titulo = 'Utilizadores';
$descricao = 'Procura um utilizador e abre-o para ver os dados e gerir os papéis e a conta.';
include __DIR__ . '/admin_separadores_tpl.php';
?>

<section class="formulario largo">
    <h2>Procurar utilizadores</h2>
    <form action="admin_utilizadores.php" method="get">
        <fieldset class="campos">
            <p>
                <label for="q">Email ou telemóvel</label>
                <input type="search" id="q" name="q" value="<?= e($pesquisa) ?>" placeholder="Ex.: ana@ ou 912">
            </p>
            <p>
                <label for="papel">Papel</label>
                <select id="papel" name="papel">
                    <?php foreach ($papeis as $valor => $texto) { ?>
                        <option value="<?= e($valor) ?>"<?= $valor === $papel ? ' selected' : '' ?>><?= e($texto) ?></option>
                    <?php } ?>
                </select>
            </p>
        </fieldset>
        <div class="acoes">
            <button type="submit" class="botao">Procurar</button>
            <?php if ($temFiltros) { ?>
                <a href="admin_utilizadores.php" class="botao-secundario">Limpar</a>
            <?php } ?>
        </div>
    </form>
</section>

<section class="bloco">
    <?php if (empty($utilizadores)) { ?>
        <p class="vazio">Nenhum utilizador corresponde à pesquisa.</p>
    <?php } else { ?>
        <p class="resultados"><?= count($utilizadores) ?> <?= count($utilizadores) === 1 ? 'utilizador' : 'utilizadores' ?></p>
        <div class="tabela-scroll">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Papéis</th>
                        <th>Conta</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($utilizadores as $u) { ?>
                        <tr>
                            <td><?= e($u['nome']) ?></td>
                            <td><?= e($u['email']) ?></td>
                            <td>
                                <?php if ($u['membro']) drawEstado('Membro', 'neutro'); ?>
                                <?php if ($u['treinador']) drawEstado('Treinador', 'sucesso'); ?>
                                <?php if ($u['admin']) drawEstado('Admin', 'aviso'); ?>
                            </td>
                            <td><?php if ($u['ativo']) drawEstado('Ativa', 'sucesso'); else drawEstado('Desativada', 'erro'); ?></td>
                            <td><a href="admin_utilizador.php?id=<?= e($u['id']) ?>" class="botao-secundario">Ver</a></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>
