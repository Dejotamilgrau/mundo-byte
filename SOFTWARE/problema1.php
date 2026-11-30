<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erro de boot do Windows XP no Rufus e no Ventoy - MundoByte</title>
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
        <h1>Erro de boot do Windows XP no Rufus e no Ventoy</h1>
        <hr>
        <section class="secao">
            <div>
                <h2>O problema</h2>
                <p>Ao instalar o Windows XP a partir de um pendrive de boot (pendrive preparado para iniciar o computador e
                    instalar um sistema) criado com o Rufus ou o Ventoy, a primeira etapa da instalação, em modo texto,
                    funciona, mas ao reiniciar para a segunda etapa (modo gráfico) aparecem erros de arquivos ausentes ou a
                    tela azul (BSOD).</p>
                <h2>Possíveis causas</h2>
                <p>O Windows XP foi lançado em 2001, pensado para instalação por CD-ROM. O seu instalador não tem drivers
                    para o barramento USB (o canal de comunicação das portas USB) na primeira fase da inicialização, não
                    reconhece discos no modo SATA/AHCI (o padrão de comunicação dos discos modernos) e não suporta o esquema
                    de partição GPT nem o firmware UEFI. Por isso, ao reiniciar, o computador perde a referência do
                    pendrive.</p>
            </div>
            <figure class="foto">
                <img src="../IMG/problema1.png" alt="Tela do WinSetupFromUSB">
                <figcaption>Captura de tela: turma TINF4V</figcaption>
            </figure>
        </section>
        <hr>
        <section>
            <h2>Solução no Windows</h2>
            <p>Em vez do Rufus ou do Ventoy, usamos o WinSetupFromUSB. Essa ferramenta faz o pendrive simular a
                estrutura de um disco óptico (CD/DVD), contornando as limitações de boot do sistema e permitindo concluir a
                instalação do Windows XP. Se a instalação ainda mostrar tela azul ao procurar o disco, mude o modo do
                controlador SATA de AHCI para IDE (ou "Compatibility") no setup da BIOS.</p>
        </section>
        <hr>
        <section>
            <h2>E no Linux?</h2>
            <p>O problema é específico do instalador do Windows XP. Distribuições Linux, como o Ubuntu, são feitas para
                instalação por pendrive e funcionam normalmente com o <a href="pendrive_ventoy.php">Ventoy</a>, o
                <a href="pendrive_rufus.php">Rufus</a> ou o <a href="pendrive_iso.php">comando dd</a>. Para quem usa
                Linux e precisa criar o pendrive do Windows XP, o WinSetupFromUSB não funciona, mas é possível usar o
                programa em uma máquina virtual com Windows.</p>
        </section>
        <hr>
        <section>
            <h2>Saiba mais</h2>
            <p>Para ver todo o processo de criação do pendrive com o WinSetupFromUSB, assista a um dos tutoriais em vídeo
                abaixo:</p>
            <ul class="lista-videos">
                <li><a href="https://www.youtube.com/watch?v=3TnIl9qkfE0">Boot de instalação do Windows XP pelo pendrive bootável</a></li>
                <li><a href="https://www.youtube.com/watch?v=VvYlbkOYUsI">Install Windows XP from USB with WinSetupFromUSB (New and better method)</a></li>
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