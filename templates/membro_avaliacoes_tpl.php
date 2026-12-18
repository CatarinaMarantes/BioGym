<?php
// Template de membro_avaliacoes.php. Recebe $treinador, $mostrarCalendario, $dias, $calendario, $semana,
// $proximas (marcações futuras), $historico (marcações passadas) e $avaliacoes (as medições).
$titulo = 'Avaliações físicas';
$descricao = 'Marca uma avaliação com o teu treinador e consulta as medições registadas ao longo do tempo.';
include __DIR__ . '/membro_separadores_tpl.php';
?>

<section class="formulario largo">
    <h2>Marcar avaliação</h2>
    <?php if (!$treinador) { ?>
        <p>Ainda não tens um treinador atribuído, porque de momento não há treinadores disponíveis.</p>
    <?php } else { ?>
        <!-- O treinador é sempre o do membro (Membro.idTreinador), sorteado quando se registou -->
        <p>O teu treinador: <strong><?= e($treinador['nome']) ?></strong></p>

        <!-- Escolher um bloco livre no calendário do teu treinador (o mesmo do personal training) -->
        <!-- O calendário é o mesmo das sessões de PT (calendario_pt_tpl.php). Antes de o incluir,
             muda-se a página, a action e o texto, para servir para as avaliações -->
        <?php if ($mostrarCalendario) {
            $urlCalendario = 'membro_avaliacoes.php';
            $acaoMarcar = 'actions/action_marcar_avaliacao.php';
            $textoPendente = 'A avaliação fica pendente até o treinador a confirmar.';
            include __DIR__ . '/calendario_pt_tpl.php';
        } ?>
    <?php } ?>
</section>

<section class="bloco">
    <h2>Próximas avaliações</h2>
    <?php if (empty($proximas)) { ?>
        <p class="vazio">Não tens avaliações marcadas.</p>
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
                    <?php // estadoSessaoPT devolve array(texto, cor), ex.: array('Pendente', 'aviso');
                    // drawEstado desenha a etiqueta colorida com esse texto e essa cor
                    foreach ($proximas as $s) {
                        $estado = estadoSessaoPT($s); ?>
                        <tr>
                            <td><time datetime="<?= e($s['data']) ?>"><?= formatarData($s['data']) ?></time></td>
                            <td><?= e($s['horaInicio']) ?>–<?= e($s['horaFim']) ?></td>
                            <td><?= e($s['treinador']) ?></td>
                            <td><?php drawEstado($estado[0], $estado[1]); ?></td>
                            <td><?php drawFormAcao('actions/action_cancelar_avaliacao.php', array('idAvaliacao' => $s['id']), 'Cancelar', 'botao-perigo'); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>

<section class="bloco">
    <h2>Medições registadas</h2>
    <?php if (empty($avaliacoes)) { ?>
        <p class="vazio">Ainda não tens avaliações físicas registadas. Marca uma avaliação com o teu treinador.</p>
    <?php } else { ?>
        <div class="tabela-scroll">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Peso</th>
                        <th>Altura</th>
                        <th>IMC</th>
                        <th>Gordura</th>
                        <th>Cintura</th>
                        <th>Peito</th>
                        <th>Braço</th>
                        <th>Coxa</th>
                        <th>Treinador</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($avaliacoes as $a) { ?>
                        <tr>
                            <td><time datetime="<?= e($a['data']) ?>"><?= formatarData($a['data']) ?></time></td>
                            <!-- valorOuTraco mostra o valor com a unidade (75,9 kg), ou um traço se não foi medido -->
                            <td><?= valorOuTraco($a['peso'], 'kg') ?></td>
                            <td><?= valorOuTraco($a['altura'], 'm') ?></td>
                            <!-- O IMC não está guardado: calcula-se com o peso e a altura (peso / altura²).
                                 number_format(..., 1, ',', '') mostra 1 casa decimal com vírgula: 24,0 -->
                            <td><?= number_format(calcularImc($a['peso'], $a['altura']), 1, ',', '') ?></td>
                            <td><?= valorOuTraco($a['percentagemGordura'], '%') ?></td>
                            <td><?= valorOuTraco($a['perimetroCintura'], 'cm') ?></td>
                            <td><?= valorOuTraco($a['perimetroPeito'], 'cm') ?></td>
                            <td><?= valorOuTraco($a['perimetroBraco'], 'cm') ?></td>
                            <td><?= valorOuTraco($a['perimetroCoxa'], 'cm') ?></td>
                            <td><?= e($a['treinador']) ?></td> 
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>

<!-- O histórico de marcações só aparece se houver alguma -->
<?php if (!empty($historico)) { ?>
<section class="bloco">
    <h2>Histórico de marcações</h2>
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
</section>
<?php } ?>
