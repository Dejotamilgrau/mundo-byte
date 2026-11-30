<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Como apagar o boot do pendrive e voltar ao normal - MundoByte</title>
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

    <!-- Conteúdo, AMARAL -->

    <main>
        <h1>Como apagar o boot do pendrive e voltar ao normal</h1>
        <hr>
        <section class="secao">
            <div>
                <h2>O problema</h2>
                <p>Depois de usar um pendrive de boot, ele muitas vezes não volta a funcionar como antes: aparece com um
                    tamanho bem menor do que o real, fica dividido em mais de uma partição (divisão lógica do armazenamento)
                    ou o Windows não consegue formatá-lo pelo jeito normal.</p>
                <h2>Possíveis causas</h2>
                <p>O Ventoy, o Rufus e o comando <code>dd</code> criam partições especiais e uma tabela de partições própria
                    no pendrive. Para deixá-lo como novo, é preciso apagar todas as partições e criar uma nova, o que também
                    apaga todos os arquivos dele.</p>
            </div>
            <figure class="foto">
                <img src="../IMG/SOFTWARE/limpar_pendrive.png" alt="Programa Discos do GNOME mostrando as partições de um disco">
                <figcaption>Imagem: Software: The GNOME Project Screenshot: VulcanSphere, <a href="https://commons.wikimedia.org/wiki/File:GNOME_Disks_3.32_screenshot.png">GPL, via Wikimedia Commons</a></figcaption>
            </figure>
        </section>
        <hr>
        <section>
            <h2>Solução no Windows, pelo DiskPart</h2>
            <p>O DiskPart é uma ferramenta de linha de comando do Windows para gerenciar discos. Abra o Prompt de Comando
                como administrador e digite <code>diskpart</code>. O comando <code>list disk</code> mostra todos os discos;
                identifique o pendrive pelo tamanho. Atenção: escolher o disco errado apaga o HD do computador.</p>
            <p>Digite <code>select disk N</code> (trocando N pelo número do pendrive) e <code>clean</code>, que apaga
                todas as partições. Depois, <code>create partition primary</code>, <code>format fs=exfat quick</code> e
                <code>assign</code> criam, formatam e dão uma letra à nova partição. Digite <code>exit</code> para sair.</p>
            <p>Sem comandos, abra o Gerenciamento de Disco (botão direito no menu Iniciar), exclua cada volume do pendrive
                e, no espaço "Não alocado", crie um Novo volume simples. Outra opção é o Rufus, escolhendo "Não
                inicializável" em Seleção de boot.</p>
        </section>
        <hr>
        <section>
            <h2>Solução no Linux</h2>
            <p>No Ubuntu, abra o programa Discos, selecione o pendrive, clique no menu de três pontos &gt; Formatar disco e
                depois no botão + para criar uma partição ocupando todo o espaço.</p>
            <p>Pelo terminal, identifique o pendrive com <code>lsblk</code> e execute, trocando sdX pelo nome dele:
                <code>sudo wipefs -a /dev/sdX</code> (apaga as assinaturas de partição),
                <code>sudo parted /dev/sdX mklabel msdos</code> (cria uma tabela de partições MBR),
                <code>sudo parted /dev/sdX mkpart primary fat32 0% 100%</code> (cria a partição) e
                <code>sudo mkfs.vfat -F 32 /dev/sdX1</code> (formata em FAT32).</p>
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