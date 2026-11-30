<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problemas de Hardware - MundoByte</title>
    <link rel="stylesheet" href="../CSS/reset.css">
    <link rel="stylesheet" href="../CSS/base_estilo.css">
    <link rel="stylesheet" href="../CSS/layout_estilo.css">
    <link rel="stylesheet" href="../CSS/header_estilo.css">
    <link rel="stylesheet" href="../CSS/footer_estilo.css">
    <link rel="stylesheet" href="../CSS/menu_hardware.css">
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
            <a href="problemas_hardware.php" class="navItem" aria-current="page">Problemas de Hardware</a>
            <a href="../SOFTWARE/problemas_software.php" class="navItem">Problemas de Software</a>
            <a href="../HTML/login.php" class="navItem">Entrar</a>
        </nav>
    </header>

        <!-- Menu de problemas de hardware, Natally Silva -->

    <main id="conteudoHardware">

        <section class="apresentacaoHardware">
            <p class="nomeSite">MUNDO BYTE</p>
            <h1>PROBLEMAS DE HARDWARE</h1>
            <p>
                Seu computador está apresentando algum problema?
                Encontre aqui o que está acontecendo e
                descubra como resolver.
            </p>
        </section>

        <section id="menuHardware">
            <h2>Encontre seu problema</h2>
            <p class="descricaoHardware">
                Selecione uma das opções abaixo para
                encontrar possíveis soluções.
            </p>

            <!-- Os itens com href="#" ainda não têm página -->
            <div class="listaHardware">
                <a href="computadores_antigos.php" class="itemHardware">
                    <span class="iconeHardware">⌛</span>
                    <div class="textoHardware">
                        <h3>Problemas comuns em computadores antigos</h3>
                        <p>HD com defeito, capacitores estufados, superaquecimento e outros problemas de máquinas com muitos anos de uso.</p>
                    </div>
                    <span class="setaHardware">→</span>
                </a>
                <a href="computadores_gamers.php" class="itemHardware">
                    <span class="iconeHardware">🎮</span>
                    <div class="textoHardware">
                        <h3>Problemas comuns em computadores gamers</h3>
                        <p>Placa de vídeo, superaquecimento, fonte insuficiente e outros problemas de máquinas para jogos.</p>
                    </div>
                    <span class="setaHardware">→</span>
                </a>
                <a href="#" class="itemHardware">
                    <span class="iconeHardware">⏻</span>
                    <div class="textoHardware">
                        <h3>Computador não liga</h3>
                        <p>O computador não apresenta sinais de funcionamento.</p>
                    </div>
                    <span class="setaHardware">→</span>
                </a>
                <a href="#" class="itemHardware">
                    <span class="iconeHardware">▣</span>
                    <div class="textoHardware">
                        <h3>Problemas na tela do computador</h3>
                        <p>A tela apresenta falhas ou não funciona corretamente.</p>
                    </div>
                    <span class="setaHardware">→</span>
                </a>
                <a href="#" class="itemHardware">
                    <span class="iconeHardware">▤</span>
                    <div class="textoHardware">
                        <h3>HD não aparece ao instalar o sistema</h3>
                        <p>O armazenamento não é identificado durante a instalação.</p>
                    </div>
                    <span class="setaHardware">→</span>
                </a>
                <a href="#" class="itemHardware">
                    <span class="iconeHardware">◷</span>
                    <div class="textoHardware">
                        <h3>Data e hora do computador desconfiguradas</h3>
                        <p>O relógio perde as configurações após desligar.</p>
                    </div>
                    <span class="setaHardware">→</span>
                </a>
                <a href="#" class="itemHardware">
                    <span class="iconeHardware">⚙</span>
                    <div class="textoHardware">
                        <h3>Computador trava durante a instalação do sistema</h3>
                        <p>A instalação congela ou não consegue continuar.</p>
                    </div>
                    <span class="setaHardware">→</span>
                </a>
                <a href="fonte_defeituosa.php" class="itemHardware">
                    <span class="iconeHardware">ϟ</span>
                    <div class="textoHardware">
                        <h3>Fonte defeituosa</h3>
                        <p>Falhas relacionadas ao fornecimento de energia.</p>
                    </div>
                    <span class="setaHardware">→</span>
                </a>
                <a href="#" class="itemHardware">
                    <span class="iconeHardware">▣</span>
                    <div class="textoHardware">
                        <h3>Computador liga, mas não aparece imagem</h3>
                        <p>O computador funciona, mas a tela permanece sem imagem.</p>
                    </div>
                    <span class="setaHardware">→</span>
                </a>
                <a href="#" class="itemHardware">
                    <span class="iconeHardware">▦</span>
                    <div class="textoHardware">
                        <h3>Tela com imagens distorcidas ou quadriculadas</h3>
                        <p>Aparecem blocos, linhas ou falhas visuais na tela.</p>
                    </div>
                    <span class="setaHardware">→</span>
                </a>
            </div>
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