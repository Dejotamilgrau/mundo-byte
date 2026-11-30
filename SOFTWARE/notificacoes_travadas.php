<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notificações e Central de Ações travadas - MundoByte</title>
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

    <!-- Conteúdo, CARLA -->

    <main>
        <h1>Notificações e Central de Ações travadas</h1>
        <hr>
        <section class="secao">
            <div>
                <h2>O problema</h2>
                <p>O painel de notificações não abre, abre vazio ou os avisos ficam acumulados e congelados na tela. No
                    Windows 10 esse painel se chama Central de Ações; no Windows 11 ele abre ao clicar na data e hora; no
                    Ubuntu, as notificações aparecem ao clicar no relógio do painel superior.</p>
                <h2>Possíveis causas</h2>
                <p>O processo da interface travado (Windows Explorer ou GNOME Shell), o modo Não perturbe ativado, um
                    aplicativo enviando notificações em excesso ou arquivos do sistema corrompidos.</p>
            </div>
            <figure class="foto">
                <img src="../IMG/SOFTWARE/notificacoes_travadas.png" alt="Notificação exibida pelo Zenity no GNOME">
                <figcaption>Imagem: Sun Microsystems/GNOME, <a href="https://commons.wikimedia.org/wiki/File:Zenity_notification.png">CC BY-SA 3.0, via Wikimedia Commons</a></figcaption>
            </figure>
        </section>
        <hr>
        <section>
            <h2>Solução no Windows</h2>
            <p>Reinicie o Windows Explorer pelo Gerenciador de Tarefas (Ctrl + Shift + Esc) e teste o atalho Win + N
                (Windows 11) ou Win + A (Windows 10). Em Configurações &gt; Sistema &gt; Notificações, confira se as
                notificações estão ativadas, se o Não perturbe (Assistente de Foco no Windows 10) está desligado e
                desative as notificações do aplicativo que está enchendo o painel.</p>
            <p>Se o painel continuar sem abrir, execute <code>sfc /scannow</code> e <code>DISM /Online /Cleanup-Image
                /RestoreHealth</code> no Prompt de Comando como administrador. Se em outra conta de usuário o painel
                funcionar, o problema está no perfil do seu usuário.</p>
        </section>
        <hr>
        <section>
            <h2>Solução no Linux</h2>
            <p>No Ubuntu, abra Configurações &gt; Notificações e confira se o Não perturbe está desligado e se o
                aplicativo pode enviar notificações. O atalho Super + V abre a lista de notificações.</p>
            <p>Se o painel travar, reinicie o GNOME Shell (no Xorg, Alt + F2, digite <code>r</code> e Enter; no Wayland,
                encerre a sessão e entre de novo). Para testar se as notificações funcionam, execute
                <code>notify-send "Teste" "Funcionou"</code> no terminal.</p>
        </section>
        <hr>
        <section>
            <h2>Saiba mais</h2>
            <p>Veja também a página <a href="barra_tarefas.php">Barra de tarefas travada</a> ou pesquise um dos
                tutoriais em vídeo abaixo:</p>
            <ul class="lista-videos">
                <li><a href="https://www.youtube.com/results?search_query=central+de+notifica%C3%A7%C3%B5es+n%C3%A3o+abre+windows+11">Central de notificações não abre no Windows 11</a></li>
                <li><a href="https://www.youtube.com/results?search_query=central+de+a%C3%A7%C3%B5es+n%C3%A3o+abre+windows+10">Central de Ações não abre no Windows 10</a></li>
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