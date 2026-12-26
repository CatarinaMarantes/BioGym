<?php drawCabecalhoPagina('Conta', 'O meu perfil', 'Os teus dados, a tua fotografia e a tua palavra-passe. O email não pode ser alterado.'); ?>

<section class="bloco">
    <h2>Dados pessoais</h2>

    <p><?php drawAvatar($_SESSION['id'], $utilizador['nome']); ?></p>

    <form action="actions/action_perfil.php" method="post" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>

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
            <p>
                <label for="biografia">Biografia</label>
                <textarea id="biografia" name="biografia" rows="4"><?= e($biografia) ?></textarea>
                <small class="ajuda">Máximo 500 caracteres. Os membros veem esta biografia na página de treinadores.</small>
            </p>
        <?php } ?>

        <p>
            <label for="fotografia">Fotografia</label>
            <input type="file" id="fotografia" name="fotografia" accept="image/jpeg">
            <small class="ajuda">JPEG (.jpg), até 1 MB.</small>
        </p>

        <?php if ($temFoto) { ?>
            <p><label><input type="checkbox" name="removerFoto" value="1"> Remover a fotografia atual</label></p>
        <?php } ?>

        <button type="submit" class="botao">Guardar</button>
    </form>
</section>

<section class="bloco" id="palavra-passe">
    <h2>Palavra-passe</h2>

    <?php if (!$mostrarPassword) { ?>
        <!-- O formulário só aparece quando a pessoa quer mudar a palavra-passe -->
        <p>Para a alterares vais precisar da palavra-passe atual.</p>
        <p><a href="perfil.php?alterar_password=1#palavra-passe" class="botao-secundario">Alterar palavra-passe</a></p>
    <?php } else { ?>
    <form action="actions/action_password.php" method="post">
        <?php echo csrf_field(); ?>

        <fieldset class="campos">
            <p>
                <label for="passwordAtual">Palavra-passe atual</label>
                <input type="password" id="passwordAtual" name="passwordAtual" required>
            </p>
            <p>
                <label for="passwordNova">Nova palavra-passe</label>
                <input type="password" id="passwordNova" name="passwordNova" required>
                <small class="ajuda">Mínimo 8 caracteres.</small>
            </p>
            <p>
                <label for="confirmacao">Confirmar nova palavra-passe</label>
                <input type="password" id="confirmacao" name="confirmacao" required>
            </p>
        </fieldset>

        <p class="acoes">
            <button type="submit" class="botao">Alterar palavra-passe</button>
            <a href="perfil.php" class="botao-secundario">Cancelar</a>
        </p>
    </form>
    <?php } ?>
</section>
