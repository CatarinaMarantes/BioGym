<?php
$titulo = 'Modalidades';
$descricao = 'Cria, edita e desativa as modalidades do ginásio. As aulas e as certificações dos treinadores usam esta lista.';
include __DIR__ . '/admin_separadores_tpl.php';
?>
<!-- O mesmo formulário serve para criar e para editar; só aparece depois de carregar em
     «+ Nova modalidade» ou «Editar». Senão, aparece só o botão (como em admin_aulas.php). -->
<?php if ($editar || $nova) { ?>
<section class="bloco">
    <!-- Muda o título conforme estejamos em modo de edição ou criação -->
    <h2><?= $editar ? 'Editar modalidade' : 'Nova modalidade' ?></h2>
    <form action="actions/<?= $editar ? 'action_editar_modalidade.php' : 'action_criar_modalidade.php' ?>" method="post">
        <?php echo csrf_field(); ?>
        <!-- Em modo de edição, envia o id da modalidade num campo oculto -->
        <?php if ($editar) { ?>
            <input type="hidden" name="idModalidade" value="<?= e($editar['id']) ?>">
        <?php } ?>
        <fieldset class="campos">
            <p>
                <label for="nomeModalidade">Nome</label>
                <!-- Se estiver a editar, preenche o input com o nome atual; se for nova, fica vazio -->
                <input type="text" id="nomeModalidade" name="nome" value="<?= $editar ? e($editar['nome']) : '' ?>" required<?= $nomeBloqueado ? ' readonly' : '' ?>>
                <?php if ($nomeBloqueado) { ?>
                    <!-- O nome não pode mudar: as aulas e as certificações desta modalidade continuam a usá-lo -->
                    <small class="ajuda">Esta modalidade já tem aulas ou certificações, por isso o nome não pode mudar.</small>
                <?php } ?>
            </p>
            <p>
                <label for="descricaoModalidade">Descrição</label>
                <textarea id="descricaoModalidade" name="descricao" rows="3"><?= $editar ? e($editar['descricao']) : '' ?></textarea>
            </p>
        </fieldset>
        <p class="acoes">
            <button type="submit" class="botao"><?= $editar ? 'Guardar alterações' : 'Criar modalidade' ?></button>
            <a href="admin_modalidades.php" class="botao-secundario">Cancelar</a>
        </p>
    </form>
    <!-- Desativar ou ativar: só ao editar, e fora do formulário de cima porque o botão tem o seu próprio form -->
    <?php if ($editar) { ?>
        <?php if ($editar['ativa']) { ?>
            <p class="ajuda">Ao desativar uma modalidade, as aulas futuras sem inscritos são canceladas.</p>
            <?php drawFormAcao('actions/action_desativar_modalidade.php', array('idModalidade' => $editar['id']), 'Desativar modalidade', 'botao-perigo'); ?>
        <?php } else { ?>
            <?php drawFormAcao('actions/action_ativar_modalidade.php', array('idModalidade' => $editar['id']), 'Ativar modalidade', 'botao-secundario'); ?>
        <?php } ?>
    <?php } ?>
</section>
<?php } else { ?>
    <p><a href="admin_modalidades.php?nova=1" class="botao">+ Nova modalidade</a></p>
<?php } ?>

<!-- Bloco principal com a listagem das modalidades e métricas associadas -->
<section class="bloco">
    <h2>Modalidades</h2>
    <!-- Não há opção de apagar, só de desativar (em «Editar»), para preservar o histórico de aulas e certificações -->
    <div class="tabela-scroll">
        <table class="tabela">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Aulas</th>
                    <th>Treinadores certificados</th>
                    <th>Estado</th>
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
                        <!-- Etiqueta com o estado -->
                        <td><?php if ($m['ativa']) drawEstado('Ativa', 'sucesso'); else drawEstado('Desativada', 'erro'); ?></td>
                        <td><a href="admin_modalidades.php?editar=<?= e($m['id']) ?>" class="botao-secundario">Editar</a></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>
