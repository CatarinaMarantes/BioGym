<!-- Template da página de registo (registo.php) -->
<!-- $valores vem do registo.php: está vazio na primeira vez, ou tem o que a pessoa escreveu
     se o registo deu erro (para não ter de escrever tudo outra vez) -->
<section class="login-introducao">
    <h1>Faz parte do BioGym</h1>
    <p>O primeiro passo para uma vida mais ativa.</p>
</section>

<!-- formulario-registo: caixa mais larga que a do login, com os campos em 2 colunas (css/forms.css) -->
<section class="formulario formulario-registo">

    <h2>Criar conta</h2>

    <p class="registo-descricao">
        Preenche os teus dados para começares.
    </p>

    <!-- Envia tudo por POST para actions/action_registo.php, que valida e cria a conta -->
    <form action="actions/action_registo.php" method="post">

        <?php echo csrf_field(); // campo escondido com o token CSRF ?>

        <!-- .registo-campos é a grelha de 2 colunas; .campo-completo faz o campo ocupar as 2 colunas -->
        <div class="registo-campos">

            <!-- Nome -->
            <div class="registo-campo campo-completo">
                <label for="nome">Nome</label>

                <!-- value: repõe o que foi escrito antes; e() protege contra XSS -->
                <!-- placeholder: o texto cinzento que aparece quando o campo está vazio -->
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
            <!-- type="tel": no telemóvel abre o teclado numérico -->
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
            <!-- min e max limitam o calendário do browser: entre 100 e 16 anos atrás.
                 A action volta a verificar isto no servidor, porque o browser pode ser contornado. -->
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
            <!-- As palavras-passe nunca são repostas (não têm value), por segurança -->
            <div class="registo-campo">
                <label for="password">Palavra-passe</label>

                <input type="password"
                       id="password"
                       name="password"
                       required>

                <small class="ajuda">
                    Mínimo de 8 caracteres.
                </small>
            </div>

            <!-- Confirmação -->
            <!-- A action confirma que as duas palavras-passe são iguais -->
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

    <p>
        Já tens conta?
        <a href="login.php">Entrar</a>
    </p>

</section>
