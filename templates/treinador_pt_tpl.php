<?php
$titulo = 'Sessões de personal training';
$descricao = 'Confirma pedidos, cancela sessões e conclui as que já aconteceram.';
include __DIR__ . '/treinador_separadores_tpl.php';
?>

<section class="bloco">
    <h2>Por tratar</h2>
    <?php if (empty($ativas)) { ?>
        <p class="vazio">Não tens sessões pendentes ou confirmadas.</p>
    <?php } else { ?>
        <div class="tabela-scroll"> 
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Horário</th>
                        <th>Membro</th>
                        <th>Estado</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ativas as $s) {
                        $estado = estadoSessaoPT($s);
                        $comecou = dataHoraJaComecou($s['data'], $s['horaInicio']); ?>
                        <tr>
                            <td><time datetime="<?= e($s['data']) ?>"><?= formatarData($s['data']) ?></time></td>
                            <td><?= e($s['horaInicio']) ?>–<?= e($s['horaFim']) ?></td>
                            <td><?= e($s['membro']) ?></td>                          
                            <td><?php drawEstado($estado[0], $estado[1]); ?></td>
                            <td>
                                <div class="acoes"> 
                                    <?php if ($s['estado'] === 'PENDENTE' && !$comecou) {
                                        drawFormAcao('actions/action_confirmar_pt.php', array('idSessao' => $s['id']), 'Confirmar');
                                    }
                                    if ($s['estado'] === 'CONFIRMADA' && $comecou) {
                                        drawFormAcao('actions/action_concluir_pt.php', array('idSessao' => $s['id']), 'Concluir');
                                    }
                                    if (!$comecou) {
                                        drawFormAcao('actions/action_recusar_pt.php', array('idSessao' => $s['id']), $s['estado'] === 'PENDENTE' ? 'Recusar' : 'Cancelar', 'botao-perigo');
                                    } ?>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>

<section class="bloco">
    <h2>Histórico</h2>
    <?php if (empty($historico)) { ?>
        <p class="vazio">Ainda não tens sessões no histórico.</p>
    <?php } else { ?>
        <div class="tabela-scroll">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Horário</th>
                        <th>Membro</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($historico as $s) {
                        $estado = estadoSessaoPT($s); ?>
                        <tr>
                            <td><time datetime="<?= e($s['data']) ?>"><?= formatarData($s['data']) ?></time></td>
                            <td><?= e($s['horaInicio']) ?>–<?= e($s['horaFim']) ?></td>
                            <td><?= e($s['membro']) ?></td>                                                      
                            <td><?php drawEstado($estado[0], $estado[1]); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>
