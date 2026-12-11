<?php
$titulo = 'Utilizadores';
$descricao = 'Consulta os utilizadores e gere os papéis de treinador e administrador.';
include __DIR__ . '/admin_separadores_tpl.php';
?>

<section class="bloco">
    <div class="tabela-scroll">
        <table class="tabela">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Registo</th>
                    <th>Papéis</th>
                    <th>Treinador</th>
                    <th>Administrador</th>
                    <th>Conta</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($utilizadores as $u) { ?>
                    <tr>
                        <td><?= e($u['nome']) ?></td>
                        <td><?= e($u['email']) ?></td>
                        <td><time datetime="<?= e($u['dataRegisto']) ?>"><?= formatarData($u['dataRegisto']) ?></time></td>
                        <td>
                            <?php if ($u['membro']) drawEstado('Membro', 'neutro'); ?>
                            <?php if ($u['treinador']) drawEstado('Treinador', 'sucesso'); ?>
                            <?php if ($u['admin']) drawEstado('Admin', 'aviso'); ?>
                        </td>
                        <td>
                            <?php if ($u['treinador']) {
                                drawFormAcao('actions/action_alterar_papel.php', array('idUtilizador' => $u['id'], 'papel' => 'TREINADOR', 'acao' => 'remover'), 'Retirar', 'botao-perigo');
                            } else {
                                drawFormAcao('actions/action_alterar_papel.php', array('idUtilizador' => $u['id'], 'papel' => 'TREINADOR', 'acao' => 'adicionar'), 'Tornar treinador', 'botao-secundario');
                            } ?>
                        </td>
                        <td>
                            <?php if ($u['admin']) {
                                if ((int) $u['id'] !== (int) $_SESSION['id']) {
                                    drawFormAcao('actions/action_alterar_papel.php', array('idUtilizador' => $u['id'], 'papel' => 'ADMIN', 'acao' => 'remover'), 'Retirar', 'botao-perigo');
                                } else { ?>
                                    <span class="nota-tabela">És tu</span>
                                <?php }
                            } else {
                                drawFormAcao('actions/action_alterar_papel.php', array('idUtilizador' => $u['id'], 'papel' => 'ADMIN', 'acao' => 'adicionar'), 'Tornar admin', 'botao-secundario');
                            } ?>
                        </td>
                        <td>
                            <?php if ((int) $u['id'] === (int) $_SESSION['id']) { ?>
                                <?php drawEstado('Ativa', 'sucesso'); ?>
                            <?php } elseif ($u['ativo']) { ?>
                                <?php drawFormAcao('actions/action_desativar_conta.php', array('idUtilizador' => $u['id']), 'Desativar', 'botao-perigo'); ?>
                            <?php } else { ?>
                                <?php drawEstado('Desativada', 'erro'); ?>
                                <?php drawFormAcao('actions/action_ativar_conta.php', array('idUtilizador' => $u['id']), 'Reativar', 'botao-secundario'); ?>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <p class="nota-tabela">
        Todos os utilizadores têm de ter pelo menos um papel. Um treinador com aulas, sessões,
        certificações, avaliações ou planos de treino não pode deixar de o ser. Uma conta desativada não
        consegue iniciar sessão: as inscrições e sessões futuras de um membro são canceladas, e um
        treinador só pode ser desativado sem aulas nem sessões futuras.
    </p>
</section>
