<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problemas em computadores gamers - MundoByte</title>
    <link rel="stylesheet" href="../CSS/reset.css">
    <link rel="stylesheet" href="../CSS/base_estilo.css">
    <link rel="stylesheet" href="../CSS/layout_estilo.css">
    <link rel="stylesheet" href="../CSS/header_estilo.css">
    <link rel="stylesheet" href="../CSS/footer_estilo.css">
    <link rel="stylesheet" href="../CSS/antigos_estilo.css">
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
            <a href="problemas_hardware.php" class="navItem">Problemas de Hardware</a>
            <a href="../SOFTWARE/problemas_software.php" class="navItem">Problemas de Software</a>
            <a href="../HTML/login.php" class="navItem">Entrar</a>
        </nav>
    </header>

    <main>
        <h1>Problemas em computadores Gamers</h1>
        <p>Computadores gamers com peças potentes também podem apresentar problemas de hardware que afetam o desempenho, a estabilidade e a vida útil dos componentes. Confira alguns dos mais comuns e seus sintomas.</p>

        <!-- Legenda das cores dos selos -->
        <ul id="legenda">
            <li><span class="selo critico">Crítico</span> pode impedir o uso ou causar perda de dados</li>
            <li><span class="selo atencao">Atenção</span> atrapalha o uso e pode piorar</li>
            <li><span class="selo normal">Normal</span> incomoda, mas tem solução simples</li>
        </ul>

        <section id="grade-problemas">

            <article class="cartao">
                <span class="selo critico">Crítico</span>
                <h2>Falha na placa de vídeo</h2>
                <p>A GPU trabalha sob carga intensa em jogos e pode apresentar falhas por defeito, superaquecimento ou desgaste de componentes.</p>
                <h3>Sintomas:</h3>
                <ul>
                    <li>Artefatos, linhas ou blocos coloridos na imagem</li>
                    <li>Tela preta durante jogos</li>
                    <li>Ventoinhas da GPU não giram quando deveriam</li>
                    <li>Computador trava ao exigir mais da placa de vídeo</li>
                </ul>
            </article>

            <article class="cartao">
                <span class="selo atencao">Atenção</span>
                <h2>Superaquecimento da placa de vídeo</h2>
                <p>Em jogos exigentes, a GPU produz bastante calor. Dissipador obstruído, ventoinhas sujas ou fluxo de ar ruim podem fazer a placa reduzir sua velocidade para se proteger.</p>
                <h3>Sintomas:</h3>
                <ul>
                    <li>Queda de desempenho depois de alguns minutos jogando</li>
                    <li>Ventoinhas da placa de vídeo muito barulhentas</li>
                    <li>Temperaturas elevadas durante partidas</li>
                    <li>Desligamentos ou travamentos sob carga</li>
                </ul>
            </article>

            <article class="cartao">
                <span class="selo critico">Crítico</span>
                <h2>Fonte insuficiente para os componentes</h2>
                <p>Placas de vídeo e processadores potentes podem exigir muita energia, especialmente em picos de consumo. Uma fonte inadequada pode causar instabilidade e danificar componentes.</p>
                <h3>Sintomas:</h3>
                <ul>
                    <li>Computador desliga ou reinicia ao iniciar um jogo</li>
                    <li>Desligamentos quando GPU e processador estão sob carga</li>
                    <li>Conectores ou cabos de alimentação aquecidos</li>
                    <li>Cheiro de queimado vindo da fonte</li>
                </ul>
            </article>

            <article class="cartao">
                <span class="selo atencao">Atenção</span>
                <h2>Superaquecimento do processador</h2>
                <p>Processadores de alto desempenho precisam de refrigeração compatível. Um cooler mal instalado, poeira ou contato térmico inadequado pode limitar o desempenho.</p>
                <h3>Sintomas:</h3>
                <ul>
                    <li>Queda de FPS ou lentidão durante tarefas pesadas</li>
                    <li>Ventoinha do cooler acelerando com frequência</li>
                    <li>Temperatura elevada mesmo com boa ventilação</li>
                    <li>Desligamento sob carga intensa</li>
                </ul>
            </article>

            <article class="cartao">
                <span class="selo atencao">Atenção</span>
                <h2>Superaquecimento dos VRMs da placa-mãe</h2>
                <p>Os VRMs regulam a energia enviada ao processador. Em cargas prolongadas, pouca ventilação ao redor do soquete pode aquecê-los e reduzir o desempenho do sistema.</p>
                <h3>Sintomas:</h3>
                <ul>
                    <li>Desempenho cai em jogos ou renderizações prolongadas</li>
                    <li>Travamentos quando o processador está sob carga</li>
                    <li>Região próxima ao processador fica muito quente</li>
                    <li>Instabilidade que melhora quando o gabinete está aberto</li>
                </ul>
            </article>

            <article class="cartao">
                <span class="selo atencao">Atenção</span>
                <h2>Instabilidade na memória RAM</h2>
                <p>Pentes defeituosos ou configurações de frequência e perfil XMP/EXPO instáveis podem causar erros, mesmo quando o computador parece funcionar normalmente.</p>
                <h3>Sintomas:</h3>
                <ul>
                    <li>Travamentos ou reinicializações durante jogos</li>
                    <li>Erros diferentes aparecendo sem padrão</li>
                    <li>Falhas ao iniciar o computador após alterar a memória</li>
                    <li>Aplicativos fechando inesperadamente sob carga</li>
                </ul>
            </article>

            <article class="cartao">
                <span class="selo atencao">Atenção</span>
                <h2>Conexão SATA instável em HDs e SSDs</h2>
                <p>Um cabo SATA de dados ou de alimentação danificado, frouxo ou mal conectado pode interromper a comunicação entre a placa-mãe, a fonte e um HD ou SSD SATA.</p>
                <h3>Sintomas:</h3>
                <ul>
                    <li>HD ou SSD SATA desaparece ou não é reconhecido</li>
                    <li>Arquivos demoram a abrir ou transferências são interrompidas</li>
                    <li>O computador trava ao acessar a unidade</li>
                    <li>A unidade volta a funcionar após reconectar o cabo</li>
                </ul>
            </article>

            <article class="cartao">
                <span class="selo critico">Crítico</span>
                <h2>Unidade de boot não detectada</h2>
                <p>Uma falha física no SSD ou HD usado para iniciar o computador, ou uma conexão SATA ou M.2 mal encaixada, pode impedir que a placa-mãe encontre a unidade de boot.</p>
                <h3>Sintomas:</h3>
                <ul>
                    <li>Mensagem "No bootable device" ao ligar</li>
                    <li>SSD ou HD não aparece na BIOS/UEFI</li>
                    <li>Inicialização falha de forma intermitente</li>
                    <li>Unidade desconecta ou desaparece durante o uso</li>
                </ul>
            </article>

            <article class="cartao">
                <span class="selo atencao">Atenção</span>
                <h2>Fluxo de ar insuficiente no gabinete</h2>
                <p>Gabinetes compactos, filtros obstruídos ou ventoinhas mal posicionadas dificultam a entrada de ar frio e a saída do ar quente produzido pelos componentes.</p>
                <h3>Sintomas:</h3>
                <ul>
                    <li>Temperaturas altas em vários componentes ao mesmo tempo</li>
                    <li>Ventoinhas trabalham rápido mesmo em tarefas leves</li>
                    <li>Desempenho melhora quando o painel lateral é removido</li>
                    <li>Poeira acumulada nos filtros e entradas de ar</li>
                </ul>
            </article>

            <article class="cartao">
                <span class="selo atencao">Atenção</span>
                <h2>Ventoinha da placa de vídeo com defeito</h2>
                <p>Ventoinhas desgastadas ou travadas comprometem a refrigeração da GPU, principalmente durante sessões longas de jogos.</p>
                <h3>Sintomas:</h3>
                <ul>
                    <li>Ruído de raspagem ou vibração vindo da placa</li>
                    <li>Uma das ventoinhas não gira sob carga</li>
                    <li>Temperatura da GPU sobe mais que o habitual</li>
                    <li>Queda de desempenho após alguns minutos de jogo</li>
                </ul>
            </article>

            <article class="cartao">
                <span class="selo atencao">Atenção</span>
                <h2>Placa de vídeo mal encaixada ou com suporte inadequado</h2>
                <p>Placas de vídeo grandes e pesadas podem ceder no slot PCIe. Transporte do gabinete ou montagem incorreta também pode comprometer o encaixe e a conexão.</p>
                <h3>Sintomas:</h3>
                <ul>
                    <li>Imagem falha ou placa não é reconhecida</li>
                    <li>Travamentos ao movimentar o gabinete</li>
                    <li>Placa visivelmente inclinada ou cedendo</li>
                    <li>Conexão PCIe parece solta após a montagem</li>
                </ul>
            </article>

            <article class="cartao">
                <span class="selo normal">Normal</span>
                <h2>Portas USB frontais com mau contato</h2>
                <p>O uso frequente, impactos ou danos nos conectores internos do gabinete podem deixar as portas USB frontais frouxas ou com conexão intermitente para periféricos.</p>
                <h3>Sintomas:</h3>
                <ul>
                    <li>Mouse, teclado ou controle desconecta ao mexer no cabo</li>
                    <li>Dispositivos funcionam em outras portas, mas não nas frontais</li>
                    <li>Conector USB fica frouxo ou precisa ser reposicionado</li>
                    <li>Porta apresenta danos visíveis ou pinos tortos</li>
                </ul>
            </article>

        </section>

        <!-- Link para a outra página de problemas comuns -->
        <p class="vejaTambem">Veja também: <a href="computadores_antigos.php">Problemas em computadores antigos &rsaquo;</a>
            ou <a href="problemas_hardware.php">todos os problemas de hardware</a>.</p>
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