<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loop de reparo automático - MundoByte</title>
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
        <h1>Loop de reparo automático</h1>
        <hr>
        <section class="secao">
            <div>
                <h2>O problema</h2>
                <p>O Windows tenta corrigir sozinho um erro de inicialização, falha, reinicia e volta para a tela "Preparando
                    Reparo Automático", em um ciclo sem fim.</p>
                <h2>Possíveis causas</h2>
                <p>Arquivos de inicialização danificados, como o BCD (Boot Configuration Data, o arquivo que diz ao
                    computador onde está o Windows) ou o MBR (Master Boot Record, o primeiro setor do disco, que inicia o
                    carregamento), o registro do Windows (o banco de dados de configurações do sistema) corrompido ou
                    setores defeituosos no disco.</p>
            </div>
            <figure class="foto">
                <img src="../IMG/SOFTWARE/loop_reparo.png" alt="Diagrama das opções do Ambiente de Recuperação do Windows">
                <figcaption>Imagem: Armchair, <a href="https://commons.wikimedia.org/wiki/File:Windows_Recovery_Environment.png">CC BY-SA 4.0, via Wikimedia Commons</a></figcaption>
            </figure>
        </section>
        <hr>
        <section>
            <h2>Solução no Windows</h2>
            <p>Se a tela de recuperação não aparecer sozinha, ligue o computador e, quando surgir o logotipo do
                fabricante, segure o botão de energia por 10 segundos; repita duas ou três vezes. Na tela de reparo, vá em
                Opções avançadas &gt; Solução de problemas &gt; Opções avançadas.</p>
            <p>Tente primeiro o Reparo de Inicialização. Se falhar, use a Restauração do Sistema e escolha um ponto de
                restauração anterior ao problema; ela não apaga arquivos pessoais.</p>
            <p>Se os recursos automáticos falharem, abra o Prompt de Comando no mesmo menu e reconstrua a inicialização
                com <code>bootrec /fixmbr</code>, <code>bootrec /fixboot</code> (se der acesso negado, execute antes
                <code>bootsect /nt60 sys</code>), <code>bootrec /scanos</code> e <code>bootrec /rebuildbcd</code>.
                Para verificar o disco, use <code>chkdsk C: /f /r</code>. Como último recurso, Restaurar o PC &gt; Manter
                meus arquivos reinstala o Windows preservando os documentos.</p>
        </section>
        <hr>
        <section>
            <h2>Solução no Linux</h2>
            <p>O Linux não tem um reparo automático igual ao do Windows, mas o problema equivalente é o sistema parar no
                terminal do initramfs (um mini sistema carregado antes do Linux) ou no modo de emergência. Nesse terminal,
                o comando <code>fsck -y /dev/sda2</code> (trocando sda2 pela partição do sistema) verifica e corrige o
                sistema de arquivos; depois, digite <code>exit</code> para continuar a inicialização.</p>
            <p>Se o problema for no GRUB, inicie por um pendrive do Ubuntu e use o Boot-Repair, ou monte a partição e
                execute <code>sudo grub-install /dev/sda</code> e <code>sudo update-grub</code>. Veja também a página
                <a href="so_corrompido.php">Sistema operacional corrompido</a>.</p>
        </section>
        <hr>
        <section>
            <h2>Saiba mais</h2>
            <p>Acesse o tutorial oficial da Microsoft
                <a href="https://support.microsoft.com/pt-br/windows/experience/startup-boot/startup-repair">Reparo de Inicialização do Windows 10 e Windows 11</a>
                ou assista a um dos tutoriais em vídeo abaixo:</p>
            <ul class="lista-videos">
                <li><a href="https://www.youtube.com/watch?v=byWc-883FJ0">Como corrigir o loop de reparo automático no PC | 5 Métodos</a></li>
                <li><a href="https://www.youtube.com/watch?v=aSFfD0f5io4">Como corrigir erro do "Reparo Automático" no Windows 11 (loop)</a></li>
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