<!-- Template da página de login (login.php). Só tem o HTML do formulário. -->
<!-- Introdução por cima do formulário-->
<section class="login-introducao">
    <h1>Bem-vindo ao BioGym</h1>
    <p>O teu treino começa aqui.</p>
</section>

<!-- Caixa do formulário de login (css/forms.css) -->
<!-- Tem duas classes: formulario (o aspeto comum a todos os formulários) e formulario-login (a largura desta caixa) -->
<section class="formulario formulario-login">
    <h2>Entrar</h2>
    <!-- Envia os dados por POST para a action que verifica o login -->
    <!-- POST: os dados vão no corpo do pedido e não aparecem no URL (importante para a palavra-passe) -->
    <form action="actions/action_login.php" method="post">
        <?php echo csrf_field(); // campo escondido com o token CSRF ?>

        <!-- o "for" do label liga-o ao campo com o mesmo id -->
        <label for="email">Email</label>
        <!-- type="email": o browser confirma o formato; required: obrigatório -->
        <!-- o name="email" é o nome com que o valor chega à action: post('email') -->
        <input type="email" id="email" name="email" required>

        <label for="password">Palavra-passe</label>
        <!-- type="password": esconde o que se escreve -->
        <input type="password" id="password" name="password" required>

        <!-- Envia o formulário -->
        <button type="submit" class="botao">Entrar</button>
    </form>
    <!-- Link para quem ainda não tem conta -->
    <p>Ainda não tens conta? <a href="registo.php">Registar</a></p>
</section>
