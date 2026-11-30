<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programa não abre ou fecha sozinho - MundoByte</title>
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
        <h1>Programa não abre ou fecha sozinho</h1>
        <hr>
        <section class="secao">
            <div>
                <h2>O problema</h2>
                <p>Um aplicativo congela e mostra a mensagem "Não está respondendo", ou fecha logo depois de ser aberto,
                    sem aviso. No Linux, o sistema mostra "O aplicativo não está respondendo" com as opções Esperar e Forçar
                    saída.</p>
                <h2>Possíveis causas</h2>
                <p>Arquivos do programa corrompidos, falta de bibliotecas ou componentes de que ele depende, falta de
                    memória RAM, incompatibilidade com a versão do sistema operacional ou bloqueio do antivírus.</p>
            </div>
            <figure class="foto">
                <img src="../IMG/SOFTWARE/programa_fecha.webp" alt="Monitor do Sistema do GNOME mostrando o uso de processador e memória">
                <figcaption>Imagem: The GNOME Project, <a href="https://commons.wikimedia.org/wiki/File:GNOME_System_Monitor_42.0,_Resources_tab,_Debian_12.webp">GPLv3, via Wikimedia Commons</a></figcaption>
            </figure>
        </section>
        <hr>
        <section>
            <h2>Solução no Windows</h2>
            <p>Quando o programa congelar, abra o Gerenciador de Tarefas (Ctrl + Shift + Esc), selecione-o e clique em
                Finalizar tarefa. Instale as atualizações pendentes do Windows e do programa. Se ele fecha ao abrir, tente
                Executar como administrador ou reinstale-o a partir do site oficial.</p>
            <p>Para programas antigos, clique com o botão direito no atalho, vá em Propriedades &gt; Compatibilidade e
                marque Executar este programa em modo de compatibilidade. Para descobrir a causa de um fechamento, abra o
                Visualizador de Eventos (<code>eventvwr.msc</code>) &gt; Logs do Windows &gt; Aplicativo e procure erros
                com o nome do programa.</p>
        </section>
        <hr>
        <section>
            <h2>Solução no Linux</h2>
            <p>Para encerrar um programa travado, use o Monitor do Sistema ou o terminal: <code>pkill nome-do-programa</code>
                ou <code>xkill</code> (que transforma o cursor em um "X" para clicar na janela travada). Abrir o programa
                pelo terminal, digitando o nome dele, mostra as mensagens de erro que explicam por que ele fechou.</p>
            <p>Se o problema for falta de memória, o comando <code>free -h</code> mostra a RAM livre. Para corrigir
                arquivos do programa, reinstale-o com <code>sudo apt install --reinstall nome-do-pacote</code>. Se
                aparecer erro de biblioteca, veja a página <a href="dll_ausente.php">Erro de biblioteca ausente (DLL)</a>.</p>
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