<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Como criar um pendrive de boot direto com a ISO - MundoByte</title>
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

    <!-- Conteúdo, AMARAL -->

    <main>
        <h1>Como criar um pendrive de boot direto com a ISO</h1>
        <hr>
        <section class="secao">
            <div>
                <h2>Quando usar</h2>
                <p>É possível criar um pendrive de boot sem o Ventoy ou o Rufus, gravando a imagem ISO com ferramentas que
                    já vêm no sistema. No Linux isso é feito com o comando <code>dd</code> ou com o programa Discos; no
                    Windows, para o Windows 10 ou 11, basta copiar os arquivos da ISO. Essas formas são úteis quando não há
                    internet para baixar outros programas, mas exigem mais cuidado.</p>
            </div>
            <figure class="foto">
                <img src="../IMG/SOFTWARE/pendrive_iso.jpg" alt="Pendrive USB ao lado de uma moeda">
                <figcaption>Imagem: EU+Mexico, <a href="https://commons.wikimedia.org/wiki/File:USB_flash_drive,_1TB.jpg">CC0, via Wikimedia Commons</a></figcaption>
            </figure>
        </section>
        <hr>
        <section>
            <h2>No Linux, pelo terminal</h2>
            <p>Conecte o pendrive e use <code>lsblk</code> para descobrir o nome dele, que aparece como sdb, sdc ou
                parecido, conferindo pelo tamanho. Esse passo é muito importante: se o disco errado for escolhido, o
                comando apaga o HD do computador.</p>
            <p>Grave a ISO com <code>sudo dd if=arquivo.iso of=/dev/sdX bs=4M status=progress oflag=sync</code>, trocando
                arquivo.iso pelo caminho da imagem e sdX pelo nome do pendrive. Use o nome do disco inteiro (por exemplo,
                /dev/sdb), não o de uma partição (/dev/sdb1). Esse método funciona bem com ISOs de Linux; com ISOs do
                Windows, o dd normalmente não funciona.</p>
        </section>
        <hr>
        <section>
            <h2>No Linux, pelo programa Discos</h2>
            <p>No Ubuntu, abra o programa Discos, selecione o pendrive na lista da esquerda, clique no menu de três pontos
                e em Restaurar imagem de disco, escolha o arquivo ISO e clique em Iniciar restauração.</p>
        </section>
        <hr>
        <section>
            <h2>No Windows, copiando os arquivos</h2>
            <p>Para o Windows 10 e 11, formate o pendrive em FAT32, dê um duplo clique no arquivo ISO, que é montado
                (aberto como se fosse um DVD), e copie todo o conteúdo para o pendrive.</p>
            <p>Esse método só funciona em computadores com UEFI, não em computadores antigos com BIOS Legacy. Além disso,
                o FAT32 não aceita arquivos maiores que 4 GB, e em algumas ISOs o arquivo
                <code>sources/install.wim</code> passa desse tamanho. Nesses casos, use o <a href="pendrive_rufus.php">Rufus</a>
                ou o <a href="pendrive_ventoy.php">Ventoy</a>.</p>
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