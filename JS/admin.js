// =====================================================================
// JS/admin.js — Área administrativa (responsável: Matheus, usando as rotas
// de CRUD do Gabriel e a proteção do Rafael)
// ---------------------------------------------------------------------
// Esconder a página para quem não é administrador é só uma questão de
// aparência. A proteção de verdade está no backend: mesmo que alguém
// burle este JavaScript, o servidor responde 401/403 nas rotas de admin.
// =====================================================================

const boasVindas = document.getElementById('boasVindas');
const mensagemAdmin = document.getElementById('mensagem');
const conteudoAdmin = document.getElementById('conteudoAdmin');
const formPagina = document.getElementById('formPagina');
const tabelaPaginas = document.getElementById('tabelaPaginas');
const tabelaUsuarios = document.getElementById('tabelaUsuarios');
const tituloFormPagina = document.getElementById('tituloFormPagina');
const botaoSalvarPagina = document.getElementById('botaoSalvarPagina');
const botaoCancelarEdicao = document.getElementById('botaoCancelarEdicao');

let usuarioLogado = null;

// Mostra o resultado de uma ação e rola até a mensagem.
function avisar(resposta, textoPadrao) {
  const texto = resposta.dados.mensagem || resposta.dados.erro || textoPadrao;
  mostrarMensagem(mensagemAdmin, texto, resposta.ok ? 'sucesso' : 'erro');
  mensagemAdmin.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

// Cria uma célula de tabela com texto (textContent evita injeção de HTML).
function celula(texto) {
  const td = document.createElement('td');
  td.textContent = texto;
  return td;
}

function botao(texto, aoClicar, classe) {
  const b = document.createElement('button');
  b.type = 'button';
  b.textContent = texto;
  if (classe) b.className = classe;
  b.addEventListener('click', aoClicar);
  return b;
}

// ---------------------------------------------------------------------
// PÁGINAS (CRUD)
// ---------------------------------------------------------------------

async function carregarPaginas() {
  const resposta = await api('GET', '/api/paginas?limite=100');
  tabelaPaginas.replaceChildren();
  if (!resposta.ok) return avisar(resposta, 'Erro ao carregar as páginas.');

  for (const pagina of resposta.dados.paginas) {
    const tr = document.createElement('tr');
    const acoes = document.createElement('td');
    acoes.append(
      botao('Editar', () => editarPagina(pagina)),
      botao('Excluir', () => excluirPagina(pagina), 'botaoExcluir')
    );
    tr.append(celula(pagina.titulo), celula(pagina.tipo), celula(pagina.url), acoes);
    tabelaPaginas.append(tr);
  }
}

// Preenche o formulário com os dados da página para editar.
function editarPagina(pagina) {
  formPagina.paginaId.value = pagina.id;
  formPagina.titulo.value = pagina.titulo;
  formPagina.tipo.value = pagina.tipo;
  formPagina.palavrasChave.value = pagina.palavrasChave;
  formPagina.url.value = pagina.url;
  tituloFormPagina.textContent = 'Editar página';
  botaoSalvarPagina.textContent = 'Salvar alterações';
  botaoCancelarEdicao.hidden = false;
  formPagina.scrollIntoView({ behavior: 'smooth' });
}

function limparFormulario() {
  formPagina.reset();
  formPagina.paginaId.value = '';
  tituloFormPagina.textContent = 'Cadastrar nova página';
  botaoSalvarPagina.textContent = 'Cadastrar';
  botaoCancelarEdicao.hidden = true;
}

async function excluirPagina(pagina) {
  // Pede confirmação, porque a exclusão não pode ser desfeita pelo site.
  if (!confirm(`Remover "${pagina.titulo}" da pesquisa do site?`)) return;
  const resposta = await api('DELETE', '/api/paginas/' + pagina.id);
  avisar(resposta, 'Erro ao excluir.');
  if (resposta.ok) carregarPaginas();
}

// O mesmo formulário serve para cadastrar (POST) e editar (PUT).
formPagina.addEventListener('submit', async (evento) => {
  evento.preventDefault();
  const dados = {
    titulo: formPagina.titulo.value,
    tipo: formPagina.tipo.value,
    palavrasChave: formPagina.palavrasChave.value,
    url: formPagina.url.value
  };
  const id = formPagina.paginaId.value;
  const resposta = id
    ? await api('PUT', '/api/paginas/' + id, dados)
    : await api('POST', '/api/paginas', dados);

  avisar(resposta, 'Erro ao salvar.');
  if (resposta.ok) {
    limparFormulario();
    carregarPaginas();
  }
});

botaoCancelarEdicao.addEventListener('click', limparFormulario);

// ---------------------------------------------------------------------
// CONTAS
// ---------------------------------------------------------------------

async function carregarUsuarios() {
  const resposta = await api('GET', '/api/usuarios');
  tabelaUsuarios.replaceChildren();
  if (!resposta.ok) return avisar(resposta, 'Erro ao carregar as contas.');

  for (const usuario of resposta.dados) {
    const tr = document.createElement('tr');
    const situacao = celula(usuario.status === 'pendente' ? 'pendente' : 'ativo');
    if (usuario.status === 'pendente') situacao.className = 'etiquetaPendente';

    const acoes = document.createElement('td');
    if (usuario.status === 'pendente') {
      acoes.append(botao('Aprovar', () => aprovarUsuario(usuario)));
    }
    if (usuario.id !== usuarioLogado.id) {
      acoes.append(botao('Excluir', () => excluirUsuario(usuario), 'botaoExcluir'));
    } else {
      acoes.textContent = '(você)';
    }

    tr.append(celula(usuario.nome), celula(usuario.email), celula(usuario.tipo), situacao, acoes);
    tabelaUsuarios.append(tr);
  }
}

async function aprovarUsuario(usuario) {
  if (!confirm(`Dar acesso de administrador para ${usuario.nome}?`)) return;
  const resposta = await api('PUT', `/api/usuarios/${usuario.id}/aprovar`);
  avisar(resposta, 'Erro ao aprovar.');
  if (resposta.ok) carregarUsuarios();
}

async function excluirUsuario(usuario) {
  if (!confirm(`Excluir a conta de ${usuario.nome}? Isso não pode ser desfeito.`)) return;
  const resposta = await api('DELETE', '/api/usuarios/' + usuario.id);
  avisar(resposta, 'Erro ao excluir.');
  if (resposta.ok) carregarUsuarios();
}

// ---------------------------------------------------------------------
// Início: confere quem está logado antes de mostrar qualquer coisa.
// ---------------------------------------------------------------------
(async function iniciar() {
  usuarioLogado = await atualizarMenu();

  if (!usuarioLogado) {
    boasVindas.textContent = 'Você precisa entrar com uma conta de administrador para acessar esta página.';
    return;
  }
  if (!usuarioLogado.admin) {
    boasVindas.textContent = usuarioLogado.status === 'pendente'
      ? 'Seu pedido de conta de administrador ainda está pendente de aprovação.'
      : 'Acesso negado: esta área é somente para administradores.';
    return;
  }

  boasVindas.textContent = `Conectado como ${usuarioLogado.nome}. Aqui você gerencia a pesquisa, o conteúdo das páginas e as contas do site.`;
  conteudoAdmin.hidden = false;
  carregarPaginas();
  carregarUsuarios();
  iniciarConteudo(); // editor de conteúdo das páginas (JS/admin_conteudo.js)
})();
