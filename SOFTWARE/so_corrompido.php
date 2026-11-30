<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema operacional corrompido - MundoByte</title>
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
        <h1>Sistema operacional corrompido</h1>
        <hr>
        <section class="secao">
            <div>
                <h2>O problema</h2>
                <p>Um sistema operacional corrompido é aquele em que arquivos essenciais foram danificados ou apagados,
                    fazendo com que o computador não consiga iniciar ou funcione de forma instável. Os sintomas mais
                    frequentes são mensagens como "Missing Operating System" ou "BOOTMGR is missing" ao ligar, a tela azul
                    (BSOD), programas que param de funcionar e, no Linux, o computador parando no terminal do initramfs.</p>
                <h2>Possíveis causas</h2>
                <p>Desligamento incorreto ou queda de energia enquanto arquivos estavam sendo gravados, atualizações
                    interrompidas, malware e, principalmente em máquinas antigas, setores defeituosos (partes danificadas da
                    superfície do HD, que não guardam mais dados). Em computadores antigos o problema é mais comum, pois o
                    HD já está desgastado, a fonte de alimentação pode estar fraca e o sistema passou anos sem
                    manutenção.</p>
            </div>
            <figure class="foto">
                <img src="../IMG/so-corrompido.png" alt="Tela Windows Error Recovery informando que o Windows não conseguiu iniciar">
                <figcaption>Foto: turma TINF4V, no laboratório</figcaption>
            </figure>
        </section>
        <hr>
        <section>
            <h2>Solução no Windows</h2>
            <p>Inicie pelo pendrive de instalação e use a opção Reparo de Inicialização. Se não resolver, no Prompt de
                Comando das opções de recuperação, os comandos <code>bootrec /fixmbr</code>, <code>bootrec /fixboot</code>
                e <code>bootrec /rebuildbcd</code> recuperam a inicialização. Com o Windows funcionando, o comando
                <code>sfc /scannow</code> repara os arquivos do sistema e <code>chkdsk C: /f /r</code> marca os setores
                defeituosos para que não sejam mais usados.</p>
            <p>Para verificar a saúde do disco, use o programa CrystalDiskInfo, que lê os dados S.M.A.R.T. (o
                autodiagnóstico que o próprio HD ou SSD faz).</p>
        </section>
        <hr>
        <section>
            <h2>Solução no Linux</h2>
            <p>No terminal do initramfs ou a partir de um pendrive do Ubuntu, execute <code>fsck -y /dev/sda2</code>
                (trocando sda2 pela partição do sistema) para verificar e corrigir o sistema de arquivos. Com o sistema
                iniciado, <code>sudo dpkg --configure -a</code> termina a instalação de pacotes que ficaram pela metade e
                <code>sudo apt install --fix-broken</code> corrige dependências quebradas.</p>
            <p>A saúde do disco é verificada com <code>sudo smartctl -a /dev/sda</code> (pacote smartmontools) ou pelo
                programa Discos, na opção Dados e testes SMART.</p>
        </section>
        <hr>
        <section>
            <h2>Quando nada funciona</h2>
            <p>Salve os arquivos importantes (iniciando por um pendrive com Linux, se o sistema não abrir) e reinstale o
                sistema operacional. Antes disso, confira se o HD está saudável: se ele estiver com defeito, o problema
                volta a acontecer e é necessário trocá-lo. Barulhos de clique vindos do gabinete também indicam HD com
                falha. Veja também <a href="loop_reparo.php">Loop de reparo automático</a>.</p>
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