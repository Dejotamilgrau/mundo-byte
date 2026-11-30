<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espaço em disco ficando cheio sozinho - MundoByte</title>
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
        <h1>Espaço em disco ficando cheio sozinho</h1>
        <hr>
        <section class="secao">
            <div>
                <h2>O problema</h2>
                <p>O armazenamento do sistema (a unidade C: no Windows, ou a partição raiz "/" no Linux) vai perdendo espaço
                    livre sem que o usuário tenha salvo arquivos novos, até o computador ficar lento e mostrar avisos de
                    espaço insuficiente.</p>
                <h2>Possíveis causas</h2>
                <p>O sistema e os aplicativos geram arquivos temporários continuamente. Também ocupam espaço os pontos de
                    restauração (cópias do estado do sistema para desfazer alterações), o arquivo de paginação (espaço do
                    disco usado como extensão da memória RAM), o arquivo de hibernação, as atualizações antigas e, no
                    Linux, os pacotes baixados pelo gerenciador de pacotes e os registros (logs) do sistema.</p>
            </div>
            <figure class="foto">
                <img src="../IMG/SOFTWARE/disco_cheio.png" alt="Analisador de uso de disco do GNOME mostrando as pastas que mais ocupam espaço">
                <figcaption>Imagem: Software: The GNOME Project Screenshot: VulcanSphere, <a href="https://commons.wikimedia.org/wiki/File:GNOME_Disk_Usage_Analyzer_3.32_screenshot.png">GPL, via Wikimedia Commons</a></figcaption>
            </figure>
        </section>
        <hr>
        <section>
            <h2>Solução no Windows</h2>
            <p>Pressione Win + R, digite <code>cleanmgr</code> e selecione a unidade C:. Clique em Limpar arquivos do
                sistema e marque arquivos do Windows Update, arquivos temporários e a Lixeira. Depois, abra o Executar,
                digite <code>%temp%</code> e apague o conteúdo da pasta, ignorando os itens em uso.</p>
            <p>Para evitar que o problema volte, ative o Sensor de Armazenamento em Configurações &gt; Sistema &gt;
                Armazenamento, que exclui arquivos desnecessários automaticamente.</p>
        </section>
        <hr>
        <section>
            <h2>Solução no Linux</h2>
            <p>O comando <code>df -h</code> mostra o espaço livre em cada partição, e o Analisador de uso de disco
                (baobab) mostra graficamente quais pastas ocupam mais espaço.</p>
            <p>Para liberar espaço, execute <code>sudo apt clean</code> (apaga os pacotes já baixados),
                <code>sudo apt autoremove</code> (remove dependências e kernels antigos que não são mais usados) e
                <code>sudo journalctl --vacuum-size=200M</code> (reduz os registros do sistema a 200 MB). Esvazie também a
                Lixeira e a pasta <code>~/.cache</code>.</p>
        </section>
        <hr>
        <section>
            <h2>Saiba mais</h2>
            <p>Acesse os materiais da Microsoft:
                <a href="https://support.microsoft.com/pt-br/windows/experience/storage-filemanagement/manage-drive-space-with-storage-sense">Gerenciar espaço em disco com o Sensor de Armazenamento</a> e
                <a href="https://support.microsoft.com/pt-br/windows/experience/storage-filemanagement/free-up-drive-space-in-windows">Liberar espaço em disco no Windows</a>,
                ou assista a um dos tutoriais em vídeo abaixo:</p>
            <ul class="lista-videos">
                <li><a href="https://www.youtube.com/watch?v=LW41hu1MpdM">Como limpar arquivos temporários no Windows e deixar o PC mais rápido</a></li>
                <li><a href="https://www.youtube.com/watch?v=aSFfD0f5io4">Como ativar o Sensor de Armazenamento do Windows 10</a></li>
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