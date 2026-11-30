// =====================================================================
// JS/editor.js — Editor de conteúdo das páginas (responsáveis: Leonardo, Gabriel e Machado)
// ---------------------------------------------------------------------
// Incluído nas páginas de conteúdo (Software, Hardware e Sobre nós),
// sempre depois do JS/api.js.
//
// Para quem não é administrador, este arquivo só atualiza o menu
// (Entrar/Sair). Para administradores, aparece uma barra no canto da
// tela com o botão "Editar esta página":
//   1. O conteúdo da página (<main>) fica editável, como num editor de
//      texto. A barra ganha botões de negrito, título, lista, link e imagem.
//   2. "Salvar" envia o HTML para PUT /api/conteudo. O servidor limpa o
//      HTML (tira scripts e outros códigos perigosos), guarda a versão
//      anterior no histórico e grava o arquivo.
//   3. "Versões anteriores" lista o histórico e permite restaurar.
//
// A formatação usa document.execCommand, que todos os navegadores aceitam
// para conteúdo editável (contenteditable).
// =====================================================================

(async function iniciarEditor() {
  const main = document.querySelector('main');
  const usuario = await atualizarMenu();
  if (!main || !usuario || !usuario.admin) return;

  // Endereço da página no formato que o servidor usa: "SOFTWARE/sem_internet.php"
  const url = decodeURIComponent(location.pathname).replace(/^\/+/, '');

  // Estilo da barra (arquivo separado, carregado só para administradores)
  const estilo = document.createElement('link');
  estilo.rel = 'stylesheet';
  estilo.href = '/CSS/editor_estilo.css';
  document.head.append(estilo);

  let editando = false;
  let conteudoOriginal = '';
  let selecaoGuardada = null;

  // ------------------------------------------------------------------
  // Barra do editor
  // ------------------------------------------------------------------
  const barra = document.createElement('div');
  barra.id = 'barraEditor';
  barra.setAttribute('role', 'toolbar');
  barra.setAttribute('aria-label', 'Editor da página');

  const aviso = document.createElement('p');
  aviso.id = 'avisoEditor';
  aviso.setAttribute('role', 'status');
  aviso.hidden = true;

  const grupoInicial = document.createElement('div');
  const grupoEdicao = document.createElement('div');
  grupoEdicao.className = 'grupoEdicao';
  grupoEdicao.hidden = true;

  const painelVersoes = document.createElement('div');
  painelVersoes.id = 'painelVersoes';
  painelVersoes.hidden = true;

  // Cria um botão da barra. O mousedown com preventDefault impede que o
  // clique tire a seleção do texto que está sendo formatado.
  function botao(texto, titulo, aoClicar, classe) {
    const b = document.createElement('button');
    b.type = 'button';
    b.textContent = texto;
    b.title = titulo;
    b.setAttribute('aria-label', titulo);
    if (classe) b.className = classe;
    b.addEventListener('mousedown', (e) => e.preventDefault());
    b.addEventListener('click', aoClicar);
    return b;
  }

  function avisar(texto, tipo) {
    aviso.textContent = texto;
    aviso.className = tipo === 'erro' ? 'avisoErro' : 'avisoOk';
    aviso.hidden = false;
    clearTimeout(avisar.timer);
    avisar.timer = setTimeout(() => { aviso.hidden = true; }, 6000);
  }

  // ------------------------------------------------------------------
  // Seleção: os prompts (link, imagem) tiram o foco do texto, então a
  // seleção é guardada antes e devolvida depois.
  // ------------------------------------------------------------------
  function guardarSelecao() {
    const sel = window.getSelection();
    selecaoGuardada = sel.rangeCount && main.contains(sel.anchorNode) ? sel.getRangeAt(0).cloneRange() : null;
  }
  function devolverSelecao() {
    main.focus();
    if (!selecaoGuardada) return false;
    const sel = window.getSelection();
    sel.removeAllRanges();
    sel.addRange(selecaoGuardada);
    return true;
  }

  const formatar = (comando, valor) => () => { main.focus(); document.execCommand(comando, false, valor); };

  function inserirLink() {
    guardarSelecao();
    if (!selecaoGuardada || selecaoGuardada.collapsed) {
      return avisar('Selecione o texto que vai virar link.', 'erro');
    }
    const endereco = prompt('Endereço do link (ex.: sem_internet.php ou https://site.com):');
    if (!endereco) return;
    if (/^\s*javascript:/i.test(endereco)) return avisar('Endereço inválido.', 'erro');
    devolverSelecao();
    document.execCommand('createLink', false, endereco.trim());
  }

  // Envia a imagem para o servidor e coloca no ponto onde está o cursor.
  const seletorImagem = document.createElement('input');
  seletorImagem.type = 'file';
  seletorImagem.accept = 'image/png,image/jpeg,image/gif,image/webp';
  seletorImagem.hidden = true;
  seletorImagem.addEventListener('change', () => {
    const arquivo = seletorImagem.files[0];
    seletorImagem.value = '';
    if (!arquivo) return;
    if (arquivo.size > 2 * 1024 * 1024) return avisar('A imagem pode ter no máximo 2 MB.', 'erro');

    const leitor = new FileReader();
    leitor.onload = async () => {
      avisar('Enviando imagem...', 'ok');
      const resposta = await api('POST', '/api/conteudo/imagens', { nome: arquivo.name, dados: leitor.result });
      if (!resposta.ok) return avisar(resposta.dados.erro || 'Erro ao enviar a imagem.', 'erro');

      const descricao = prompt('Descreva a imagem em poucas palavras (para quem não consegue ver):') || '';
      if (!devolverSelecao()) {
        // Sem cursor dentro do conteúdo: a imagem vai para o fim da página.
        const r = document.createRange();
        r.selectNodeContents(main);
        r.collapse(false);
        window.getSelection().removeAllRanges();
        window.getSelection().addRange(r);
      }
      const img = document.createElement('img');
      img.src = '../' + resposta.dados.caminho;
      img.alt = descricao;
      const figura = document.createElement('figure');
      figura.className = 'foto';
      figura.append(img);
      document.execCommand('insertHTML', false, figura.outerHTML);
      avisar('Imagem colocada. Lembre de salvar.', 'ok');
    };
    leitor.readAsDataURL(arquivo);
  });

  function escolherImagem() {
    guardarSelecao();
    seletorImagem.click();
  }

  // ------------------------------------------------------------------
  // Entrar e sair do modo de edição
  // ------------------------------------------------------------------
  function comecarEdicao() {
    editando = true;
    conteudoOriginal = main.innerHTML;
    main.contentEditable = 'true';
    main.classList.add('emEdicao');
    document.execCommand('defaultParagraphSeparator', false, 'p');
    document.execCommand('styleWithCSS', false, false);
    grupoInicial.hidden = true;
    grupoEdicao.hidden = false;
    painelVersoes.hidden = true;
    main.focus();
    avisar('Modo de edição: clique no texto para mudar. Os links não abrem enquanto você edita.', 'ok');
  }

  function terminarEdicao() {
    editando = false;
    main.contentEditable = 'false';
    main.classList.remove('emEdicao');
    grupoInicial.hidden = false;
    grupoEdicao.hidden = true;
  }

  function cancelar() {
    if (main.innerHTML !== conteudoOriginal && !confirm('Descartar as alterações?')) return;
    main.innerHTML = conteudoOriginal;
    terminarEdicao();
    avisar('Alterações descartadas.', 'ok');
  }

  async function salvar() {
    const resposta = await api('PUT', '/api/conteudo', { url, html: main.innerHTML });
    if (!resposta.ok) return avisar(resposta.dados.erro || 'Erro ao salvar.', 'erro');
    terminarEdicao();
    conteudoOriginal = main.innerHTML;
    sessionStorage.setItem('avisoEditor', resposta.dados.removido
      ? 'Página salva. Alguns códigos que não são permitidos foram removidos.'
      : 'Página salva com sucesso.');
    recarregar();
  }

  // Recarrega a página para mostrar o que ficou gravado no servidor. Tira o
  // "?editar" do endereço para não voltar direto para o modo de edição.
  function recarregar() {
    location.replace(location.pathname + location.hash);
  }

  // Enquanto edita, clicar num link não sai da página.
  main.addEventListener('click', (e) => {
    if (editando && e.target.closest('a')) e.preventDefault();
  });

  // Avisa antes de fechar a aba com alterações não salvas.
  window.addEventListener('beforeunload', (e) => {
    if (editando && main.innerHTML !== conteudoOriginal) e.preventDefault();
  });

  // ------------------------------------------------------------------
  // Versões anteriores
  // ------------------------------------------------------------------
  async function mostrarVersoes() {
    if (!painelVersoes.hidden) { painelVersoes.hidden = true; return; }
    const resposta = await api('GET', '/api/conteudo/versoes?url=' + encodeURIComponent(url));
    if (!resposta.ok) return avisar(resposta.dados.erro || 'Erro ao carregar as versões.', 'erro');

    painelVersoes.replaceChildren();
    const titulo = document.createElement('strong');
    titulo.textContent = 'Versões anteriores desta página';
    painelVersoes.append(titulo);

    if (resposta.dados.length === 0) {
      const vazio = document.createElement('p');
      vazio.textContent = 'Ainda não há versões anteriores. Elas aparecem depois do primeiro salvamento.';
      painelVersoes.append(vazio);
    }
    const lista = document.createElement('ul');
    for (const v of resposta.dados) {
      const item = document.createElement('li');
      const data = document.createElement('span');
      data.textContent = new Date(v.data).toLocaleString('pt-BR');
      item.append(data, botao('Restaurar', 'Restaurar esta versão', async () => {
        if (!confirm('Voltar a página para a versão de ' + data.textContent + '? A versão atual fica guardada no histórico.')) return;
        const r = await api('POST', '/api/conteudo/restaurar', { url, versao: v.versao });
        if (!r.ok) return avisar(r.dados.erro || 'Erro ao restaurar.', 'erro');
        sessionStorage.setItem('avisoEditor', 'Versão restaurada.');
        recarregar();
      }));
      lista.append(item);
    }
    painelVersoes.append(lista);
    painelVersoes.hidden = false;
  }

  // ------------------------------------------------------------------
  // Monta a barra
  // ------------------------------------------------------------------
  grupoInicial.append(
    botao('✏️ Editar esta página', 'Editar esta página', comecarEdicao, 'botaoPrincipal'),
    botao('Versões anteriores', 'Ver e restaurar versões anteriores', mostrarVersoes)
  );
  grupoEdicao.append(
    botao('B', 'Negrito', formatar('bold'), 'botaoNegrito'),
    botao('I', 'Itálico', formatar('italic'), 'botaoItalico'),
    botao('Título', 'Transformar em título de seção', formatar('formatBlock', 'h2')),
    botao('Subtítulo', 'Transformar em subtítulo', formatar('formatBlock', 'h3')),
    botao('Parágrafo', 'Transformar em texto normal', formatar('formatBlock', 'p')),
    botao('• Lista', 'Lista com marcadores', formatar('insertUnorderedList')),
    botao('1. Lista', 'Lista numerada', formatar('insertOrderedList')),
    botao('Link', 'Transformar o texto selecionado em link', inserirLink),
    botao('Tirar link', 'Remover o link do texto selecionado', formatar('unlink')),
    botao('Imagem', 'Inserir uma imagem', escolherImagem),
    botao('Linha', 'Inserir uma linha divisória', formatar('insertHorizontalRule')),
    botao('Desfazer', 'Desfazer a última alteração', formatar('undo')),
    botao('Salvar', 'Salvar as alterações', salvar, 'botaoPrincipal'),
    botao('Cancelar', 'Descartar as alterações', cancelar, 'botaoSecundario')
  );
  barra.append(aviso, painelVersoes, grupoInicial, grupoEdicao, seletorImagem);
  document.body.append(barra);

  // Mensagem deixada antes de recarregar a página (depois de salvar).
  const avisoPendente = sessionStorage.getItem('avisoEditor');
  if (avisoPendente) {
    sessionStorage.removeItem('avisoEditor');
    avisar(avisoPendente, 'ok');
  }

  // Vindo da área Admin pelo botão "Editar", já abre no modo de edição.
  if (new URLSearchParams(location.search).has('editar')) comecarEdicao();
})();
