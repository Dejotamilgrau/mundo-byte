<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visão do computador - MundoByte</title>
    <link rel="stylesheet" href="../CSS/reset.css">
    <link rel="stylesheet" href="../CSS/base_estilo.css">
    <link rel="stylesheet" href="../CSS/layout_estilo.css">
    <link rel="stylesheet" href="../CSS/header_estilo.css">
    <link rel="stylesheet" href="../CSS/footer_estilo.css">
    <link rel="stylesheet" href="../CSS/hardware.css">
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
            <a href="hardware.php" class="navItem" aria-current="page">Visão do computador</a>
            <a href="../HARDWARE/problemas_hardware.php" class="navItem">Problemas de Hardware</a>
            <a href="../SOFTWARE/problemas_software.php" class="navItem">Problemas de Software</a>
            <a href="../HTML/login.php" class="navItem">Entrar</a>
        </nav>
    </header>

    <!--Parte Amanda-->

    <main>

        <!--Título do Início da Página-->
        <section>
            <h1>O que é essa página?</h1>
            <hr>
            <h2>Esta página mostra os principais componentes de um computador e a função de cada um.</h2>
            <p>
                Abaixo está a imagem de um computador. Ao passar o mouse sobre uma peça, aparece
                o nome dela e uma explicação curta sobre o que ela faz.
                <br>
                As áreas em verde-escuro podem ser abertas com um clique. A partir do gabinete,
                é possível ver a placa-mãe, o processador, a memória RAM, a placa de vídeo e o HD,
                cada um com as suas partes internas. O painel ao lado mostra a ficha de cada componente.
                <br>
                Para voltar à imagem anterior, use o botão "Voltar" ou a tecla Esc.
            </p>
            <hr>
        </section>

        <!-- Explorador interativo. A imagem e o painel são preenchidos pelo
             ../JS/hardware_script.js, com os textos de ../JS/hardware_textos.js -->
        <section class="explorador">

            <!-- Legenda das cores -->
            <div class="legenda">
                <span><i class="dot i"></i>Passe o mouse para ver a explicação</span>
                <span><i class="dot g"></i>Clique para abrir</span>
            </div>

            <!-- Botão Voltar, caminho percorrido e opção "Mostrar áreas" -->
            <div class="bar">
                <button class="btn" id="back" disabled>← Voltar</button>
                <nav class="crumbs" id="crumbs" aria-label="Onde você está"></nav>
                <label class="toggle"><input type="checkbox" id="showAreas" checked> Mostrar áreas</label>
            </div>

            <!-- Duas colunas: a imagem com as áreas e o painel de informações -->
            <div class="grid">
                <div class="stage show" id="stage">
                    <svg id="svg" preserveAspectRatio="xMidYMid meet" role="img" aria-label="Ilustração do computador"></svg>
                    <div class="tip" id="tip" role="tooltip"></div>
                </div>
                <aside class="panel" id="panel" aria-live="polite"></aside>
            </div>
        </section>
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

    <!-- Os scripts ficam no final para que a página já esteja carregada quando eles rodarem.
         Os textos precisam vir antes do script que os usa -->

    <script src="../JS/hardware_textos.js"></script>
    <script src="../JS/hardware_script.js"></script>

</body>
</html>
