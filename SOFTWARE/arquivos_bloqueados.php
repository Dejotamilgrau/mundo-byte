<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arquivos ou pastas que não podem ser excluídos - MundoByte</title>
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
        <h1>Arquivos ou pastas que não podem ser excluídos</h1>
        <hr>
        <section class="secao">
            <div>
                <h2>O problema</h2>
                <p>Ao tentar excluir, mover ou renomear um arquivo ou pasta, o sistema mostra a mensagem "A ação não pode
                    ser concluída porque o arquivo está aberto em outro programa" (Windows) ou "Dispositivo ou recurso
                    ocupado" (Linux).</p>
                <h2>Possíveis causas</h2>
                <p>O arquivo ainda está sendo usado por algum processo (um programa em execução, mesmo que esteja em
                    segundo plano, sem janela aberta). Enquanto o processo mantém o arquivo aberto, o sistema bloqueia a
                    exclusão para não corromper os dados. Também pode ser uma pasta aberta no explorador de arquivos ou
                    um antivírus examinando o arquivo naquele momento.</p>
            </div>
            <figure class="foto">
                <img src="../IMG/SOFTWARE/arquivos_bloqueados.png" alt="Monitor do Sistema do GNOME mostrando a lista de processos">
                <figcaption>Imagem: autor desconhecido, <a href="https://commons.wikimedia.org/wiki/File:GNOME_System_Monitor.png">GPLv3, via Wikimedia Commons</a></figcaption>
            </figure>
        </section>
        <hr>
        <section>
            <h2>Solução no Windows</h2>
            <p>Abra o Gerenciador de Tarefas (Ctrl + Shift + Esc), localize o programa ou processo associado ao arquivo na
                lista e clique em Finalizar tarefa. Se não souber qual é o processo, abra o Monitor de Recursos (digite
                <code>resmon</code> no Executar, Win + R), vá na aba CPU e digite o nome do arquivo no campo Identificadores
                Associados: o processo que está usando o arquivo aparece na lista.</p>
            <p>Depois, tente excluir ou mover o arquivo novamente. Se o bloqueio continuar, reinicie o computador, o que
                encerra todos os processos.</p>
        </section>
        <hr>
        <section>
            <h2>Solução no Linux</h2>
            <p>No terminal, o comando <code>lsof caminho/do/arquivo</code> (list open files, ou seja, lista de arquivos
                abertos) mostra qual processo está usando o arquivo e o seu PID (o número de identificação do processo).
                Para pendrives e pastas, <code>fuser -m /media/usuario/PENDRIVE</code> faz o mesmo.</p>
            <p>Depois, encerre o processo com <code>kill PID</code>, trocando PID pelo número mostrado, ou pelo Monitor do
                Sistema, clicando com o botão direito no processo e escolhendo Finalizar. Se o arquivo não for seu, a
                mensagem será "Permissão negada": veja a página <a href="permissao_admin.php">Erro de permissão de
                administrador</a>.</p>
        </section>
        <hr>
        <section>
            <h2>Saiba mais</h2>
            <p>Assista a um dos tutoriais em vídeo abaixo:</p>
            <ul class="lista-videos">
                <li><a href="https://www.youtube.com/watch?v=1smxXudPnlw">A Ação Não Pode Ser Concluída Porque o Arquivo ou Pasta está Aberto em Outro Programa (RESOLVIDO)</a></li>
                <li><a href="https://www.youtube.com/watch?v=hu9547bf7Ao">A ação não pode ser concluída porque o arquivo está aberto em outro programa? Aprenda a resolver!</a></li>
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
