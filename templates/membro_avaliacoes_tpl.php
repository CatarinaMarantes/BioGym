<?php
$titulo = 'Avaliações físicas';
$descricao = 'Marca uma avaliação com um treinador e consulta as medições registadas ao longo do tempo.';
include __DIR__ . '/membro_separadores_tpl.php';
?>

<section class="formulario largo">
    <h2>Marcar avaliação</h2>
    <?php if (empty($treinadores)) { ?>
        <p>Não existem treinadores disponíveis.</p>
    <?php } else { ?>
        <!-- 1.º passo: escolher o treinador (uma ligação para cada um) -->
        <p>Escolhe o treinador:</p>
        <div class="escolher-treinador">
            <?php foreach ($treinadores as $t) {
                // O treinador escolhido fica com o botão verde
                $classe = $t['id'] == $idTreinador ? 'botao' : 'botao-secundario'; ?>
                <a class="<?= $classe ?>" href="membro_avaliacoes.php?treinador=<?= e($t['id']) ?>"><?= e($t['nome']) ?></a>
            <?php } ?>
        </div>

        <!-- 2.º passo: escolher um bloco livre no calendário (o mesmo do personal training) -->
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
                    <?php foreach ($proximas as $s) {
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
        <p class="vazio">Ainda não tens avaliações físicas registadas. Marca uma avaliação com um dos nossos treinadores.</p>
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
                            <td><?= valorOuTraco($a['peso'], 'kg') ?></td>
                            <td><?= valorOuTraco($a['altura'], 'm') ?></td>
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
