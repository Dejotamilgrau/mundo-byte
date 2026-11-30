<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../CSS/reset.css">
    <link rel="stylesheet" href="../CSS/base_estilo.css">
    <link rel="stylesheet" href="../CSS/layout_estilo.css">
    <link rel="stylesheet" href="../CSS/header_estilo.css">
    <link rel="stylesheet" href="../CSS/footer_estilo.css">
    <link rel="stylesheet" href="../CSS/login_estilo.css">
    <link rel="icon" href="../IMG/favicon.ico">
    <title>Mundo Byte</title>
</head>

<body>
    <!-- Cabeçalho, GABRIELLI BANDOW -->
    <header id="headerContainer">

        <!-- linha de cima  -->
        <div id="headerTop">
            <span id="logoTurma"></span>
            <span id="logoIf"></span>
        </div>

        <!-- Linha debaixo (menu) -->
        <nav id="headerNav">
            <a href="index.php" class="navItem">Home</a>
            <a href="../HARDWARE/hardware.php" class="navItem">Visão do computador</a>
            <a href="../HARDWARE/problemas_hardware.php" class="navItem">Problemas de Hardware</a>
            <a href="../SOFTWARE/problemas_software.php" class="navItem">Problemas de Software</a>
            <a href="login.php" class="navItem" aria-current="page">Entrar</a>
        </nav>
    </header>

    <!-- Conteúdo: tela de login -->
    <main>
        <section id="container-login">
            <h1>ENTRAR</h1>
            <p>Acesse sua conta do Mundo Byte.</p>

            <!-- Formulário de login: enviado para o backend pelo JS/login.js -->
            <form id="formulario-login" action="#" method="post">
                <!-- Mensagem de sucesso ou erro (preenchida pelo JavaScript) -->
                <p id="mensagem" class="mensagem" role="alert" hidden></p>

                <label for="login-email">E-mail</label>
                <input id="login-email" type="email" name="email" placeholder="seuemail@exemplo.com"
                    autocomplete="email" required>

                <label for="login-senha">Senha</label>
                <input id="login-senha" type="password" name="senha" placeholder="Digite sua senha"
                    autocomplete="current-password" required>

                <!-- Lembrar de mim e esqueci a senha na mesma linha -->
                <div id="opcoes-login">
                    <label><input type="checkbox" name="lembrar"> Lembrar de mim</label>
                    <a href="#">Esqueci minha senha</a>
                </div>

                <button type="submit">Entrar</button>
            </form>

            <p id="cadastro-login">Ainda não tem conta? <a href="cadastro.php">Cadastre-se</a></p>
        </section>
    </main>

    <!-- Rodapé, GABRIELLI BANDOW -->

    <footer id="footerContainer">
        <p class="tituloRodape">Autores:</p>
        <p class="tituloRodape">Contato:</p>
        <p>Alunos do Curso Técnico em Informática, do ano de 2026. <a href="./sobre.php">(Acesse sobre nós)</a>
            
            <br> Estudamos no Instituto Federal de Educação,
            Ciência e Tecnologia Sul-rio-grandense (IFSul), campus Camaquã. <br> A disciplina deste trabalho é a de
            Tópicos Especiais, que uniu Programação para a Web e a turma toda para que ele acontecesse.</p>
        <div id="containerContatos">
            <p>Instagram: <a
                    href="https://www.instagram.com/tinf4ve?utm_source=ig_web_button_share_sheet&stkn=ZDNlZDc0MzIxNw==">Tinf4ve!</a>
            </p>
            <p>E-mail: <a href="mailto:tinf4v2026@gmail.com">tinf4v2026@gmail.com</a></p>
        </div>
    </footer>

    <!-- Integração com o backend -->
    <script src="../JS/api.js"></script>
    <script src="../JS/login.js"></script>
</body>

</html>