<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema sem som - MundoByte</title>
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

    <!-- Conteúdo, MILENE -->

    <main>
        <h1>Sistema sem som</h1>
        <hr>
        <section class="secao">
            <div>
                <h2>O problema</h2>
                <p>Nenhum som sai pelos alto-falantes ou pelo fone, mesmo com o volume alto e sem o mudo ativado.</p>
                <h2>Possíveis causas</h2>
                <p>A causa mais comum é o dispositivo de saída (o aparelho por onde o som deve sair) selecionado errado,
                    algo frequente depois de conectar fones Bluetooth, monitores HDMI ou caixas de som externas. Também pode
                    ser o serviço de áudio travado ou o driver da placa de som incompatível ou desatualizado.</p>
            </div>
            <figure class="foto">
                <img src="../IMG/SOFTWARE/windows_sem_som.jpg" alt="Placa de som PCI C-Media CMI8738">
                <figcaption>Imagem: Crazyblocks, <a href="https://commons.wikimedia.org/wiki/File:C-Media_8738_PCI_Sound_Card_-_C-Media_CMI8738_PCI.jpg">CC0, via Wikimedia Commons</a></figcaption>
            </figure>
        </section>
        <hr>
        <section>
            <h2>Solução no Windows</h2>
            <p>Clique no ícone de alto-falante na barra de tarefas, expanda a lista de dispositivos e selecione a saída
                correta. Se não resolver, execute a Solução de problemas de áudio nas Configurações ou digite
                <code>services.msc</code> no Executar (Win + R) e reinicie o serviço Áudio do Windows.</p>
            <p>Quando a causa é o driver, abra o Gerenciador de Dispositivos, expanda Controladores de som, vídeo e jogos,
                clique com o botão direito no dispositivo e escolha Atualizar driver. Se o erro continuar, desinstale o
                dispositivo e reinicie: o Windows reconhece a placa de som e reinstala o driver padrão.</p>
        </section>
        <hr>
        <section>
            <h2>Solução no Linux</h2>
            <p>Em Configurações &gt; Som, escolha o dispositivo de saída correto. Para placas com várias saídas (como
                HDMI e P2), o <code>pavucontrol</code>, na aba Configuração, permite escolher o perfil certo.</p>
            <p>Se o som parou de repente, reinicie o servidor de som (o programa que gerencia o áudio de todos os
                aplicativos) com <code>systemctl --user restart pipewire pipewire-pulse wireplumber</code> nas versões
                recentes do Ubuntu. O comando <code>aplay -l</code> lista as placas de som reconhecidas pelo kernel; se
                nenhuma aparecer, o problema é de driver ou de hardware.</p>
        </section>
        <hr>
        <section>
            <h2>Saiba mais</h2>
            <p>Acesse o <a href="https://support.microsoft.com/pt-br/windows/hardware/audio/fix-sound-or-audio-problems-in-windows">Guia
                da Microsoft sobre problemas de som</a>, veja a página <a href="volume_microfone.php">Volume baixo ou
                microfone sem funcionar</a> ou assista a um dos tutoriais em vídeo abaixo:</p>
            <ul class="lista-videos">
                <li><a href="https://www.youtube.com/watch?v=MXgCNKZ_BZY">Como corrigir Windows 10/11 sem som</a></li>
                <li><a href="https://www.youtube.com/watch?v=nlvychiaF9k">Corrigir problemas de áudio no Windows</a></li>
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