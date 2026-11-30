<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loop de reinicialização - MundoByte</title>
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
        <h1>Loop de reinicialização</h1>
        <hr>
        <section class="secao">
            <div>
                <h2>O problema</h2>
                <p>O computador liga, começa a carregar o sistema e reinicia sozinho, repetindo isso sem parar, muitas
                    vezes sem mostrar nenhuma mensagem de erro.</p>
                <h2>Possíveis causas</h2>
                <p>Uma atualização mal instalada, um driver incompatível, arquivos do sistema corrompidos ou uma tela azul
                    (BSOD, Blue Screen of Death: a tela de erro crítico do Windows) que some rápido demais para ser lida. No
                    Linux, um kernel novo com problema pode causar o mesmo efeito. Também pode ser hardware:
                    superaquecimento, memória RAM com defeito ou fonte de alimentação fraca.</p>
            </div>
            <figure class="foto">
                <img src="../IMG/SOFTWARE/loop_reinicializacao.png" alt="Tela azul (BSOD) do Windows 10">
                <figcaption>Imagem: Apublishimage, <a href="https://commons.wikimedia.org/wiki/File:Blue_Screen_of_death_Windows_10_(VM).png">CC0, via Wikimedia Commons</a></figcaption>
            </figure>
        </section>
        <hr>
        <section>
            <h2>Solução no Windows</h2>
            <p>Para abrir o Ambiente de Recuperação do Windows (WinRE), ligue o computador e, quando aparecer o logotipo do
                fabricante, segure o botão de energia por 10 segundos; repita duas ou três vezes. Vá em Solução de
                problemas &gt; Opções avançadas &gt; Configurações de Inicialização &gt; Reiniciar e pressione 9 (ou F9)
                para Desabilitar reinício automático após falha. Assim a tela azul fica parada e é possível anotar o
                código do erro.</p>
            <p>Se o problema começou depois de uma atualização, use Opções avançadas &gt; Desinstalar Atualizações. Se
                começou depois de um driver ou programa, pressione 4 (ou F4) nas Configurações de Inicialização para entrar
                no Modo de Segurança (que carrega o Windows só com os drivers essenciais), reverta o driver no Gerenciador de
                Dispositivos e execute <code>sfc /scannow</code> e <code>DISM /Online /Cleanup-Image /RestoreHealth</code>.</p>
        </section>
        <hr>
        <section>
            <h2>Solução no Linux</h2>
            <p>Ao ligar, segure Shift (BIOS) ou aperte Esc (UEFI) para abrir o menu do GRUB (o gerenciador de boot do
                Linux). Em Opções avançadas para Ubuntu, escolha o kernel anterior: se o sistema iniciar, o problema é o
                kernel novo, que pode ser removido com <code>sudo apt remove linux-image-VERSÃO</code>.</p>
            <p>Para descobrir o motivo da última reinicialização, o comando <code>journalctl -b -1 -p err</code> mostra os
                erros registrados na inicialização anterior. O modo de recuperação (recovery mode), no mesmo menu do
                GRUB, permite reparar pacotes com a opção dpkg.</p>
        </section>
        <hr>
        <section>
            <h2>Quando é hardware</h2>
            <p>Se nada resolver, verifique se os coolers estão girando, limpe a poeira do gabinete, retire e recoloque os
                pentes de memória RAM (testando um de cada vez) e confira se a fonte tem potência suficiente. O teste de
                memória Memtest86+, disponível no menu do GRUB ou em pendrive, verifica se a RAM tem defeito. Veja também
                <a href="../HARDWARE/computadores_antigos.php">Problemas mais comuns em computadores antigos</a> e
                <a href="loop_reparo.php">Loop de reparo automático</a>.</p>
            <ul class="lista-videos">
                <li><a href="https://www.youtube.com/results?search_query=windows+reiniciando+sozinho+sem+parar+como+resolver">Windows reiniciando sozinho sem parar: como resolver</a></li>
                <li><a href="https://www.youtube.com/results?search_query=como+desativar+rein%C3%ADcio+autom%C3%A1tico+ap%C3%B3s+falha+windows">Como desativar o reinício automático após falha no Windows</a></li>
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