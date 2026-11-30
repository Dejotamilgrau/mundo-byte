<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Volume baixo ou microfone sem funcionar - MundoByte</title>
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
        <h1>Volume baixo ou microfone sem funcionar</h1>
        <hr>
        <section class="secao">
            <div>
                <h2>O problema</h2>
                <p>O som sai baixo mesmo com o volume no máximo, ou o microfone não é detectado em chamadas pelo Meet,
                    Discord ou Teams.</p>
                <h2>Possíveis causas</h2>
                <p>Na maioria das vezes, uma configuração: o volume separado de cada aplicativo, o dispositivo de entrada
                    (o microfone selecionado) errado, a permissão de uso do microfone negada ou o botão de mudo no fio do
                    fone. Também pode ser o driver de áudio.</p>
            </div>
            <figure class="foto">
                <img src="../IMG/SOFTWARE/volume_microfone.jpg" alt="Fone de ouvido com microfone">
                <figcaption>Imagem: Zephyris at English Wikipedia, <a href="https://commons.wikimedia.org/wiki/File:Headphones_with_Microphone.jpg">CC BY-SA 3.0, via Wikimedia Commons</a></figcaption>
            </figure>
        </section>
        <hr>
        <section>
            <h2>Solução no Windows</h2>
            <p>Para o volume baixo, clique com o botão direito no ícone de alto-falante e abra o Mixer de volume, onde
                cada aplicativo tem seu próprio volume. Digite <code>mmsys.cpl</code> no Executar (Win + R), abra a aba
                Comunicações e marque Não fazer nada, para o Windows não abaixar os sons durante chamadas.</p>
            <p>Para o microfone, acesse Configurações &gt; Privacidade e segurança &gt; Microfone e permita o acesso,
                inclusive para aplicativos da área de trabalho. Em Configurações &gt; Sistema &gt; Som &gt; Entrada,
                selecione o microfone correto e fale para ver se a barra se mexe. No navegador, clique no cadeado ao lado
                do endereço e permita o microfone.</p>
        </section>
        <hr>
        <section>
            <h2>Solução no Linux</h2>
            <p>Em Configurações &gt; Som, escolha o dispositivo de saída e de entrada corretos e teste o microfone pela
                barra de nível. O programa Controle de Volume do PulseAudio (<code>pavucontrol</code>) mostra o volume de
                cada aplicativo e de cada dispositivo, e permite amplificar acima de 100%.</p>
            <p>Pelo terminal, <code>alsamixer</code> mostra os controles da placa de som: confira se nenhum canal está
                com "MM" (mudo) embaixo; a tecla M ativa ou silencia o canal. Nos aplicativos em Flatpak ou Snap, confira
                também se eles têm permissão de acesso ao microfone em Configurações &gt; Aplicativos.</p>
        </section>
        <hr>
        <section>
            <h2>Saiba mais</h2>
            <p>Se nada disso resolver, veja como atualizar ou reinstalar o driver na página
                <a href="windows_sem_som.php">Sistema sem som</a>.</p>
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