<?php
$titulo = 'Utilizadores';
$descricao = 'Dados do utilizador, papéis e conta.';
include __DIR__ . '/admin_separadores_tpl.php';
$eu = (int) $u['id'] === (int) $_SESSION['id']; // o administrador não altera a própria conta nem o próprio papel de admin
?>

<p><a href="admin_utilizadores.php" class="botao-secundario">← Voltar aos utilizadores</a></p>

<!-- Dois cartões lado a lado (a mesma grelha e os mesmos cartões da página Treinadores) -->
<section class="grelha-aulas">
    <article class="cartao-aula perfil-treinador">
        <header>
            <?php drawAvatar($u['id'], $u['temFoto'], $u['nome']); ?>
            <h2><?= e($u['nome']) ?></h2>
        </header>

        <?php if ($u['treinador'] && $u['biografia']) { ?>
            <p><?= e($u['biografia']) ?></p>
        <?php } ?>

        <ul class="detalhes">
            <li><strong>Email</strong> <span><?= e($u['email']) ?></span></li>
            <li><strong>Telemóvel</strong> <span><?= e($u['telemovel']) ?></span></li>
            <li><strong>Registo</strong> <span><time datetime="<?= e($u['dataRegisto']) ?>"><?= formatarData($u['dataRegisto']) ?></time></span></li>
            <?php if ($u['membro']) { ?>
                <li><strong>Nascimento</strong> <span><time datetime="<?= e($u['dataNascimento']) ?>"><?= formatarData($u['dataNascimento']) ?></time></span></li>
            <?php } ?>
        </ul>
    </article>

    <article class="cartao-aula">
        <header>
            <h2>Papéis e conta</h2>
        </header>

        <ul class="detalhes">
            <li>
                <strong>Papéis</strong>
                <span>
                    <?php if ($u['membro']) drawEstado('Membro', 'neutro'); ?>
                    <?php if ($u['treinador']) drawEstado('Treinador', 'sucesso'); ?>
                    <?php if ($u['admin']) drawEstado('Admin', 'aviso'); ?>
                </span>
            </li>
            <li>
                <strong>Conta</strong>
                <span><?php if ($u['ativo']) drawEstado('Ativa', 'sucesso'); else drawEstado('Desativada', 'erro'); ?></span>
            </li>
        </ul>

        <footer>
            <?php
            if ($u['treinador']) {
                drawFormAcao('actions/action_alterar_papel.php', array('idUtilizador' => $u['id'], 'papel' => 'TREINADOR', 'acao' => 'remover'), 'Retirar papel de treinador', 'botao-perigo');
            } else {
                drawFormAcao('actions/action_alterar_papel.php', array('idUtilizador' => $u['id'], 'papel' => 'TREINADOR', 'acao' => 'adicionar'), 'Tornar treinador', 'botao-secundario');
            }

            if (!$eu && $u['admin']) {
                drawFormAcao('actions/action_alterar_papel.php', array('idUtilizador' => $u['id'], 'papel' => 'ADMIN', 'acao' => 'remover'), 'Retirar papel de admin', 'botao-perigo');
            } elseif (!$eu) {
                drawFormAcao('actions/action_alterar_papel.php', array('idUtilizador' => $u['id'], 'papel' => 'ADMIN', 'acao' => 'adicionar'), 'Tornar admin', 'botao-secundario');
            }

            if (!$eu && $u['ativo']) {
                drawFormAcao('actions/action_desativar_conta.php', array('idUtilizador' => $u['id']), 'Desativar conta', 'botao-perigo');
            } elseif (!$eu) {
                drawFormAcao('actions/action_ativar_conta.php', array('idUtilizador' => $u['id']), 'Reativar conta', 'botao-secundario');
            }
            ?>
            <?php if ($eu) { ?>
                <p class="nota-tabela">É a tua conta: não podes retirar o teu papel de administrador nem desativá-la.</p>
            <?php } ?>
        </footer>
    </article>
</section>
