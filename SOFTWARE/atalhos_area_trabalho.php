<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atalhos da área de trabalho não funcionam - MundoByte</title>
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

    <!-- Conteúdo, AMANDA -->

    <main>
        <h1>Atalhos da área de trabalho não funcionam</h1>
        <hr>
        <section class="secao">
            <div>
                <h2>O problema</h2>
                <p>Ao dar dois cliques em um atalho da área de trabalho, nada acontece, aparece a mensagem "O item ao qual
                    este atalho se refere foi alterado ou movido", o sistema pergunta com qual programa abrir o arquivo ou
                    o ícone fica em branco.</p>
                <h2>Possíveis causas</h2>
                <p>O programa foi movido, desinstalado ou atualizado para outra pasta, e o atalho continua apontando para o
                    caminho antigo. Também pode ser a associação dos arquivos de atalho (.lnk no Windows, .desktop no
                    Linux) corrompida, o cache de ícones (a cópia das imagens dos ícones que o sistema guarda para
                    carregar mais rápido) danificado ou um antivírus bloqueando o programa.</p>
            </div>
            <figure class="foto">
                <img src="../IMG/SOFTWARE/atalhos_area_trabalho.png" alt="Área de trabalho do Ubuntu MATE com atalhos">
                <figcaption>Imagem: The Ubuntu MATE Team, <a href="https://commons.wikimedia.org/wiki/File:Ubuntu_MATE_22.04_Desktop_en.png">GPL, via Wikimedia Commons</a></figcaption>
            </figure>
        </section>
        <hr>
        <section>
            <h2>Solução no Windows</h2>
            <p>Clique com o botão direito no atalho, escolha Propriedades e confira o campo Destino. Clique em Abrir local
                do arquivo: se o Windows avisar que o item não existe mais, o programa foi movido ou desinstalado. Apague o
                atalho e, se o programa ainda estiver instalado, crie um novo pelo menu Iniciar: botão direito no programa
                &gt; Abrir local do arquivo &gt; botão direito &gt; Enviar para &gt; Área de trabalho (criar atalho).</p>
            <p>Se todos os atalhos abrirem com o mesmo programa, como o Bloco de Notas, a associação dos arquivos .lnk foi
                corrompida. Abra o Prompt de Comando como administrador e execute <code>sfc /scannow</code> (System File
                Checker, que verifica e repara os arquivos do sistema) e depois <code>DISM /Online /Cleanup-Image
                /RestoreHealth</code> (que repara a imagem do Windows usada pelo sfc), reiniciando ao final.</p>
            <p>Se os ícones estiverem em branco, reinicie o Windows Explorer pelo Gerenciador de Tarefas ou execute
                <code>ie4uinit.exe -show</code> no Executar (Win + R) para recriar o cache de ícones.</p>
        </section>
        <hr>
        <section>
            <h2>Solução no Linux</h2>
            <p>No Linux, os atalhos são arquivos .desktop, que ficam em <code>~/.local/share/applications</code> e
                <code>/usr/share/applications</code>. Abra o atalho em um editor de texto e confira a linha
                <code>Exec=</code>, que indica o comando executado: se o programa mudou de lugar, corrija o caminho.</p>
            <p>No Ubuntu, atalhos copiados para a área de trabalho precisam ser liberados: clique com o botão direito
                neles e escolha Permitir execução. Se o ícone estiver em branco, apague o cache com
                <code>rm -rf ~/.cache/thumbnails</code> e reinicie a sessão. Se o programa foi desinstalado, reinstale-o
                pela loja de aplicativos ou com <code>sudo apt install nome-do-programa</code>.</p>
        </section>
        <hr>
        <section>
            <h2>Saiba mais</h2>
            <p>Pesquise um dos tutoriais em vídeo abaixo. Se o problema for com atalhos do teclado, veja a página
                <a href="atalhos_teclado.php">Atalhos do teclado não funcionam</a>.</p>
            <ul class="lista-videos">
                <li><a href="https://www.youtube.com/results?search_query=atalhos+da+%C3%A1rea+de+trabalho+n%C3%A3o+abrem+windows">Atalhos da área de trabalho não abrem no Windows</a></li>
                <li><a href="https://www.youtube.com/results?search_query=como+corrigir+%C3%ADcones+em+branco+na+%C3%A1rea+de+trabalho+windows">Como corrigir ícones em branco na área de trabalho</a></li>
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