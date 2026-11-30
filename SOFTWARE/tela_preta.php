<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela preta após o login - MundoByte</title>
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

    <!-- Conteúdo, CARLA -->

    <main>
        <h1>Tela preta após o login</h1>
        <hr>
        <section class="secao">
            <div>
                <h2>O problema</h2>
                <p>O computador liga, mostra a tela de login, mas depois a área de trabalho fica totalmente preta, às
                    vezes só com o cursor do mouse.</p>
                <h2>Possíveis causas</h2>
                <p>No Windows, quase sempre o Windows Explorer (explorer.exe), o processo que exibe a área de trabalho, a
                    barra de tarefas e o menu Iniciar, não abriu ou travou. No Linux, a causa mais comum é o servidor
                    gráfico (Xorg ou Wayland, o programa que desenha as janelas) não conseguir iniciar, geralmente por
                    problema no driver de vídeo. Atualizações mal instaladas, arquivos corrompidos e malware também podem
                    causar o problema.</p>
            </div>
        </section>
        <hr>
        <section>
            <h2>Solução no Windows</h2>
            <p>Mesmo com a tela preta, o Gerenciador de Tarefas funciona. Aperte Ctrl + Shift + Esc, vá em Arquivo &gt;
                Executar nova tarefa, digite <code>explorer.exe</code> e clique em OK. Se a área de trabalho aparecer, o
                problema era o Explorer.</p>
            <p>Se continuar preta, aperte Win + Ctrl + Shift + B para reiniciar o driver de vídeo e Win + P para conferir
                se a imagem não está indo para um segundo monitor. Se começou depois de um driver novo, use Reverter driver
                em Adaptadores de vídeo, no Gerenciador de Dispositivos. Para verificar o sistema, em Executar nova tarefa
                digite <code>cmd</code>, marque Criar esta tarefa com privilégios administrativos e execute
                <code>sfc /scannow</code> e <code>DISM /Online /Cleanup-Image /RestoreHealth</code>.</p>
        </section>
        <hr>
        <section>
            <h2>Solução no Linux</h2>
            <p>Aperte Ctrl + Alt + F3 para abrir um terminal de texto e faça login. O comando
                <code>journalctl -b -p err</code> mostra os erros da inicialização atual. Se o problema começou depois de
                instalar o driver da NVIDIA, remova-o com <code>sudo apt purge 'nvidia-*'</code> e reinicie para voltar ao
                driver livre (nouveau).</p>
            <p>Na tela de login, a engrenagem no canto permite escolher entre Ubuntu (Wayland) e Ubuntu no Xorg: trocar
                de um para o outro resolve muitos casos. Também é possível reiniciar o gerenciador de login com
                <code>sudo systemctl restart gdm3</code>.</p>
        </section>
        <hr>
        <section>
            <h2>Saiba mais</h2>
            <p>Se nada resolver, veja a página <a href="so_corrompido.php">Sistema operacional corrompido</a> ou pesquise
                um dos tutoriais em vídeo abaixo:</p>
            <ul class="lista-videos">
                <li><a href="https://www.youtube.com/results?search_query=tela+preta+depois+do+login+windows+s%C3%B3+cursor+do+mouse">Tela preta depois do login no Windows, só com o cursor</a></li>
                <li><a href="https://www.youtube.com/results?search_query=como+abrir+explorer.exe+pelo+gerenciador+de+tarefas">Como abrir o explorer.exe pelo Gerenciador de Tarefas</a></li>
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