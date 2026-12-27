<?php
$titulo = 'Utilizadores';
$descricao = 'Procura um utilizador e abre-o para ver os dados e gerir os papéis e a conta.';
include __DIR__ . '/admin_separadores_tpl.php';
?>

<section>
    <h2>Procurar utilizadores</h2>
    <form id="filtros" action="admin_utilizadores.php" method="get">
        <input type="search" name="q" placeholder="Email ou telemóvel" value="<?= e($pesquisa) ?>">
        <select name="papel">
            <?php foreach ($papeis as $valor => $texto) { ?>
                <option value="<?= e($valor) ?>"<?= $papel == $valor ? ' selected' : '' ?>><?= e($texto) ?></option>
            <?php } ?>
        </select>
        <select name="conta">
            <?php foreach ($contas as $valor => $texto) { ?>
                <option value="<?= e($valor) ?>"<?= $conta == $valor ? ' selected' : '' ?>><?= e($texto) ?></option>
            <?php } ?>
        </select>
        <button class="botao">Procurar</button>
        <a href="admin_utilizadores.php">Limpar</a>
    </form>
</section>

<section>
    <?php if (empty($utilizadores)) { ?>
        <p>Nenhum utilizador corresponde à pesquisa.</p>
    <?php } else { ?>
        <p>Utilizadores encontrados: <?= count($utilizadores) ?></p>
        <div class="tabela-scroll">
            <table>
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
                                <?php if ($u['membro']) echo 'Membro '; ?>
                                <?php if ($u['treinador']) echo 'Treinador '; ?>
                                <?php if ($u['admin']) echo 'Admin'; ?>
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
