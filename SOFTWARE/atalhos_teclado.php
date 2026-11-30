<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atalhos do teclado não funcionam - MundoByte</title>
    <link rel="stylesheet" href="../CSS/reset.css">
    <link rel="stylesheet" href="CSS/base_estilo.css">
    <link rel="stylesheet" href="CSS/layout_estilo.css">
    <link rel="stylesheet" href="../CSS/header_estilo.css">
    <link rel="stylesheet" href="../CSS/footer_estilo.css">
    <link rel="stylesheet" href="CSS/problema1.css">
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
            <a href="../HARDWARE/problemas_hardware.php" class="navItem">Problemas de Hardware</a>
            <a href="problemas_software.php" class="navItem" aria-current="page">Problemas de Software</a>
            <a href="../HTML/login.php" class="navItem">Entrar</a>
        </nav>
    </header>

    <!-- Conteúdo, AMANDA -->

    <main>
        <h1>Atalhos do teclado não funcionam</h1>
        <hr>
        <section class="secao">
            <div>
                <h2>O problema</h2>
                <p>Combinações de teclas, como Ctrl + C, Ctrl + V, Alt + Tab ou as combinações com a tecla Windows
                    (chamada de tecla Super no Linux), param de responder, mesmo que as letras continuem sendo digitadas
                    normalmente.</p>
                <h2>Possíveis causas</h2>
                <p>Recursos de acessibilidade ativados sem querer (Teclas de Aderência e Teclas de Filtragem), a tecla
                    Windows bloqueada pelo Modo Jogo em teclados gamer, programas em segundo plano que capturam as
                    combinações de teclas, o processo da interface gráfica travado (Windows Explorer no Windows, GNOME Shell
                    no Ubuntu) ou o driver do teclado corrompido.</p>
            </div>
            <figure class="foto">
                <img src="../IMG/SOFTWARE/atalhos_teclado.jpg" alt="Teclado de computador no padrão QWERTY">
                <figcaption>Imagem: MichaelMaggs, <a href="https://commons.wikimedia.org/wiki/File:QWERTY_keyboard.jpg">CC BY-SA 3.0, via Wikimedia Commons</a></figcaption>
            </figure>
        </section>
        <hr>
        <section>
            <h2>Solução no Windows</h2>
            <p>Muitos teclados gamer e notebooks têm uma combinação (como Fn + F6, Fn + Windows ou um botão com cadeado)
                que bloqueia a tecla Windows. Pressione-a novamente para desbloquear e confira se a tecla Fn Lock não está
                invertendo as funções das teclas F1 a F12.</p>
            <p>Desative os recursos de acessibilidade em Configurações &gt; Acessibilidade &gt; Teclado (Teclas de
                Aderência, Teclas de Filtragem e Teclas de Alternância). Eles costumam ser ligados sem querer ao pressionar
                Shift cinco vezes ou segurar o Shift direito por oito segundos.</p>
            <p>Se o Alt + Tab ou os atalhos com a tecla Windows pararem de repente, reinicie o Windows Explorer pelo
                Gerenciador de Tarefas (Ctrl + Shift + Esc) e feche gravadores de tela, sobreposições de jogos (overlays) e
                softwares de macro. Se continuar, desinstale o teclado no Gerenciador de Dispositivos e reinicie para o
                driver ser reinstalado.</p>
        </section>
        <hr>
        <section>
            <h2>Solução no Linux</h2>
            <p>No Ubuntu, confira em Configurações &gt; Acessibilidade &gt; Digitação se as Teclas de Aderência e as Teclas
                Lentas estão desligadas. Os atalhos ficam em Configurações &gt; Teclado &gt; Ver e personalizar atalhos,
                onde também existe a opção Restaurar tudo, que volta aos atalhos originais.</p>
            <p>Se os atalhos pararem depois de alguma personalização, o comando <code>gsettings reset-recursively
                org.gnome.desktop.wm.keybindings</code> restaura os atalhos de janelas. Para testar se o sistema está
                recebendo as teclas, o programa <code>xev</code> (no Xorg) ou <code>sudo showkey</code> (no terminal
                de texto) mostra o código de cada tecla pressionada.</p>
        </section>
        <hr>
        <section>
            <h2>Saiba mais</h2>
            <p>Veja também a página <a href="drivers_desatualizados.php">Drivers desatualizados ou corrompidos</a> ou
                pesquise um dos tutoriais em vídeo abaixo:</p>
            <ul class="lista-videos">
                <li><a href="https://www.youtube.com/results?search_query=atalhos+do+teclado+n%C3%A3o+funcionam+windows+como+resolver">Atalhos do teclado não funcionam no Windows: como resolver</a></li>
                <li><a href="https://www.youtube.com/results?search_query=como+desativar+teclas+de+ader%C3%AAncia+windows">Como desativar as Teclas de Aderência no Windows</a></li>
            </ul>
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

    <!-- Menu Entrar/Sair e editor de conteúdo (o editor só aparece para administradores) -->
    <script src="../JS/api.js"></script>
    <script src="../JS/editor.js"></script>
</body>
</html>