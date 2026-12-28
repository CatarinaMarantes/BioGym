<?php
// Template de membro_pt.php
$titulo = 'Personal training';
$descricao = 'Agenda sessões individuais com o teu treinador.';
include __DIR__ . '/membro_separadores_tpl.php';
?>

<section>
    <h2>Marcar sessão</h2>
    <?php if (!$treinador) { ?>
        <p>Ainda não tens um treinador atribuído, porque de momento não há treinadores disponíveis.</p>
    <?php } else { ?>
        <!-- O treinador é sempre o do membro (Membro.idTreinador), sorteado quando se registou -->
        <p>O teu treinador: <strong><?= e($treinador['nome']) ?></strong></p>

        <!-- Escolher um bloco livre no calendário do teu treinador -->
        <?php
        $urlCalendario = 'membro_pt.php';
        $acaoMarcar = 'actions/action_marcar_pt.php';
        include __DIR__ . '/calendario_pt_tpl.php';
        ?>
    <?php } ?>
</section>

<section>
    <h2>Próximas sessões</h2>
    <?php if (empty($proximas)) { ?>
        <p>Não tens sessões agendadas.</p>
    <?php } else { ?>
        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Horário</th>
                    <th>Treinador</th>
                    <th>Estado</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($proximas as $s) { ?>
                    <tr>
                        <td><time datetime="<?= e($s['data']) ?>"><?= formatarData($s['data']) ?></time></td>
                        <td><?= e($s['horaInicio']) ?>–<?= e($s['horaFim']) ?></td>
                        <td><?= e($s['treinador']) ?></td>
                        <td><?php drawEstadoSessaoPT($s); ?></td>
                        <!-- Botão «Cancelar»: formulário POST com o id da sessão -->
                        <td><?php drawFormAcao('actions/action_cancelar_pt.php', array('idSessao' => $s['id']), 'Cancelar', 'botao-perigo'); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } ?>
</section>

<section>
    <h2>Histórico</h2>
    <?php if (empty($historico)) { ?>
        <p>Ainda não tens sessões no histórico.</p>
    <?php } else { ?>
        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Horário</th>
                    <th>Treinador</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($historico as $s) { ?>
                    <tr>
                        <td><time datetime="<?= e($s['data']) ?>"><?= formatarData($s['data']) ?></time></td>
                        <td><?= e($s['horaInicio']) ?>–<?= e($s['horaFim']) ?></td>
                        <td><?= e($s['treinador']) ?></td>
                        <td><?php drawEstadoSessaoPT($s); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } ?>
</section>
