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
    <link rel="stylesheet" href="../CSS/sobre_estilo.css">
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
            <a href="../HTML/index.php" class="navItem">Home</a>
            <a href="../HARDWARE/hardware.php" class="navItem">Visão do computador</a>
            <a href="../HARDWARE/problemas_hardware.php" class="navItem">Problemas de Hardware</a>
            <a href="../SOFTWARE/problemas_software.php" class="navItem">Problemas de Software</a>
            
        </nav>
    </header>

    <!-- Conteúdo, RAÍSSA MAGALHÃES-->
    <main>

        <h1>SOBRE NÓS</h1>

        <hr>
        <section id="quemSomos">
            <div class="aux">
                <h2>QUEM SOMOS?</h2>
                <p>Somos uma turma do 4º ano do Curso Técnico em Informática Integrado de 2026 do Instituto Federal de
                    Educação, Ciência e Tecnologia Sul-rio-grandense (IFSul) câmpus Camaquã.</p>
            </div>
            <img id="fotoTurma" src="../IMG/turma.jpg" alt="Fotos da turma">
        </section>
        <hr>

        <section class="secao">
            <h2>MISSÃO:</h2>
            <p>Compartilhar os problemas, diagnósticos e soluções que tivemos conhecimento durante nossa prática no
                laboratório de montagem e manutenção de computadores, com o objetivo de auxiliar no ganho de
                conhecimento das turmas posteriores à nossa e de demais pessoas que encontrem nosso material.</p>
            <img class="icones" src="../IMG/missao.png" alt="ícone de missão da turma">
        </section>

        <hr>
        <section class="secao">
            <h2>VISÃO:</h2>
            <p>Tornar-se uma turma lembrada por ajudar na jornada de próximas turmas de informática do nosso câmpus.</p>
            <img class="icones" src="../IMG/visao.png" alt="ícone de visão da turma">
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

    <!-- Menu Entrar/Sair e editor de conteúdo (o editor só aparece para administradores) -->
    <script src="../JS/api.js"></script>
    <script src="../JS/editor.js"></script>
</body>

</html>