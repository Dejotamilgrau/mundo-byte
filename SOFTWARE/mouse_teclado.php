<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mouse ou teclado não funciona - MundoByte</title>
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
        <h1>Mouse ou teclado não funciona</h1>
        <hr>
        <section class="secao">
            <div>
                <h2>O problema</h2>
                <p>O mouse ou o teclado para de responder: o cursor não se move, as teclas não digitam ou o dispositivo
                    não é reconhecido ao ser conectado.</p>
                <h2>Possíveis causas</h2>
                <p>Mau contato na porta USB, pilhas fracas em modelos sem fio, receptor USB (o pequeno adaptador do
                    dispositivo sem fio) desconectado, perda do pareamento Bluetooth, driver travado ou defeito físico no
                    próprio dispositivo.</p>
            </div>
            <figure class="foto">
                <img src="../IMG/SOFTWARE/mouse_teclado.jpg" alt="Mouse óptico Logitech">
                <figcaption>Imagem: Rasbak, <a href="https://commons.wikimedia.org/wiki/File:Optical_mouse.jpg">CC BY-SA 3.0, via Wikimedia Commons</a></figcaption>
            </figure>
        </section>
        <hr>
        <section>
            <h2>Solução no Windows</h2>
            <p>Conecte o dispositivo em outra porta USB, de preferência na parte traseira do gabinete, que fica ligada
                direto na placa-mãe. Nos modelos sem fio, troque as pilhas e confira o receptor. Nos modelos Bluetooth,
                remova o dispositivo em Configurações &gt; Bluetooth e dispositivos e faça o pareamento de novo.</p>
            <p>Se o dispositivo funciona em outro computador, abra o Gerenciador de Dispositivos (Win + X), expanda Mouse e
                outros dispositivos apontadores ou Teclados, clique em Desinstalar dispositivo e reinicie. Na seção
                Controladores USB, um item com ponto de exclamação indica falha na porta. Sem mouse, use Tab, setas e
                Enter; sem teclado, use o Teclado Virtual em Configurações &gt; Acessibilidade &gt; Teclado.</p>
        </section>
        <hr>
        <section>
            <h2>Solução no Linux</h2>
            <p>Depois de conectar o dispositivo, o comando <code>lsusb</code> mostra se ele foi reconhecido e
                <code>sudo dmesg -w</code> mostra em tempo real as mensagens do kernel ao conectar e desconectar; erros
                como "device descriptor read error" indicam problema na porta ou no cabo.</p>
            <p>Para dispositivos Bluetooth, use Configurações &gt; Bluetooth ou o comando <code>bluetoothctl</code>
                (dentro dele: <code>remove</code>, <code>scan on</code> e <code>pair</code>). Sem teclado, o Ubuntu oferece
                o teclado na tela em Configurações &gt; Acessibilidade &gt; Digitação.</p>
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