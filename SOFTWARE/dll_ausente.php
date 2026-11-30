<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erro de biblioteca ausente (DLL) ao iniciar um programa - MundoByte</title>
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
        <h1>Erro de biblioteca ausente (DLL) ao iniciar um programa</h1>
        <hr>
        <section class="secao">
            <div>
                <h2>O problema</h2>
                <p>Ao abrir um jogo ou programa, aparece uma mensagem dizendo que ele não pode ser iniciado porque falta um
                    arquivo, como MSVCP140.dll ou VCRUNTIME140.dll. Esses arquivos são bibliotecas compartilhadas
                    (conjuntos de funções prontas que vários programas usam). No Windows elas têm a extensão .dll; no Linux,
                    .so, e o erro aparece como "error while loading shared libraries".</p>
                <h2>Possíveis causas</h2>
                <p>O pacote que contém a biblioteca não está instalado, está corrompido ou falta a versão da arquitetura
                    certa (32 ou 64 bits). No Windows, a maioria dessas DLLs faz parte do Microsoft Visual C++
                    Redistributable ou do DirectX. No Linux, a biblioteca pertence a um pacote que não foi instalado como
                    dependência.</p>
            </div>
        </section>
        <hr>
        <section>
            <h2>Solução no Windows</h2>
            <p>Baixe o Microsoft Visual C++ Redistributable mais recente no site oficial da Microsoft e instale as duas
                versões, x64 e x86, porque muitos jogos são de 32 bits mesmo em um Windows de 64 bits. Se ele já estiver
                instalado, repare-o em Configurações &gt; Aplicativos &gt; Aplicativos instalados &gt; Modificar &gt;
                Reparar.</p>
            <p>Se o arquivo for parecido com d3dx9_43.dll ou xinput1_3.dll, instale o Runtime do DirectX para usuário
                final. Na Steam, use Propriedades &gt; Arquivos instalados &gt; Verificar integridade dos arquivos. Nunca
                baixe arquivos .dll avulsos de sites de DLL: eles podem conter malware ou ser da versão errada.</p>
        </section>
        <hr>
        <section>
            <h2>Solução no Linux</h2>
            <p>O comando <code>ldd /caminho/do/programa</code> lista as bibliotecas de que o programa precisa e marca
                como "not found" as que estão faltando. Para descobrir qual pacote contém a biblioteca, instale o
                apt-file (<code>sudo apt install apt-file</code> e <code>sudo apt-file update</code>) e execute
                <code>apt-file search nome-da-biblioteca.so</code>.</p>
            <p>Depois, instale o pacote encontrado com <code>sudo apt install nome-do-pacote</code>. Se o programa veio
                da loja de aplicativos em formato Flatpak ou Snap, as bibliotecas já vêm junto: reinstalar o programa
                costuma resolver.</p>
        </section>
        <hr>
        <section>
            <h2>Saiba mais</h2>
            <p>Se o programa fecha sem mostrar erro de biblioteca, veja a página <a href="programa_fecha.php">Programa
                não abre ou fecha sozinho</a> ou pesquise um dos tutoriais em vídeo abaixo:</p>
            <ul class="lista-videos">
                <li><a href="https://www.youtube.com/results?search_query=msvcp140.dll+est%C3%A1+faltando+como+resolver">MSVCP140.dll está faltando: como resolver</a></li>
                <li><a href="https://www.youtube.com/results?search_query=como+instalar+visual+c%2B%2B+redistributable">Como instalar o Visual C++ Redistributable</a></li>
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