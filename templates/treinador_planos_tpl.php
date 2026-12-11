<?php
$titulo = 'Planos de treino';
$descricao = 'Cria planos e define os exercícios. Depois atribui-os numa avaliação física.';
include __DIR__ . '/treinador_separadores_tpl.php';
?>

<?php if ($plano) { ?>
<section class="bloco">
    <h2><?= e($plano['nome']) ?></h2>
    <p>
        <?php if ($plano['objetivo']) { ?><?= e($plano['objetivo']) ?> · <?php } ?>
        <?= e($plano['frequenciaSemanal']) ?>× por semana · <?= e($plano['duracaoSemanas']) ?> semanas
    </p>

    <?php if (empty($itens)) { ?>
        <p class="vazio">Este plano ainda não tem exercícios.</p>
    <?php } else { ?>
        <div class="tabela-scroll">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Exercício</th>
                        <th>Séries</th>
                        <th>Repetições</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($itens as $item) { ?>
                        <tr>
                            <td><?= e($item['ordem']) ?></td>
                            <td><?= e($item['exercicio']) ?></td>
                            <td><?= e($item['series']) ?></td>
                            <td><?= e($item['repeticoes']) ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>

<section class="formulario largo">
    <h2>Adicionar exercício</h2>
    <form action="actions/action_adicionar_exercicio.php" method="post">
        <?php drawCsrf(); ?>
        <input type="hidden" name="idPlano" value="<?= e($plano['id']) ?>">
        <fieldset class="campos">
            <p>
                <label for="exercicio">Exercício</label>
                <input type="text" id="exercicio" name="exercicio" required>
            </p>
            <p>
                <label for="series">Séries</label>
                <input type="number" id="series" name="series" min="1" required>
            </p>
            <p>
                <label for="repeticoes">Repetições</label>
                <input type="number" id="repeticoes" name="repeticoes" min="1" required>
            </p>
        </fieldset>
        <button type="submit" class="botao">Adicionar ao plano</button>
    </form>
</section>
<?php } ?>

<section class="bloco">
    <h2>Os meus planos</h2>
    <?php if (empty($planos)) { ?>
        <p class="vazio">Ainda não existem planos.</p>
    <?php } else { ?>
        <div class="tabela-scroll">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Objetivo</th>
                        <th>Frequência</th>
                        <th>Duração</th>
                        <th>Exercícios</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($planos as $p) { ?>
                        <tr>
                            <td><?= e($p['nome']) ?></td>
                            <td><?= e($p['objetivo']) ?></td>
                            <td><?= e($p['frequenciaSemanal']) ?>× / semana</td>
                            <td><?= e($p['duracaoSemanas']) ?> semanas</td>
                            <td><?= e($p['totalExercicios']) ?></td>
                            <td><a href="treinador_planos.php?id=<?= e($p['id']) ?>" class="botao-secundario">Ver / editar</a></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>

<section class="formulario largo">
    <h2>Novo plano</h2>
    <form action="actions/action_criar_plano.php" method="post">
        <?php drawCsrf(); ?>
        <fieldset class="campos">
            <p>
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" required>
            </p>
            <p>
                <label for="objetivo">Objetivo</label>
                <input type="text" id="objetivo" name="objetivo" placeholder="Ex.: ganho de massa muscular" required>
            </p>
            <p>
                <label for="frequenciaSemanal">Frequência semanal (1–7)</label>
                <input type="number" id="frequenciaSemanal" name="frequenciaSemanal" min="1" max="7" required>
            </p>
            <p>
                <label for="duracaoSemanas">Duração (semanas)</label>
                <input type="number" id="duracaoSemanas" name="duracaoSemanas" min="1" required>
            </p>
        </fieldset>
        <button type="submit" class="botao">Criar plano</button>
    </form>
</section>
