<?php drawCabecalhoPagina('Conta', 'O meu perfil', 'Os teus dados, a tua fotografia e a tua palavra-passe. O email não pode ser alterado.'); ?>

<section class="formulario largo">
    <h2>Dados pessoais</h2>

    <?php drawAvatar($_SESSION['id'], $temFoto, $utilizador['nome']); ?>

    <form action="actions/action_perfil.php" method="post" enctype="multipart/form-data">
        <?php drawCsrf(); ?>

        <fieldset class="campos">
            <p>
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" value="<?= e($utilizador['nome']) ?>" required>
            </p>
            <p>
                <label for="email">Email</label>
                <input type="email" id="email" value="<?= e($utilizador['email']) ?>" disabled>
            </p>
            <p>
                <label for="telemovel">Telemóvel</label>
                <input type="tel" id="telemovel" name="telemovel" value="<?= e($utilizador['telemovel']) ?>" required>
            </p>
        </fieldset>

        <?php if (temPapel('TREINADOR')) { ?>
            <label for="biografia">Biografia</label>
            <textarea id="biografia" name="biografia" rows="4"><?= e($biografia) ?></textarea>
            <small class="ajuda">Máximo 500 caracteres. Os membros veem esta biografia na página de treinadores.</small>
        <?php } ?>

        <label for="fotografia">Fotografia</label>
        <input type="file" id="fotografia" name="fotografia">
        <small class="ajuda">JPEG, PNG ou WebP, até 1 MB.</small>

        <?php if ($temFoto) { ?>
            <label class="opcao">
                <input type="checkbox" name="removerFoto" value="1">
                Remover a fotografia atual
            </label>
        <?php } ?>

        <button type="submit" class="botao">Guardar</button>
    </form>
</section>

<section class="formulario largo" id="palavra-passe">
    <h2>Palavra-passe</h2>

    <?php if (!$mostrarPassword) { ?>
        <!-- O formulário só aparece quando a pessoa quer mudar a palavra-passe -->
        <p>Para a alterares vais precisar da palavra-passe atual.</p>
        <p class="acoes-formulario"><a href="perfil.php?alterar_password=1#palavra-passe" class="botao-secundario">Alterar palavra-passe</a></p>
    <?php } else { ?>
    <form action="actions/action_password.php" method="post">
        <?php drawCsrf(); ?>

        <label for="passwordAtual">Palavra-passe atual</label>
        <input type="password" id="passwordAtual" name="passwordAtual" autocomplete="current-password" required>

        <fieldset class="campos">
            <p>
                <label for="passwordNova">Nova palavra-passe</label>
                <input type="password" id="passwordNova" name="passwordNova" autocomplete="new-password" required>
            </p>
            <p>
                <label for="confirmacao">Confirmar nova palavra-passe</label>
                <input type="password" id="confirmacao" name="confirmacao" autocomplete="new-password" required>
            </p>
        </fieldset>
        <small class="ajuda">Mínimo 8 caracteres.</small>

        <button type="submit" class="botao">Alterar palavra-passe</button>
        <a href="perfil.php" class="botao-secundario">Cancelar</a>
    </form>
    <?php } ?>
</section>
