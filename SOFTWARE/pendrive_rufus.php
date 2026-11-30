<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Como criar um pendrive de boot com o Rufus - MundoByte</title>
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
        <h1>Como criar um pendrive de boot com o Rufus</h1>
        <hr>
        <section class="secao">
            <div>
                <h2>O que é o Rufus</h2>
                <p>O Rufus é um programa livre para Windows que grava uma imagem ISO no pendrive, deixando-o pronto para
                    instalar um sistema operacional. Diferente do Ventoy, cada pendrive fica com um sistema por vez, mas o
                    Rufus permite ajustar várias configurações, o que ajuda em computadores antigos. Ele não precisa ser
                    instalado: basta baixar no site oficial rufus.ie e abrir.</p>
                <h2>O que é necessário</h2>
                <p>Um pendrive de pelo menos 8 GB, o arquivo ISO do sistema e um computador com Windows. Todo o conteúdo do
                    pendrive será apagado durante a gravação.</p>
            </div>
            <figure class="foto">
                <img src="../IMG/SOFTWARE/pendrive_rufus.png" alt="Janela principal do Rufus">
                <figcaption>Imagem: Rufus, <a href="https://commons.wikimedia.org/wiki/File:Rufus_Screenshot.png">GPL, via Wikimedia Commons</a></figcaption>
            </figure>
        </section>
        <hr>
        <section>
            <h2>Passo a passo no Windows</h2>
            <p>Em Dispositivo, selecione o pendrive. Em Seleção de boot, clique em SELECIONAR e escolha o arquivo ISO.</p>
            <p>Em Esquema de partição, escolha MBR para computadores antigos com BIOS Legacy (com Sistema de destino "BIOS
                ou UEFI-CSM") ou GPT para computadores com UEFI. Se o esquema estiver errado, o pendrive não aparece no
                menu de boot. O Sistema de arquivos (a forma de organizar os dados no pendrive, como FAT32 ou NTFS) e o
                Tamanho do cluster podem ficar como o Rufus sugerir.</p>
            <p>Clique em INICIAR. Com ISOs do Windows 11, o Rufus oferece remover a exigência de TPM 2.0 (chip de
                segurança) e Secure Boot (inicialização segura), permitindo instalar em computadores que oficialmente não
                seriam compatíveis. Com ISOs de Linux, escolha o modo Imagem ISO (recomendado) ou, se não funcionar, o modo
                Imagem DD. Espere aparecer "PRONTO".</p>
        </section>
        <hr>
        <section>
            <h2>E no Linux?</h2>
            <p>O Rufus só funciona no Windows. No Linux, o mesmo resultado é obtido com o <a href="pendrive_ventoy.php">Ventoy</a>,
                que tem versão para Linux, ou gravando a ISO diretamente com o comando <code>dd</code> ou com o programa
                Discos, como explicado em <a href="pendrive_iso.php">Como criar um pendrive de boot direto com a ISO</a>.</p>
        </section>
        <hr>
        <section>
            <h2>Como iniciar pelo pendrive</h2>
            <p>Com o pendrive conectado, ligue o computador, aperte a tecla do menu de boot (geralmente F12, F11, F8 ou
                Esc) e escolha o pendrive. No nosso trabalho, o Rufus também não conseguiu instalar o Windows XP; a solução
                está na página <a href="problema1.php">Erro de boot do Windows XP no Rufus e no Ventoy</a>.</p>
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