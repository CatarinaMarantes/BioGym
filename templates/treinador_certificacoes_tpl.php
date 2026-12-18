<?php
$titulo = 'Certificações';
$descricao = 'Só podes dar aulas das modalidades em que tens uma certificação validada por um administrador.';
include __DIR__ . '/treinador_separadores_tpl.php';
?>

<section class="bloco">
    <h2>As minhas certificações</h2>
    <?php if (empty($certificacoes)) { ?>
        <p class="vazio">Ainda não registaste certificações.</p>
    <?php } else { ?>
        <div class="tabela-scroll">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Modalidade</th>
                        <th>Certificação</th>
                        <th>Entidade</th>
                        <th>Obtida em</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($certificacoes as $c) { ?>
                        <tr>
                            <td><?= e($c['modalidade']) ?></td>
                            <td><?= e($c['nome']) ?></td>
                            <td><?= e($c['entidadeEmissora']) ?></td>
                            <td><time datetime="<?= e($c['dataObtencao']) ?>"><?= formatarData($c['dataObtencao']) ?></time></td>
                            <td>
                                <?php if ($c['validada']) {
                                    drawEstado('Validada', 'sucesso');
                                } else {
                                    drawEstado('Por validar', 'aviso');
                                } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>

<section class="formulario largo">
    <h2>Registar certificação</h2>
    <form action="actions/action_registar_certificacao.php" method="post">
        <?php echo csrf_field(); ?>
        <fieldset class="campos">
            <p>
                <label for="idModalidade">Modalidade</label>
                <select id="idModalidade" name="idModalidade" required>
                    <option value="">Escolher…</option>
                    <?php foreach ($modalidades as $m) { ?>
                        <option value="<?= e($m['id']) ?>"><?= e($m['nome']) ?></option>
                    <?php } ?>
                </select>
            </p>
            <p>
                <label for="nome">Nome da certificação</label>
                <input type="text" id="nome" name="nome" required>
            </p>
            <p>
                <label for="entidade">Entidade emissora</label>
                <input type="text" id="entidade" name="entidade" required>
            </p>
            <p>
                <label for="dataObtencao">Data de obtenção</label>
                <input type="date" id="dataObtencao" name="dataObtencao" max="<?= date('Y-m-d') ?>" required>
            </p>
        </fieldset>
        <button type="submit" class="botao">Registar</button>
    </form>
</section>
