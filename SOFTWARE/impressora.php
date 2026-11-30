<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impressora não imprime - MundoByte</title>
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

    <!-- Conteúdo, THIAGO -->

    <main>
        <h1>Impressora não imprime</h1>
        <hr>
        <section class="secao">
            <div>
                <h2>O problema</h2>
                <p>O documento é enviado para a impressora e nada acontece: o trabalho fica parado na fila de impressão
                    (a lista de documentos aguardando para serem impressos) ou a impressora aparece como offline, mesmo
                    estando ligada.</p>
                <h2>Possíveis causas</h2>
                <p>Um documento travado na fila, falha na conexão (cabo USB ou rede Wi-Fi), driver ausente ou o serviço
                    de impressão parado: o Spooler de Impressão no Windows ou o CUPS (Common Unix Printing System, o
                    sistema de impressão do Linux).</p>
            </div>
            <figure class="foto">
                <img src="../IMG/SOFTWARE/impressora.jpg" alt="Impressora jato de tinta Epson">
                <figcaption>Imagem: Somebody in the WWW at English Wikipedia, <a href="https://commons.wikimedia.org/wiki/File:Epson-inkjet-printer.jpg">CC BY-SA 3.0, via Wikimedia Commons</a></figcaption>
            </figure>
        </section>
        <hr>
        <section>
            <h2>Solução no Windows</h2>
            <p>Confira se a impressora está ligada, com papel, sem mensagem de erro no visor e com o cabo USB conectado;
                se for de rede, ela precisa estar na mesma rede do computador. Em Configurações &gt; Bluetooth e
                dispositivos &gt; Impressoras e scanners, abra a fila da impressora e desmarque Usar impressora offline.</p>
            <p>Se a fila estiver travada, digite <code>services.msc</code> no Executar (Win + R), pare o serviço Spooler de
                Impressão, apague os arquivos da pasta <code>C:\Windows\System32\spool\PRINTERS</code> e inicie o serviço
                novamente. Se não resolver, remova a impressora e adicione-a de novo com o driver mais recente do site do
                fabricante.</p>
        </section>
        <hr>
        <section>
            <h2>Solução no Linux</h2>
            <p>Abra Configurações &gt; Impressoras, confira se a impressora aparece e use o menu da impressora para ver e
                cancelar os trabalhos. Pelo terminal, <code>lpstat -t</code> mostra o estado das impressoras e da fila, e
                <code>cancel -a</code> cancela todos os trabalhos.</p>
            <p>Se a fila continuar travada, reinicie o serviço de impressão com <code>sudo systemctl restart cups</code>.
                A página <code>http://localhost:631</code>, aberta no navegador, é a interface de administração do CUPS,
                onde é possível adicionar a impressora novamente. Muitas impressoras HP precisam do pacote
                <code>hplip</code>, e as de outras marcas podem ter driver no site do fabricante.</p>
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