<?php
$titulo = 'Modalidades';
$descricao = 'Cria e edita as modalidades do ginásio. As aulas e as certificações dos treinadores usam esta lista.';
include __DIR__ . '/admin_separadores_tpl.php';
?>
<!-- Bloco principal com a listagem das modalidades e métricas associadas -->
<section class="bloco">
    <h2>Modalidades</h2>
    <!-- Não há opção de apagar para preservar o histórico de aulas e certificações -->
    <p class="ajuda">Uma modalidade não pode ser apagada, porque as aulas e as certificações antigas continuam a usá-la.</p>
    <div class="tabela-scroll">
        <table class="tabela">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Aulas</th>
                    <th>Treinadores certificados</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <!-- Percorre todas as modalidades carregadas pelo controlador ($modalidades) -->
                <?php foreach ($modalidades as $m) { ?>
                    <tr>
                        <td><?= e($m['nome']) ?></td>
                        <td><?= $m['descricao'] ? e($m['descricao']) : '—' ?></td>
                        <td><?= e($m['totalAulas']) ?></td>
                        <td><?= e($m['totalTreinadores']) ?></td>
                        <td><a href="admin_modalidades.php?editar=<?= e($m['id']) ?>" class="botao-secundario">Editar</a></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>


<!-- O mesmo formulário serve para criar e para editar -->
<section class="formulario largo">
    <!-- Muda o título conforme estejamos em modo de edição ou criação -->
    <h2><?= $editar ? 'Editar modalidade' : 'Nova modalidade' ?></h2>
    <form action="actions/<?= $editar ? 'action_editar_modalidade.php' : 'action_criar_modalidade.php' ?>" method="post">
        <?php drawCsrf(); ?>
        <!-- Em modo de edição, envia o id da modalidade num campo oculto -->
        <?php if ($editar) { ?>
            <input type="hidden" name="idModalidade" value="<?= e($editar['id']) ?>">
        <?php } ?>
        <fieldset class="campos">
            <p>
                <label for="nomeModalidade">Nome</label>
        <!-- Se estiver a editar, preenche o input com o nome atual; se for nova, fica vazio -->
                <input type="text" id="nomeModalidade" name="nome" value="<?= $editar ? e($editar['nome']) : '' ?>" required>
            </p>
            <p>
                <label for="descricaoModalidade">Descrição</label>
                <textarea id="descricaoModalidade" name="descricao" rows="3"><?= $editar ? e($editar['descricao']) : '' ?></textarea>
            </p>
        </fieldset>
        <button type="submit" class="botao"><?= $editar ? 'Guardar alterações' : 'Criar modalidade' ?></button>
        <?php if ($editar) { ?>
            <a href="admin_modalidades.php" class="botao-secundario">Cancelar</a>
        <?php } ?>
    </form>
</section>
