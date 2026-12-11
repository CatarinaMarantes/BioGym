<?php
$titulo = 'Validar certificações';
$descricao = 'Um treinador só pode dar aulas de uma modalidade depois de a certificação ser validada.';
include __DIR__ . '/admin_separadores_tpl.php';
?>

<section class="bloco">
    <h2>Por validar</h2>
    <?php if (empty($pendentes)) { ?>
        <p class="vazio">Não existem certificações por validar.</p>
    <?php } else { ?>
        <div class="tabela-scroll">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Treinador</th>
                        <th>Modalidade</th>
                        <th>Certificação</th>
                        <th>Entidade</th>
                        <th>Obtida em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pendentes as $c) {
                        $campos = array('idCertificacao' => $c['id']);
                        ?>
                        <tr>
                            <td><?= e($c['treinador']) ?></td>
                            <td><?= e($c['modalidade']) ?></td>
                            <td><?= e($c['nome']) ?></td>
                            <td><?= e($c['entidadeEmissora']) ?></td>
                            <td><time datetime="<?= e($c['dataObtencao']) ?>"><?= formatarData($c['dataObtencao']) ?></time></td>
                            <td>
                                <div class="acoes">
                                    <?php drawFormAcao('actions/action_validar_certificacao.php', $campos, 'Validar');
                                    drawFormAcao('actions/action_rejeitar_certificacao.php', $campos, 'Rejeitar', 'botao-perigo'); ?>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>
