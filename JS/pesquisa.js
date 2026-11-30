// =====================================================================
// JS/pesquisa.js — Pesquisa de problemas da página inicial (responsável: Matheus)
// ---------------------------------------------------------------------
// Busca as páginas no banco pela rota GET /api/paginas (feita pelo Gabriel)
// e mostra 5 resultados por vez, com os botões Voltar e Avançar.
// =====================================================================

const campoPesquisa = document.getElementById('digitaPesquisa');
const formPesquisa = document.getElementById('formularioDigitacao');
const formFiltros = document.getElementById('formularioFiltros');
const listaResultados = document.getElementById('listaResultadosPesquisa');
const botaoVoltar = document.getElementById('botaoVoltar');
const botaoAvancar = document.getElementById('botaoAvancar');

const RESULTADOS_POR_PAGINA = 5;
let paginaAtual = 1;
let temporizador;

// Cria um item da lista. Usamos textContent (e não innerHTML) para que um
// título com caracteres especiais nunca seja interpretado como código HTML.
function criarItem(texto, link, tipo) {
  const li = document.createElement('li');
  const elemento = document.createElement(link ? 'a' : 'span');
  elemento.className = 'itemResultado';
  elemento.textContent = texto;
  if (link) {
    elemento.href = '../' + link; // as URLs do banco são relativas à raiz do site
    const etiqueta = document.createElement('span');
    etiqueta.className = 'tipoResultado';
    etiqueta.textContent = ' · ' + tipo;
    elemento.append(etiqueta);
  }
  li.append(elemento);
  return li;
}

async function pesquisar() {
  const tipos = [...formFiltros.querySelectorAll('input:checked')].map((caixa) => caixa.value);
  const parametros = new URLSearchParams({
    busca: campoPesquisa.value,
    tipo: tipos.join(','),
    pagina: paginaAtual,
    limite: RESULTADOS_POR_PAGINA
  });

  const resposta = await api('GET', '/api/paginas?' + parametros);
  listaResultados.replaceChildren();

  if (!resposta.ok) {
    listaResultados.append(criarItem(resposta.dados.erro || 'Erro ao pesquisar.'));
    botaoVoltar.disabled = botaoAvancar.disabled = true;
    return;
  }

  const { paginas, pagina, totalPaginas } = resposta.dados;
  if (paginas.length === 0) {
    listaResultados.append(criarItem('Nenhum problema encontrado. Tente outras palavras.'));
  }
  for (const p of paginas) {
    listaResultados.append(criarItem(p.titulo, p.url, p.tipo));
  }

  botaoVoltar.disabled = pagina <= 1;
  botaoAvancar.disabled = pagina >= totalPaginas;
}

// Pesquisa enquanto a pessoa digita, mas espera 300 ms sem digitar para não
// mandar uma requisição a cada letra.
campoPesquisa.addEventListener('input', () => {
  clearTimeout(temporizador);
  temporizador = setTimeout(() => { paginaAtual = 1; pesquisar(); }, 300);
});

// Apertar Enter no campo não recarrega a página.
formPesquisa.addEventListener('submit', (evento) => {
  evento.preventDefault();
  paginaAtual = 1;
  pesquisar();
});

formFiltros.addEventListener('change', () => { paginaAtual = 1; pesquisar(); });
botaoVoltar.addEventListener('click', () => { paginaAtual--; pesquisar(); });
botaoAvancar.addEventListener('click', () => { paginaAtual++; pesquisar(); });

atualizarMenu();
pesquisar(); // mostra os primeiros resultados assim que a página abre
