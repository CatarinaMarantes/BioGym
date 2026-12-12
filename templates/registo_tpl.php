<section class="login-introducao">
    <h1>Faz parte do BioGym</h1>
    <p>O primeiro passo para uma vida mais ativa.</p>
</section>

<section class="formulario formulario-registo">

    <h2>Criar conta</h2>

    <p class="registo-descricao">
        Preenche os teus dados para começares.
    </p>

    <form action="actions/action_registo.php" method="post">

        <?php drawCsrf(); ?>

        <div class="registo-campos">

            <!-- Nome -->
            <div class="registo-campo campo-completo">
                <label for="nome">Nome</label>

                <input type="text"
                       id="nome"
                       name="nome"
                       value="<?= e($valores['nome']) ?>"
                       placeholder="Nome completo"
                       required>
            </div>

            <!-- Email -->
            <div class="registo-campo campo-completo">
                <label for="email">Email</label>

                <input type="email"
                       id="email"
                       name="email"
                       value="<?= e($valores['email']) ?>"
                       placeholder="exemplo@email.com"
                       required>
            </div>

            <!-- Telemóvel -->
            <div class="registo-campo">
                <label for="telemovel">Telemóvel</label>

                <input type="tel"
                       id="telemovel"
                       name="telemovel"
                       value="<?= e($valores['telemovel']) ?>"
                       placeholder="912345678"
                       required>
            </div>

            <!-- Data de nascimento -->
            <div class="registo-campo">
                <label for="dataNascimento">
                    Data de nascimento
                </label>

                <input type="date"
                       id="dataNascimento"
                       name="dataNascimento"
                       value="<?= e($valores['dataNascimento']) ?>"
                       min="<?= date('Y-m-d', strtotime('-100 years')) ?>"
                       max="<?= date('Y-m-d', strtotime('-16 years')) ?>"
                       required>
            </div>

            <!-- Palavra-passe -->
            <div class="registo-campo">
                <label for="password">Palavra-passe</label>

                <input type="password"
                       id="password"
                       name="password"
                       required>

                <small class="ajuda-campo">
                    Mínimo de 8 caracteres.
                </small>
            </div>

            <!-- Confirmação -->
            <div class="registo-campo">
                <label for="confirmacao">
                    Confirmar palavra-passe
                </label>

                <input type="password"
                       id="confirmacao"
                       name="confirmacao"
                       required>
            </div>

        </div>

        <button type="submit" class="botao">Registar</button>

    </form>

    <p class="registo-login">
        Já tens conta?
        <a href="login.php">Entrar</a>
    </p>

</section>
