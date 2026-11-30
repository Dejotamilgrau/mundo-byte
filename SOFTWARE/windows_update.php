<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erro na atualização do sistema - MundoByte</title>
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

    <!-- Conteúdo, CHRISTOPHER JACOBSEN -->

    <main>
        <h1>Erro na atualização do sistema</h1>
        <hr>
        <section class="secao">
            <div>
                <h2>O problema</h2>
                <p>O sistema não consegue instalar as atualizações. No Windows, o Windows Update fica parado na mesma
                    porcentagem ou mostra um código de erro começando com 0x8. No Linux, o gerenciador de pacotes (o
                    programa que instala e atualiza os programas, como o apt no Ubuntu) mostra erros como "Could not get
                    lock" ou "Failed to fetch".</p>
                <h2>Possíveis causas</h2>
                <p>Pouco espaço em disco, conexão instável, arquivos de atualização corrompidos, serviços parados, data do
                    sistema errada, antivírus bloqueando a instalação ou, no Linux, outra instalação em andamento ao mesmo
                    tempo e repositórios (servidores de onde os pacotes são baixados) fora do ar.</p>
            </div>
            <figure class="foto">
                <img src="../IMG/SOFTWARE/windows_update.png" alt="Comando apt-get sendo executado no terminal do Linux">
                <figcaption>Imagem: Alessiorigoli31, <a href="https://commons.wikimedia.org/wiki/File:Apt-get_update_command_Linux.png">CC BY-SA 4.0, via Wikimedia Commons</a></figcaption>
            </figure>
        </section>
        <hr>
        <section>
            <h2>Solução no Windows</h2>
            <p>Reinicie e tente de novo. Confira se o disco C: tem pelo menos 15 GB livres (veja
                <a href="disco_cheio.php">Espaço em disco ficando cheio sozinho</a>) e se a data está certa (veja
                <a href="relogio_incorreto.php">Relógio do sistema incorreto</a>). Depois, rode a solução de problemas em
                Configurações &gt; Sistema &gt; Solução de problemas &gt; Outras soluções de problemas &gt; Windows
                Update.</p>
            <p>Se continuar, limpe as atualizações baixadas executando no Prompt de Comando como administrador
                <code>net stop wuauserv</code>, <code>net stop bits</code>, <code>ren C:\Windows\SoftwareDistribution
                SoftwareDistribution.old</code>, <code>net start wuauserv</code> e <code>net start bits</code>. Quando uma
                atualização específica sempre falha, procure o código dela (começa com KB) no Catálogo do Microsoft Update
                e instale manualmente.</p>
        </section>
        <hr>
        <section>
            <h2>Solução no Linux</h2>
            <p>O erro "Could not get lock" significa que outro programa, como a atualização automática, está usando o
                apt: espere alguns minutos. Se a atualização foi interrompida, execute <code>sudo dpkg --configure -a</code>
                e <code>sudo apt install --fix-broken</code>.</p>
            <p>Para erros "Failed to fetch", confira a internet e a data, e troque o servidor de download em Programas e
                Atualizações &gt; Baixar de &gt; Servidor principal. Depois, atualize com <code>sudo apt update</code>
                (que baixa a lista de pacotes) e <code>sudo apt upgrade</code> (que instala as atualizações).</p>
        </section>
        <hr>
        <section>
            <h2>Saiba mais</h2>
            <p>Pesquise um dos tutoriais em vídeo abaixo:</p>
            <ul class="lista-videos">
                <li><a href="https://www.youtube.com/results?search_query=erro+windows+update+n%C3%A3o+instala+atualiza%C3%A7%C3%A3o+como+resolver">Windows Update não instala atualização: como resolver</a></li>
                <li><a href="https://www.youtube.com/results?search_query=como+limpar+pasta+softwaredistribution+windows+update">Como limpar a pasta SoftwareDistribution</a></li>
                <li><a href="https://www.youtube.com/results?search_query=ubuntu+could+not+get+lock+apt">Ubuntu: erro "Could not get lock" no apt</a></li>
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