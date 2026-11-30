<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../CSS/reset.css">
    <link rel="stylesheet" href="../CSS/base_estilo.css">
    <link rel="stylesheet" href="../CSS/header_estilo.css">
    <link rel="stylesheet" href="../CSS/footer_estilo.css">
    <link rel="stylesheet" href="../CSS/layout_estilo.css">
    <link rel="stylesheet" href="../CSS/index_estilo.css">
    <link rel="icon" href="../IMG/favicon.ico">
    <title>Mundo Byte</title>
</head>

<body>
    <!-- Cabeçalho, GABRIELLI BANDOW -->
    <header id="headerContainer">

        <!-- linha de cima  -->
        <div id="headerTop">
            <span id="logoTurma"></span>
            <span id="logoIf"></span>
        </div>

        <!-- Linha debaixo (menu) -->
        <nav id="headerNav">
            <a href="index.php" class="navItem" aria-current="page">Home</a>
            <a href="../HARDWARE/hardware.php" class="navItem">Visão do computador</a>
            <a href="../HARDWARE/problemas_hardware.php" class="navItem">Problemas de Hardware</a>
            <a href="../SOFTWARE/problemas_software.php" class="navItem">Problemas de Software</a>
            <a href="login.php" class="navItem">Entrar</a>
        </nav>
    </header>

    <!-- Conteúdo, RAÍSSA MAGALHÃES-->

    <main>
        <!-- Apresentação do site -->
        <h1>BEM-VINDO(A) AO MUNDO BYTE!</h1>
        <p>Site dedicado à disseminação de conteúdos de informática, fornecendo diagnósticos e soluções de problemas
            recorrentes com computadores.</p>

        <!-- Parte do recurso de pesquisa -->
        <section id="containerPesquisa">
            <h2>QUAL PROBLEMA VOCÊ ESTÁ TENTANDO RESOLVER HOJE?</h2>

            <!-- Campo de digitação do problema -->
            <form id="formularioDigitacao" action="#" method="get">
                <input id="digitaPesquisa" type="text" name="problemaPesquisa" placeholder="Digite seu problema aqui.">
            </form>

            <form id="formularioFiltros">
                <!-- Campo de filtrar por categoria. Os valores são os mesmos da coluna "tipo"
                     da tabela "paginas" (hardware, software e tutorial). -->
                <aside id="containerFiltros">
                    <label>FILTRE PELAS CATEGORIAS:</label>
                    <ul>
                        <li class="filtro">
                            <label><input type="checkbox" name="itemFiltro1" value="hardware" /> Hardware</label>
                        </li>
                        <li class="filtro">
                            <label><input type="checkbox" name="itemFiltro2" value="software" /> Software</label>
                        </li>
                        <li class="filtro">
                            <label><input type="checkbox" name="itemFiltro3" value="tutorial" /> Tutoriais</label>
                        </li>
                    </ul>
                </aside>
            </form>
            <!-- Campo de exibição de resultados da pesquisa (preenchido pelo JS/pesquisa.js com dados do banco) -->
            <div id="containerListaResultados">
                <ul id="listaResultadosPesquisa">
                    <li><span class="itemResultado">Carregando...</span></li>
                </ul>
                <span id="containerBotoesAcao">
                    <button type="button" id="botaoVoltar">Voltar</button>
                    <button type="button" id="botaoAvancar">Avançar</button>
                </span>
            </div>
        </section>

        <hr>

        <!-- Mini tutorial de como usar o recurso -->
        <section>
            <h2>COMO PESQUISAR POR NOSSOS RECURSOS:</h2>
            <br>
            <ol>
                <li>Você digita o problema que ele está tendo.</li>
                <li>O mecanismo de busca retorna resultados de soluções para o seu problema,
                    você pode clicar neles para ser redirecionado para solução escolhida.</li>
                <li>Você pode avançar se houver mais sugestões.</li>
                <li>Se passar da aba onde estava a solução, você pode retornar para as sugestões anteriores.</li>
                <li>Se estiver com dificuldade de achar a solução, experimente filtrar por alguma das categorias
                    indicadas. Clique sobre alguma caixa ao lado da categoria de interesse para filtrar os resultados
                    por ela.</li>
            </ol>
            <br>
            <div id="tutorialDeUso"></div>
        </section>
    </main>

    <!-- Rodapé, GABRIELLI BANDOW -->

    <footer id="footerContainer">
        <p class="tituloRodape">Autores:</p>
        <p class="tituloRodape">Contato:</p>
        <p>Alunos do Curso Técnico em Informática, do ano de 2026. <a href="./sobre.php">(Acesse sobre nós)</a>

            <br> Estudamos no Instituto Federal de Educação,

    <!-- Integração com o backend -->
    <script src="../JS/api.js"></script>
    <script src="../JS/pesquisa.js"></script>
            Ciência e Tecnologia Sul-rio-grandense (IFSul), campus Camaquã. <br> A disciplina deste trabalho é a de
            Tópicos Especiais, que uniu Programação para a Web e a turma toda para que ele acontecesse.
        </p>
        <div id="containerContatos">
            <p>Instagram: <a
                    href="https://www.instagram.com/tinf4ve?utm_source=ig_web_button_share_sheet&stkn=ZDNlZDc0MzIxNw==">Tinf4ve!</a>
            </p>
            <p>E-mail: <a href="mailto:tinf4v2026@gmail.com">tinf4v2026@gmail.com</a></p>
        </div>
    </footer>
</body>

</html>