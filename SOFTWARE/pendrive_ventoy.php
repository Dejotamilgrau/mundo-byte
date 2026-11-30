<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Como criar um pendrive de boot com o Ventoy - MundoByte</title>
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

    <!-- Conteúdo, CHRISTOPHER B. -->

    <main>
        <h1>Como criar um pendrive de boot com o Ventoy</h1>
        <hr>
        <section class="secao">
            <div>
                <h2>O que é o Ventoy</h2>
                <p>O Ventoy é um programa livre que transforma o pendrive em um disco de boot capaz de guardar várias
                    imagens ISO (arquivos que contêm uma cópia completa de um CD ou DVD de instalação) ao mesmo tempo.
                    Ele não grava a ISO no pendrive: depois de instalado, basta copiar os arquivos .iso para dentro dele, e
                    ao ligar o computador aparece um menu para escolher qual sistema iniciar. No laboratório, um único
                    pendrive teve o Windows 7, o Windows 10 e o Ubuntu juntos.</p>
                <h2>O que é necessário</h2>
                <p>Um pendrive de pelo menos 8 GB, o arquivo ISO do sistema e o Ventoy, baixado no site oficial
                    ventoy.net. A instalação do Ventoy apaga tudo o que estiver no pendrive, então salve os arquivos
                    importantes antes.</p>
            </div>
            <figure class="foto">
                <img src="../IMG/SOFTWARE/pendrive_ventoy.png" alt="Janela do Ventoy2Disk">
                <figcaption>Imagem: Fedkad, <a href="https://commons.wikimedia.org/wiki/File:Ventoy-1.0.png">GPLv3, via Wikimedia Commons</a></figcaption>
            </figure>
        </section>
        <hr>
        <section>
            <h2>Passo a passo no Windows</h2>
            <p>Extraia o arquivo .zip baixado e abra o "Ventoy2Disk.exe". Em Dispositivo, selecione o pendrive,
                conferindo pelo nome e pelo tamanho para não escolher o disco errado.</p>
            <p>No menu Opção &gt; Estilo de Partição, escolha MBR (Master Boot Record) para computadores antigos com BIOS
                Legacy (o firmware tradicional da placa-mãe) ou GPT (GUID Partition Table) para computadores mais novos
                com UEFI (o firmware moderno que substituiu a BIOS). Clique em Instalar e confirme os dois avisos. Depois,
                copie os arquivos .iso inteiros, sem extrair, para dentro do pendrive, que aparece com o nome "Ventoy".</p>
        </section>
        <hr>
        <section>
            <h2>Passo a passo no Linux</h2>
            <p>Extraia o arquivo .tar.gz e use a interface gráfica "VentoyGUI" ou o terminal. Pelo terminal, identifique
                o pendrive com <code>lsblk</code> e, dentro da pasta do Ventoy, execute <code>sudo sh Ventoy2Disk.sh -i
                /dev/sdX</code>, trocando sdX pelo nome do pendrive (por exemplo, sdb). Para usar GPT no lugar de MBR,
                adicione a opção <code>-g</code>.</p>
        </section>
        <hr>
        <section>
            <h2>Como iniciar pelo pendrive</h2>
            <p>Com o pendrive conectado, ligue o computador e aperte a tecla do menu de boot, que muda conforme o
                fabricante da placa-mãe (geralmente F12, F11, F8 ou Esc). Escolhendo o pendrive, aparece o menu do Ventoy
                com a lista das ISOs.</p>
            <p>No nosso trabalho, o Ventoy funcionou bem com sistemas mais novos, mas não conseguiu instalar o Windows XP.
                Para esse caso, usamos o WinSetupFromUSB, como explicado na página <a href="problema1.php">Erro de boot do
                Windows XP no Rufus e no Ventoy</a>.</p>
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