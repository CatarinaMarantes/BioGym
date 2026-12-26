<!-- Template da página de login (login.php). Só tem o HTML do formulário. -->
<!-- .login: coluna estreita e centrada, igual à do registo (css/forms.css) -->
<section class="login">
    <h1>Bem-vindo ao BioGym</h1>
    <p>O teu treino começa aqui.</p>

    <h2>Entrar</h2>
    <!-- POST: os dados vão no corpo do pedido e não aparecem no URL (importante para a palavra-passe) -->
    <form action="actions/action_login.php" method="post">
        <?php echo csrf_field(); // campo escondido com o token CSRF ?>
        <p>
            <!-- o "for" do label liga-o ao campo com o mesmo id -->
            <label for="email">Email</label>
            <!-- o name="email" é o nome com que o valor chega à action: post('email') -->
            <input type="email" id="email" name="email" required>
        </p>
        <p>
            <label for="password">Palavra-passe</label>
            <input type="password" id="password" name="password" required>
        </p>
        <button type="submit" class="botao">Entrar</button>
    </form>
    <p>Ainda não tens conta? <a href="registo.php">Registar</a></p>
</section>
