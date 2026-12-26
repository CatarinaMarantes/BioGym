<?php
$titulo = 'Certificações';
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

<!-- Certificações já validadas: o administrador vê quem está certificado em cada modalidade.
     O filtro vai no URL (GET), como em admin_aulas.php -->
<section class="bloco">
    <h2>Validadas</h2>
    <form action="admin_certificacoes.php" method="get">
        <p>
            <label for="modalidade">Modalidade</label>
            <select id="modalidade" name="modalidade">
                <option value="0">Todas</option>
                <?php foreach ($modalidades as $m) { ?>
                    <option value="<?= e($m['id']) ?>"<?= $filtroModalidade === (int) $m['id'] ? ' selected' : '' ?>><?= e($m['nome']) ?></option>
                <?php } ?>
            </select>
        </p>
        <p><button type="submit" class="botao">Filtrar</button></p>
    </form>
    <?php if (empty($validadas)) { ?>
        <p class="vazio">Não há certificações validadas<?= $filtroModalidade > 0 ? ' nesta modalidade' : '' ?>.</p>
    <?php } else { ?>
        <div class="tabela-scroll">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Treinador</th>
                        <th>Modalidade</th>
                        <th>Certificação</th>
                        <th>Entidade</th>
                        <th>Validada em</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($validadas as $c) { ?>
                        <tr>
                            <td><a href="admin_utilizador.php?id=<?= e($c['idTreinador']) ?>"><?= e($c['treinador']) ?></a></td>
                            <td><?= e($c['modalidade']) ?></td>
                            <td><?= e($c['nome']) ?></td>
                            <td><?= e($c['entidadeEmissora']) ?></td>
                            <td><?php if ($c['dataValidacao']) { ?><time datetime="<?= e($c['dataValidacao']) ?>"><?= formatarData($c['dataValidacao']) ?></time><?php } else { ?>—<?php } ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>
