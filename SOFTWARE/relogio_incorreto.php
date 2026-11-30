<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relógio do sistema incorreto - MundoByte</title>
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

    <!-- Conteúdo, BERNARDO -->

    <main>
        <h1>Relógio do sistema incorreto</h1>
        <hr>
        <section class="secao">
            <div>
                <h2>O problema</h2>
                <p>A data ou a hora aparecem erradas, atrasadas, adiantadas ou voltam para uma data antiga toda vez que o
                    computador é ligado. O relógio errado faz sites mostrarem erro de certificado ("Sua conexão não é
                    particular"), impede atualizações e atrapalha programas que dependem da data.</p>
                <h2>Possíveis causas</h2>
                <p>Fuso horário configurado errado, sincronização com servidor NTP (Network Time Protocol, o serviço da
                    internet que informa a hora certa) desativada, bateria CMOS gasta (a pilha da placa-mãe que mantém o
                    relógio funcionando com o computador desligado) e dual boot (dois sistemas instalados no mesmo computador)
                    entre Windows e Linux.</p>
            </div>
            <figure class="foto">
                <img src="../IMG/SOFTWARE/relogio_incorreto.jpg" alt="Bateria CR2032 encaixada na placa-mãe de um computador">
                <figcaption>Imagem: Luiz Tim, <a href="https://commons.wikimedia.org/wiki/File:Panasonic_CR2032_button_cell_on_computer_motherboard.jpg">Public domain, via Wikimedia Commons</a></figcaption>
            </figure>
        </section>
        <hr>
        <section>
            <h2>Solução no Windows</h2>
            <p>Abra Configurações &gt; Hora e idioma &gt; Data e hora, ative Definir horário automaticamente e Definir
                fuso horário automaticamente (ou escolha "(UTC-03:00) Brasília") e clique em Sincronizar agora.</p>
            <p>Se a sincronização falhar, execute no Prompt de Comando como administrador <code>net stop w32time</code>,
                <code>net start w32time</code> e <code>w32tm /resync</code>, e confira em <code>services.msc</code> se o
                serviço Horário do Windows está como Automático.</p>
        </section>
        <hr>
        <section>
            <h2>Solução no Linux</h2>
            <p>O comando <code>timedatectl</code> mostra a hora, o fuso horário e se a sincronização NTP está ativa. Para
                corrigir, use <code>sudo timedatectl set-timezone America/Sao_Paulo</code> e <code>sudo timedatectl
                set-ntp true</code>. Pela interface, as mesmas opções ficam em Configurações &gt; Sistema &gt; Data e
                hora.</p>
            <p>No dual boot, a hora fica errada no Windows sempre que se usa o Linux, porque o Linux grava o relógio da
                placa-mãe em UTC (horário universal) e o Windows o lê como horário local. Para resolver, execute no Linux
                <code>timedatectl set-local-rtc 1 --adjust-system-clock</code> e depois sincronize a hora no Windows.</p>
        </section>
        <hr>
        <section>
            <h2>Quando é a bateria CMOS</h2>
            <p>Se a data volta para um dia antigo sempre que o computador fica fora da tomada, a bateria da placa-mãe,
                normalmente do modelo CR2032, se esgotou. Com o computador desligado e fora da tomada, abra o gabinete,
                retire a bateria, coloque uma nova do mesmo modelo e ajuste a data e a hora no setup da BIOS/UEFI (o
                programa de configuração da placa-mãe). Veja também <a href="../HARDWARE/computadores_antigos.php">Problemas
                mais comuns em computadores antigos</a>.</p>
            <ul class="lista-videos">
                <li><a href="https://www.youtube.com/results?search_query=hora+do+windows+errada+como+resolver">Hora do Windows errada: como resolver</a></li>
                <li><a href="https://www.youtube.com/results?search_query=como+trocar+bateria+da+placa+m%C3%A3e+cr2032">Como trocar a bateria da placa-mãe (CR2032)</a></li>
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