<?php
$titulo = 'Utilizadores';
$descricao = 'Dados do utilizador, papéis e conta.';
include __DIR__ . '/admin_separadores_tpl.php';
$eu = (int) $u['id'] === (int) $_SESSION['id']; // o administrador não altera a própria conta nem o próprio papel de admin
?>

<p><a href="admin_utilizadores.php">← Voltar aos utilizadores</a></p>

<!-- Página simples: só os dados, sem cartões -->
<?php drawAvatar($u['id'], $u['temFoto'], $u['nome']); ?>
<h2><?= e($u['nome']) ?></h2>

<?php if ($u['treinador'] && $u['biografia']) { ?>
    <p><?= e($u['biografia']) ?></p>
<?php } ?>

<p><strong>Email:</strong> <?= e($u['email']) ?></p>
<p><strong>Telemóvel:</strong> <?= e($u['telemovel']) ?></p>
<p><strong>Registo:</strong> <time datetime="<?= e($u['dataRegisto']) ?>"><?= formatarData($u['dataRegisto']) ?></time></p>
<?php if ($u['membro']) { ?>
    <p><strong>Nascimento:</strong> <time datetime="<?= e($u['dataNascimento']) ?>"><?= formatarData($u['dataNascimento']) ?></time></p>
    <p><strong>Treinador (PT):</strong> <?= $pt ? e($pt['nome']) : 'Sem treinador atribuído' ?></p>
<?php } ?>

<?php
// Os papéis numa frase (ex.: «Membro, Treinador»)
$papeis = array();
if ($u['membro']) $papeis[] = 'Membro';
if ($u['treinador']) $papeis[] = 'Treinador';
if ($u['admin']) $papeis[] = 'Admin';
?>
<p><strong>Papéis:</strong> <?= e(implode(', ', $papeis)) ?></p>
<p><strong>Conta:</strong> <?= $u['ativo'] ? 'Ativa' : 'Desativada' ?></p>

<?php if ($u['treinador']) { ?>
    <h3>Certificações validadas</h3>
    <?php if (empty($certificacoes)) { ?>
        <p class="vazio">Ainda não tem certificações validadas.</p>
    <?php } else { ?>
        <div class="tabela-scroll">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Modalidade</th>
                        <th>Certificação</th>
                        <th>Entidade</th>
                        <th>Obtida em</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($certificacoes as $c) { ?>
                        <tr>
                            <td><?= e($c['modalidade']) ?></td>
                            <td><?= e($c['nome']) ?></td>
                            <td><?= e($c['entidadeEmissora']) ?></td>
                            <td><time datetime="<?= e($c['dataObtencao']) ?>"><?= formatarData($c['dataObtencao']) ?></time></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
<?php } ?>

<h3>Ações</h3>
<div class="acoes">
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
</div>
<?php if ($eu) { ?>
    <p>É a tua conta: não podes retirar o teu papel de administrador nem desativá-la.</p>
<?php } ?>
