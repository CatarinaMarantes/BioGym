<?php
$titulo = 'Planos de treino';
$descricao = 'Cria planos e define os exercícios. Depois atribui-os numa avaliação física.';
include __DIR__ . '/treinador_separadores_tpl.php';
?>

<?php if ($plano) { ?>
<p><a href="treinador_planos.php" class="ligacao-voltar">&larr; Voltar aos meus planos</a></p>

<!-- Um plano por página: dados do plano, lista de exercícios e, por baixo, o formulário de
     adicionar (ou de editar) um exercício. Os formulários de edição aparecem no sítio dos dados
     que estão a ser editados, por isso a página não «salta» para o topo. -->
<?php if ($editarPlano) { ?>
<section class="formulario largo">
    <h2>Editar plano</h2>
    <form action="actions/action_editar_plano.php" method="post">
        <?php drawCsrf(); ?>
        <input type="hidden" name="idPlano" value="<?= e($plano['id']) ?>">
        <fieldset class="campos">
            <p>
                <label for="editNome">Nome</label>
                <input type="text" id="editNome" name="nome" value="<?= e($plano['nome']) ?>" required>
            </p>
            <p>
                <label for="editObjetivo">Objetivo</label>
                <input type="text" id="editObjetivo" name="objetivo" value="<?= e($plano['objetivo']) ?>" required>
            </p>
            <p>
                <label for="editFrequencia">Frequência semanal (1–7)</label>
                <input type="number" id="editFrequencia" name="frequenciaSemanal" min="1" max="7" value="<?= e($plano['frequenciaSemanal']) ?>" required>
            </p>
            <p>
                <label for="editDuracao">Duração (semanas)</label>
                <input type="number" id="editDuracao" name="duracaoSemanas" min="1" value="<?= e($plano['duracaoSemanas']) ?>" required>
            </p>
        </fieldset>
        <button type="submit" class="botao">Guardar alterações</button>
        <a href="treinador_planos.php?id=<?= e($plano['id']) ?>" class="botao-secundario">Cancelar</a>
    </form>
</section>
<?php } ?>

<section class="bloco">
    <?php if (!$editarPlano) { ?>
    <div class="bloco-topo">
        <h2><?= e($plano['nome']) ?></h2>
        <a href="treinador_planos.php?id=<?= e($plano['id']) ?>&amp;editar_plano=1" class="botao-secundario">Editar plano</a>
    </div>
    <p class="resumo-plano">
        <?php if ($plano['objetivo']) { ?><?= e($plano['objetivo']) ?> · <?php } ?>
        <?= e($plano['frequenciaSemanal']) ?>× por semana · <?= e($plano['duracaoSemanas']) ?> semanas
    </p>
    <?php } else { ?>
    <h2>Exercícios</h2>
    <?php } ?>

    <?php if (empty($itens)) { ?>
        <p class="vazio">Este plano ainda não tem exercícios. Adiciona o primeiro no formulário abaixo.</p>
    <?php } else { ?>
        <div class="tabela-scroll">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Exercício</th>
                        <th>Séries</th>
                        <th>Repetições</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $numero = 1; // número de cada exercício na lista (1, 2, 3, ...)
                    foreach ($itens as $item) { ?>
                        <tr>
                            <td><?= $numero++ ?></td>
                            <td><?= e($item['exercicio']) ?></td>
                            <td><?= e($item['series']) ?></td>
                            <td><?= e($item['repeticoes']) ?></td>
                            <td>
                                <span class="acoes">
                                    <a href="treinador_planos.php?id=<?= e($plano['id']) ?>&amp;editar_item=<?= e($item['id']) ?>#exercicio" class="botao-secundario">Editar</a>
                                    <?php drawFormAcao('actions/action_remover_exercicio.php', array('idPlano' => $plano['id'], 'idItem' => $item['id']), 'Remover', 'botao-perigo'); ?>
                                </span>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>

<?php if ($editarItem) { ?>
<section class="formulario largo" id="exercicio">
    <h2>Editar exercício</h2>
    <form action="actions/action_editar_exercicio.php" method="post">
        <?php drawCsrf(); ?>
        <input type="hidden" name="idPlano" value="<?= e($plano['id']) ?>">
        <input type="hidden" name="idItem" value="<?= e($editarItem['id']) ?>">
        <fieldset class="campos">
            <p>
                <label for="editExercicio">Exercício</label>
                <input type="text" id="editExercicio" name="exercicio" value="<?= e($editarItem['exercicio']) ?>" required>
            </p>
            <p>
                <label for="editSeries">Séries</label>
                <input type="number" id="editSeries" name="series" min="1" value="<?= e($editarItem['series']) ?>" required>
            </p>
            <p>
                <label for="editRepeticoes">Repetições</label>
                <input type="number" id="editRepeticoes" name="repeticoes" min="1" value="<?= e($editarItem['repeticoes']) ?>" required>
            </p>
        </fieldset>
        <button type="submit" class="botao">Guardar alterações</button>
        <a href="treinador_planos.php?id=<?= e($plano['id']) ?>" class="botao-secundario">Cancelar</a>
    </form>
</section>
<?php } else { ?>
<section class="formulario largo" id="exercicio">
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
<?php } else { ?>
<!-- Sem ?id= mostra a lista dos planos e o formulário para criar um novo -->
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
<?php } ?>
