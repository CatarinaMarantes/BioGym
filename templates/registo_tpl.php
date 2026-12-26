<!-- Template da página de registo (registo.php) -->
<!-- $valores vem do registo.php: está vazio na primeira vez, ou tem o que a pessoa escreveu
     se o registo deu erro (para não ter de escrever tudo outra vez) -->
<!-- .login: coluna estreita e centrada, igual à do login (css/forms.css) -->
<section class="login">
    <h1>Faz parte do BioGym</h1>
    <p>O primeiro passo para uma vida mais ativa.</p>

    <h2>Criar conta</h2>
    <p>Preenche os teus dados para começares.</p>

    <!-- Envia tudo por POST para actions/action_registo.php, que valida e cria a conta -->
    <form action="actions/action_registo.php" method="post">
        <?php echo csrf_field(); // campo escondido com o token CSRF ?>
        <!-- Tabela de 2 colunas; colspan="2" = a célula ocupa as 2 colunas -->
        <table>
            <tr>
                <td colspan="2">
                    <label for="nome">Nome</label>
                    <!-- value: repõe o que foi escrito antes; e() protege contra XSS -->
                    <input type="text" id="nome" name="nome" value="<?= e($valores['nome']) ?>" placeholder="Nome completo" required>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= e($valores['email']) ?>" placeholder="exemplo@email.com" required>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="telemovel">Telemóvel</label>
                    <input type="tel" id="telemovel" name="telemovel" value="<?= e($valores['telemovel']) ?>" placeholder="912345678" required>
                </td>
                <td>
                    <label for="dataNascimento">Data de nascimento</label>
                    <!-- min e max limitam o calendário do browser: entre 100 e 16 anos atrás.
                         A action volta a verificar isto no servidor, porque o browser pode ser contornado. -->
                    <input type="date" id="dataNascimento" name="dataNascimento" value="<?= e($valores['dataNascimento']) ?>"
                           min="<?= date('Y-m-d', strtotime('-100 years')) ?>" max="<?= date('Y-m-d', strtotime('-16 years')) ?>" required>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="password">Palavra-passe</label>
                    <input type="password" id="password" name="password" required>
                    <small class="ajuda">Mínimo de 8 caracteres.</small>
                </td>
                <td>
                    <!-- A action confirma que as duas palavras-passe são iguais -->
                    <label for="confirmacao">Confirmar palavra-passe</label>
                    <input type="password" id="confirmacao" name="confirmacao" required>
                </td>
            </tr>
        </table>
        <button type="submit" class="botao">Registar</button>
    </form>
    <p>Já tens conta? <a href="login.php">Entrar</a></p>
</section>
