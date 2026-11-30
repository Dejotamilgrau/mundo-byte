<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../CSS/reset.css">
    <link rel="stylesheet" href="../CSS/base_estilo.css">
    <link rel="stylesheet" href="../CSS/layout_estilo.css">
    <link rel="stylesheet" href="../CSS/header_estilo.css">
    <link rel="stylesheet" href="../CSS/footer_estilo.css">
    <link rel="stylesheet" href="../CSS/admin_estilo.css">
    <link rel="icon" href="../IMG/favicon.ico">
    <title>Área administrativa - Mundo Byte</title>
</head>

<!-- Página nova, criada na integração com o backend. Usa o mesmo cabeçalho,
     rodapé e cores do restante do site. -->
<body>
    <header id="headerContainer">
        <div id="headerTop">
            <span id="logoTurma"></span>
            <span id="logoIf"></span>
        </div>
        <nav id="headerNav">
            <a href="index.php" class="navItem">Home</a>
            <a href="../HARDWARE/hardware.php" class="navItem">Visão do computador</a>
            <a href="../HARDWARE/problemas_hardware.php" class="navItem">Problemas de Hardware</a>
            <a href="../SOFTWARE/problemas_software.php" class="navItem">Problemas de Software</a>
            <a href="login.php" class="navItem">Entrar</a>
        </nav>
    </header>

    <main>
        <h1>ÁREA ADMINISTRATIVA</h1>
        <p id="boasVindas">Verificando permissão...</p>

        <!-- Mensagem de sucesso ou erro das ações (preenchida pelo JS/admin.js) -->
        <p id="mensagem" class="mensagem" role="alert" hidden></p>

        <!-- Todo o conteúdo fica escondido até o servidor confirmar que é administrador -->
        <div id="conteudoAdmin" hidden>

            <!-- ===== Gerenciamento das páginas do site (CRUD) ===== -->
            <section class="blocoAdmin">
                <h2>PÁGINAS NA PESQUISA</h2>
                <p>Estas são as páginas que aparecem na pesquisa da página inicial. Excluir remove a página
                    da pesquisa, mas não apaga o arquivo do site. Para mudar o texto de uma página, use a seção
                    <a href="#conteudoPaginas">Conteúdo das páginas</a>.</p>

                <form id="formPagina" class="formAdmin">
                    <h3 id="tituloFormPagina">Cadastrar nova página</h3>
                    <input type="hidden" name="paginaId">

                    <label for="pagina-titulo">Título</label>
                    <input id="pagina-titulo" name="titulo" type="text" maxlength="150" required>

                    <label for="pagina-tipo">Tipo</label>
                    <select id="pagina-tipo" name="tipo" required>
                        <option value="software">Software</option>
                        <option value="hardware">Hardware</option>
                        <option value="tutorial">Tutorial</option>
                        <option value="indice">Índice</option>
                    </select>

                    <label for="pagina-palavras">Palavras-chave (separadas por vírgula)</label>
                    <textarea id="pagina-palavras" name="palavrasChave" rows="2" required></textarea>

                    <label for="pagina-url">Endereço do arquivo</label>
                    <input id="pagina-url" name="url" type="text" placeholder="SOFTWARE/sem_internet.php" required>

                    <div class="botoesForm">
                        <button type="submit" id="botaoSalvarPagina">Cadastrar</button>
                        <button type="button" id="botaoCancelarEdicao" class="botaoSecundario" hidden>Cancelar edição</button>
                    </div>
                </form>

                <div class="tabelaRolagem">
                    <table class="tabelaAdmin">
                        <thead>
                            <tr><th>Título</th><th>Tipo</th><th>Endereço</th><th>Ações</th></tr>
                        </thead>
                        <tbody id="tabelaPaginas"></tbody>
                    </table>
                </div>
            </section>

            <hr>

            <!-- ===== Conteúdo das páginas: editar textos e criar páginas (JS/admin_conteudo.js), Leonardo, Gabriel e Machado ===== -->
            <section class="blocoAdmin" id="conteudoPaginas">
                <h2>CONTEÚDO DAS PÁGINAS</h2>
                <p>Para mudar os textos de uma página, clique em <strong>Editar</strong> na lista abaixo (ou abra a
                    página e use o botão <strong>Editar esta página</strong>, no canto da tela). Antes de cada
                    salvamento o site guarda a versão anterior, que pode ser restaurada em
                    <strong>Versões anteriores</strong>.</p>

                <form id="formNovaPagina" class="formAdmin">
                    <h3>Criar página nova</h3>

                    <label for="nova-titulo">Título</label>
                    <input id="nova-titulo" name="titulo" type="text" maxlength="150" required
                        placeholder="Ex.: Computador desliga sozinho">

                    <label for="nova-secao">Seção</label>
                    <select id="nova-secao" name="secao" required>
                        <option value="SOFTWARE">Problemas de Software</option>
                        <option value="HARDWARE">Problemas de Hardware</option>
                    </select>

                    <label for="nova-arquivo">Nome do arquivo</label>
                    <input id="nova-arquivo" name="arquivo" type="text" maxlength="60" pattern="[a-z0-9_]{3,60}"
                        placeholder="Preenchido a partir do título">
                    <small id="nova-endereco" class="dicaCampo"></small>

                    <label for="nova-resumo">Resumo do problema</label>
                    <textarea id="nova-resumo" name="resumo" rows="2" minlength="10" maxlength="300" required
                        placeholder="Uma ou duas frases. Aparece no menu da seção e no começo da página."></textarea>

                    <label for="nova-imagem">Imagem (opcional, até 2 MB)</label>
                    <input id="nova-imagem" name="imagem" type="file" accept="image/png,image/jpeg,image/gif,image/webp">

                    <label class="opcaoCheck"><input type="checkbox" name="noMenu" checked> Colocar no menu da seção</label>
                    <label class="opcaoCheck"><input type="checkbox" name="naPesquisa" checked> Colocar na pesquisa da página inicial</label>

                    <div id="camposPesquisa">
                        <label for="nova-tipo">Tipo (para os filtros da pesquisa)</label>
                        <select id="nova-tipo" name="tipo">
                            <option value="software">Software</option>
                            <option value="hardware">Hardware</option>
                            <option value="tutorial">Tutorial</option>
                        </select>

                        <label for="nova-palavras">Palavras-chave (separadas por vírgula)</label>
                        <textarea id="nova-palavras" name="palavrasChave" rows="2"></textarea>
                    </div>

                    <div class="botoesForm">
                        <button type="submit">Criar página</button>
                    </div>
                </form>

                <div class="tabelaRolagem">
                    <table class="tabelaAdmin">
                        <thead>
                            <tr><th>Página</th><th>Endereço</th><th>Ações</th></tr>
                        </thead>
                        <tbody id="tabelaConteudo"></tbody>
                    </table>
                </div>
            </section>

            <hr>

            <!-- ===== Gerenciamento das contas ===== -->
            <section class="blocoAdmin">
                <h2>CONTAS</h2>
                <p>Pedidos de conta de administrador aparecem como <strong>pendente</strong> até serem aprovados.</p>
                <div class="tabelaRolagem">
                    <table class="tabelaAdmin">
                        <thead>
                            <tr><th>Nome</th><th>E-mail</th><th>Tipo</th><th>Situação</th><th>Ações</th></tr>
                        </thead>
                        <tbody id="tabelaUsuarios"></tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>

    <footer id="footerContainer">
        <p class="tituloRodape">Autores:</p>
        <p class="tituloRodape">Contato:</p>
        <p>Alunos do Curso Técnico em Informática, do ano de 2026. <a href="./sobre.php">(Acesse sobre nós)</a>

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

    <!-- Integração com o backend -->
    <script src="../JS/api.js"></script>
    <script src="../JS/admin_conteudo.js"></script>
    <script src="../JS/admin.js"></script>
</body>

</html>
