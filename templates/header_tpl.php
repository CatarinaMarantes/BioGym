<?php // Cabeçalho comum a todas as páginas: cada página faz include deste ficheiro antes do seu template ?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8"> <!-- os acentos aparecem bem -->
    <title><?= e(SITE_TITLE) ?></title>
    <!-- folhas de estilo comuns a todas as páginas -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/forms.css">
    <link rel="stylesheet" href="css/tables.css">
</head>
<body>
    <header>
        <a href="index.php"> <!-- Logótipo do BioGym, clicar na imagem leva à página inicial -->
            <img src="images/logo-biogym.png"
                alt="BioGym"
                class="header-logo"> <!-- o nome que o CSS usa para definir o tamanho do logótipo -->
        </a>
        <nav>
             <?php // $_SESSION é uma superglobal do PHP que guarda os dados da pessoa entre páginas
                  // se existe um id na sessão, a pessoa tem login feito
            if (isset($_SESSION['id'])) { ?>
                <!-- Menu de quem tem login feito -->
                <a href="dashboard.php">Início</a>
                <a href="aulas.php">Aulas</a>
                <a href="treinadores.php">Treinadores</a>
                <a href="equipamentos.php">Equipamentos</a>
                <!-- fotografia (ou a imagem por omissão) em vez do nome; leva ao perfil -->
                <a href="perfil.php" class="perfil-cabecalho" title="O meu perfil">
                    <?php // mostra a foto da pessoa ou a imagem por omissão, com os dados da sessão
                    drawAvatar($_SESSION['id'], $_SESSION['nome']); ?>
                </a>
                <!-- Logout: formulário por POST, protegido com o token CSRF -->
                <form action="actions/action_logout.php" method="post">
                    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                    <button type="submit" class="botao-secundario">Sair</button>
                </form>
            <?php } else { // não há id na sessão: visitante sem login ?>
                <a href="index.php">Início</a>
                <a href="aulas.php">Aulas</a>
                <a href="treinadores.php">Treinadores</a>
                <a href="login.php">Entrar</a>
                <a href="registo.php">Registar</a>
            <?php } ?>
        </nav>
    </header>
    <main>
        <?php drawMensagens(); ?>
