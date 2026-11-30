<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sem internet - MundoByte</title>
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
        <h1>Sem internet</h1>
        <hr>
        <section class="secao">
            <div>
                <h2>O problema</h2>
                <p>O computador não se conecta à rede sem fio (Wi-Fi) ou à rede cabeada, ou se conecta mas não acessa
                    nenhum site. Durante o nosso trabalho no laboratório, um dos computadores não mostrava nenhuma rede
                    Wi-Fi: a placa de rede sem fio aparecia no Gerenciador de Dispositivos como "802.11 WLAN Adapter", com
                    um ponto de exclamação amarelo.</p>
                <h2>Possíveis causas</h2>
                <p>Driver da placa de rede (o componente que conecta o computador à rede) ausente ou incompatível, Wi-Fi
                    desligado pelo modo avião ou por uma tecla do notebook, problema no roteador, configuração de IP
                    (o endereço do computador na rede) ou de DNS (o serviço que traduz nomes de sites em endereços) errada.
                    No nosso caso, depois de formatar, o Windows não trazia o driver da placa sem fio, que era antiga.</p>
            </div>
            <figure class="foto">
                <img src="../IMG/internet.jpg" alt="Opção Atualizar driver do 802.11 WLAN Adapter no Gerenciador de Dispositivos">
                <figcaption>Foto: turma TINF4V, no laboratório</figcaption>
            </figure>
        </section>
        <hr>
        <section>
            <h2>Solução no Windows</h2>
            <p>Confira se o modo avião está desligado e se outros aparelhos acessam a internet pelo mesmo roteador. Em
                seguida, abra o Gerenciador de Dispositivos e veja a seção Adaptadores de rede: um dispositivo com ponto
                de exclamação, ou em Outros dispositivos, está sem driver.</p>
            <p>Foi assim que resolvemos: nas Propriedades do dispositivo, aba Detalhes, a opção IDs de hardware mostrou os
                códigos do fabricante e do modelo, que pesquisamos na internet. Em outro computador, baixamos o driver da
                Realtek para Windows 7 de 32 bits e passamos por pendrive. No Gerenciador de Dispositivos, clicamos com o
                botão direito no dispositivo &gt; Atualizar driver &gt; Procurar software de driver no computador e
                selecionamos a pasta do driver.</p>
            <p>Se o driver estiver instalado, use Configurações &gt; Rede e Internet &gt; Configurações de rede avançadas
                &gt; Redefinição de rede, ou execute no Prompt de Comando como administrador <code>ipconfig /release</code>,
                <code>ipconfig /renew</code>, <code>ipconfig /flushdns</code> e <code>netsh winsock reset</code>.</p>
        </section>
        <hr>
        <section>
            <h2>Solução no Linux</h2>
            <p>O comando <code>nmcli device</code> mostra as interfaces de rede e se estão conectadas, e
                <code>rfkill list</code> mostra se o Wi-Fi está bloqueado (para desbloquear: <code>rfkill unblock
                wifi</code>). O comando <code>lspci -k</code> mostra a placa de rede e o driver em uso; se nenhum driver
                aparecer, abra Programas e Atualizações &gt; Drivers adicionais, que procura drivers proprietários.</p>
            <p>Para testar a conexão, <code>ping 8.8.8.8</code> verifica se a internet responde; se responder, mas os
                sites não abrirem, o problema é de DNS. Reiniciar o serviço de rede com <code>sudo systemctl restart
                NetworkManager</code> resolve muitas falhas.</p>
        </section>
        <hr>
        <section>
            <h2>Saiba mais</h2>
            <p>Veja também a página <a href="drivers_desatualizados.php">Drivers desatualizados ou corrompidos</a>.</p>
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