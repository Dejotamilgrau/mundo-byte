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
    <!-- O cartão e os campos usam o mesmo estilo da tela de login -->
    <link rel="stylesheet" href="../CSS/login_estilo.css">
    <link rel="stylesheet" href="../CSS/cadastro_estilo.css">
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
            <a href="login.php" class="navItem">Entrar</a>
        </nav>
    </header>

    <!-- Conteúdo: tela de cadastro -->
    <main>
        <section id="container-login">
            <h1>CADASTRO</h1>
            <p>Crie sua conta no Mundo Byte.</p>

            <!-- Formulário de cadastro: enviado para o backend pelo JS/cadastro.js -->
            <form id="formulario-login" action="#" method="post">
                <!-- Mensagem de sucesso ou erro (preenchida pelo JavaScript) -->
                <p id="mensagem" class="mensagem" role="alert" hidden></p>

                <label for="cadastro-nome">Nome completo</label>
                <input id="cadastro-nome" type="text" name="nome" placeholder="Digite seu nome"
                    autocomplete="name" required>

                <label for="cadastro-email">E-mail</label>
                <input id="cadastro-email" type="email" name="email" placeholder="seuemail@exemplo.com"
                    autocomplete="email" required>

                <label for="cadastro-senha">Senha</label>
                <input id="cadastro-senha" type="password" name="senha" placeholder="Mínimo de 8 caracteres"
                    autocomplete="new-password" minlength="8" required>

                <label for="cadastro-confirmar-senha">Confirmar senha</label>
                <input id="cadastro-confirmar-senha" type="password" name="confirmar-senha"
                    placeholder="Digite a senha novamente" autocomplete="new-password" minlength="8" required>

                <!-- Escolha do tipo de conta -->
                <fieldset id="tipo-conta">
                    <legend>Tipo de conta</legend>

                    <label class="opcao-conta">
                        <input type="radio" name="tipo-conta" value="usuario" checked>
                        <span>
                            <strong>Usuário</strong>
                            Acesso aos conteúdos do site.
                        </span>
                    </label>

                    <label class="opcao-conta">
                        <input id="tipo-conta-admin" type="radio" name="tipo-conta" value="administrador">
                        <span>
                            <strong>Administrador</strong>
                            Pode gerenciar o site. Precisa ser aprovada por um operador.
                        </span>
                    </label>
                </fieldset>

                <!-- Aviso que só aparece quando "Administrador" está marcado (feito no CSS) -->
                <p id="aviso-admin">
                    Sua conta será criada como <strong>pendente</strong>. Você só terá acesso de
                    administrador depois que um operador aprovar o pedido manualmente.
                </p>

                <button type="submit">Cadastrar</button>
            </form>

            <p id="cadastro-login">Já tem conta? <a href="login.php">Entrar</a></p>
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
    <script src="../JS/cadastro.js"></script>
</body>

</html>