<?php
// Template de membro_pt.php. Recebe $treinador, $mostrarCalendario, $dias, $calendario, $semana,
// $proximas (sessões futuras) e $historico (sessões passadas ou canceladas).
$titulo = 'Personal training';
$descricao = 'Agenda sessões individuais com o teu treinador.';
include __DIR__ . '/membro_separadores_tpl.php';
?>

<section class="formulario largo">
    <h2>Marcar sessão</h2>
    <?php if (!$treinador) { ?>
        <p>Ainda não tens um treinador atribuído, porque de momento não há treinadores disponíveis.</p>
    <?php } else { ?>
        <!-- O treinador é sempre o do membro (Membro.idTreinador), sorteado quando se registou -->
        <p>O teu treinador: <strong><?= e($treinador['nome']) ?></strong></p>

        <!-- Escolher um bloco livre no calendário do teu treinador -->
        <!-- Sem mudar nada, o calendário usa membro_pt.php e actions/action_marcar_pt.php -->
        <?php if ($mostrarCalendario) include __DIR__ . '/calendario_pt_tpl.php'; ?>
    <?php } ?>
</section>

<section class="bloco">
    <h2>Próximas sessões</h2>
    <?php if (empty($proximas)) { ?>
        <p class="vazio">Não tens sessões agendadas.</p>
    <?php } else { ?>
        <div class="tabela-scroll">
            <table class="tabela">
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
                    <?php // estadoSessaoPT devolve array(texto, cor) para a etiqueta do estado (Pendente, Confirmada, ...)
                    foreach ($proximas as $s) {
                        $estado = estadoSessaoPT($s); ?>
                        <tr>
                            <td><time datetime="<?= e($s['data']) ?>"><?= formatarData($s['data']) ?></time></td>
                            <td><?= e($s['horaInicio']) ?>–<?= e($s['horaFim']) ?></td>
                            <td><?= e($s['treinador']) ?></td>
                            <td><?php drawEstado($estado[0], $estado[1]); ?></td>
                            <!-- Botão «Cancelar»: formulário POST com o id da sessão -->
                            <td><?php drawFormAcao('actions/action_cancelar_pt.php', array('idSessao' => $s['id']), 'Cancelar', 'botao-perigo'); ?></td>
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
                        <th>Treinador</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($historico as $s) {
                        $estado = estadoSessaoPT($s); ?>
                        <tr>
                            <td><time datetime="<?= e($s['data']) ?>"><?= formatarData($s['data']) ?></time></td>
                            <td><?= e($s['horaInicio']) ?>–<?= e($s['horaFim']) ?></td>
                            <td><?= e($s['treinador']) ?></td>
                            <td><?php drawEstado($estado[0], $estado[1]); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>
