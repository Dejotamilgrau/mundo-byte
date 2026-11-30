<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fonte defeituosa - MundoByte</title>
    <link rel="stylesheet" href="../CSS/reset.css">
    <link rel="stylesheet" href="../CSS/base_estilo.css">
    <link rel="stylesheet" href="../CSS/layout_estilo.css">
    <link rel="stylesheet" href="../CSS/header_estilo.css">
    <link rel="stylesheet" href="../CSS/footer_estilo.css">
    <link rel="stylesheet" href="../CSS/problema1.css">
    <link rel="stylesheet" href="../CSS/menu_hardware.css">
    <link rel="icon" href="../IMG/favicon.ico">
</head>
<body>

    <header id="headerContainer">

        <!-- linha de cima  -->
        <div id="headerTop">
            <span id="logoTurma"></span>
            <span id="logoIf"></span>
        </div>

        <!-- Linha debaixo (menu) -->
        <nav id="headerNav">
            <a href="../HTML/index.php" class="navItem">Home</a>
            <a href="../HARDWARE/hardware.php" class="navItem">Visão do computador</a>
            <a href="problemas_hardware.php" class="navItem">Problemas de Hardware</a>
            <a href="../SOFTWARE/problemas_software.php" class="navItem">Problemas de Software</a>
            <a href="../HTML/login.php" class="navItem">Entrar</a>
        </nav>
    </header>

        <!-- Fonte defeituosa, André e Miguel -->

    <main>
        <h1>Fonte defeituosa</h1>
        <hr>
        <section class="secao">
            <div>
                <h2>O problema</h2>
                <p>Ao tentarmos ligar o computador Gamer, percebemos que ele não ligava.</p>
            </div>
            <figure class="fotoHardware">
                <img src="../IMG/fonte.png" alt="Imagem da fonte defeituosa">
            </figure>
        </section>
        <hr>
        <section class="secao">
            <div>
                <h2>Solução</h2>
                <p>Realizamos a troca da fonte e o computador ligou normalmente. Com isso, concluímos que o problema
                    estava na fonte antiga. Para confirmar o defeito, poderíamos ter utilizado um testador de fonte,
                    verificando se as tensões estavam dentro dos valores corretos.</p>
            </div>
            <figure class="fotoHardware">
                <img src="../IMG/testador-de-fonte.png" alt="Imagem de um equipamento para testar fontes">
            </figure>
        </section>
        <hr>
        <p class="voltarHardware"><a href="problemas_hardware.php">&lsaquo; Voltar para os problemas de hardware</a></p>
    </main>

    <!-- Rodapé, GABRIELLI BANDOW -->

     <footer id="footerContainer">
        <p class="tituloRodape">Autores:</p>
        <p class="tituloRodape">Contato:</p>
        <p>Alunos do Curso Técnico em Informática, do ano de 2026. <a href="../HTML/sobre.php">(Acesse sobre nós)</a>
            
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
    <!-- Menu Entrar/Sair e editor de conteúdo (o editor só aparece para administradores) -->
    <script src="../JS/api.js"></script>
    <script src="../JS/editor.js"></script>
</body>
</html>