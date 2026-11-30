<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ícones da área de trabalho sumidos ou desorganizados - MundoByte</title>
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

    <!-- Conteúdo, THIAGO -->

    <main>
        <h1>Ícones da área de trabalho sumidos ou desorganizados</h1>
        <hr>
        <section class="secao">
            <div>
                <h2>O problema</h2>
                <p>Os ícones da área de trabalho somem de uma hora para outra ou mudam de lugar sozinhos.</p>
                <h2>Possíveis causas</h2>
                <p>A opção de exibir os ícones foi desativada, a organização automática está ligada ou a resolução da tela
                    mudou, por exemplo ao conectar um segundo monitor, o que faz o sistema reposicionar os ícones. No
                    Windows, a sincronização do OneDrive pode mover a pasta da área de trabalho. No Ubuntu, a área de
                    trabalho é uma extensão do GNOME, que pode ter sido desativada.</p>
            </div>
            <figure class="foto">
                <img src="../IMG/SOFTWARE/aplicativos_padrao.png" alt="Área de trabalho do Ubuntu 22.04">
                <figcaption>Imagem: Canonical Inc, <a href="https://commons.wikimedia.org/wiki/File:Ubuntu_22.04_LTS_default_desktop_-_English.png">GPL, via Wikimedia Commons</a></figcaption>
            </figure>
        </section>
        <hr>
        <section>
            <h2>Solução no Windows</h2>
            <p>Se todos os ícones sumiram, clique com o botão direito em um espaço vazio da área de trabalho, vá em Exibir
                e marque Mostrar ícones da área de trabalho. Para trazer de volta ícones do sistema, como Este Computador e
                Lixeira, acesse Configurações &gt; Personalização &gt; Temas &gt; Configurações de ícones da área de
                trabalho.</p>
            <p>Se os ícones se reorganizam sozinhos, desmarque Exibir &gt; Organizar ícones automaticamente. Se os
                arquivos sumiram de verdade, confira a pasta OneDrive\Área de Trabalho. Para ícones em branco, reinicie o
                Windows Explorer pelo Gerenciador de Tarefas (Ctrl + Shift + Esc).</p>
        </section>
        <hr>
        <section>
            <h2>Solução no Linux</h2>
            <p>No Ubuntu, os ícones da área de trabalho são controlados pela extensão Desktop Icons NG (DING). Abra o
                aplicativo Extensões e confira se ela está ativada, ou execute <code>gnome-extensions enable
                ding@rastersoft.com</code>. As opções de tamanho e posição dos ícones ficam em Configurações &gt;
                Aparência.</p>
            <p>Os arquivos da área de trabalho ficam na pasta <code>~/Área de Trabalho</code> (ou
                <code>~/Desktop</code>, em sistemas em inglês). Se os ícones sumiram, abra essa pasta no gerenciador de
                arquivos para conferir se os arquivos ainda existem.</p>
        </section>
        <hr>
        <section>
            <h2>Saiba mais</h2>
            <p>Veja também a página <a href="atalhos_area_trabalho.php">Atalhos da área de trabalho não funcionam</a>.</p>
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