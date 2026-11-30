// =====================================================================
// JS/admin_conteudo.js — Seção "Conteúdo das páginas" da área Admin (responsáveis: Leonardo, Gabriel e Machado)
// ---------------------------------------------------------------------
// Carregado antes do JS/admin.js. O admin.js chama iniciarConteudo()
// depois de confirmar que quem está logado é administrador, e este
// arquivo usa as funções avisar(), celula() e botao() de lá.
//
//   - Lista as páginas que podem ser editadas (GET /api/conteudo/paginas),
//     com o botão "Editar", que abre a página já no modo de edição.
//   - Cria páginas novas (POST /api/conteudo/paginas), com imagem opcional
//     (enviada antes por POST /api/conteudo/imagens).
// =====================================================================

const formNovaPagina = document.getElementById('formNovaPagina');
const tabelaConteudo = document.getElementById('tabelaConteudo');
const camposPesquisa = document.getElementById('camposPesquisa');
const dicaEndereco = document.getElementById('nova-endereco');

// "Computador não liga!" -> "computador_nao_liga" (a mesma regra do servidor)
function nomeDeArquivo(texto) {
  return texto.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase()
    .replace(/[^a-z0-9]+/g, '_').replace(/^_+|_+$/g, '').slice(0, 60);
}

// Mostra o endereço que a página vai ter, enquanto o título é digitado.
let arquivoEditadoAMao = false;
function atualizarEndereco() {
  if (!arquivoEditadoAMao) formNovaPagina.arquivo.value = nomeDeArquivo(formNovaPagina.titulo.value);
  const nome = formNovaPagina.arquivo.value;
  dicaEndereco.textContent = nome ? `Endereço: ${formNovaPagina.secao.value}/${nome}.php` : '';
}

async function carregarConteudo() {
  const resposta = await api('GET', '/api/conteudo/paginas');
  tabelaConteudo.replaceChildren();
  if (!resposta.ok) return avisar(resposta, 'Erro ao carregar as páginas.');

  for (const pagina of resposta.dados) {
    const tr = document.createElement('tr');
    const acoes = document.createElement('td');
    acoes.append(
      botao('Editar', () => { window.location.href = '/' + pagina.url + '?editar'; }),
      botao('Ver', () => window.open('/' + pagina.url, '_blank'), 'botaoSecundario')
    );
    tr.append(celula(pagina.titulo), celula(pagina.url), acoes);
    tabelaConteudo.append(tr);
  }
}

// Lê a imagem escolhida e envia para o servidor. Devolve o caminho dela.
function enviarImagem(arquivo) {
  return new Promise((resolver) => {
    const leitor = new FileReader();
    leitor.onload = async () => {
      resolver(await api('POST', '/api/conteudo/imagens', { nome: arquivo.name, dados: leitor.result }));
    };
    leitor.readAsDataURL(arquivo);
  });
}

function iniciarConteudo() {
  formNovaPagina.titulo.addEventListener('input', atualizarEndereco);
  formNovaPagina.secao.addEventListener('change', () => {
    // Sugere o tipo da pesquisa de acordo com a seção.
    formNovaPagina.tipo.value = formNovaPagina.secao.value === 'HARDWARE' ? 'hardware' : 'software';
    atualizarEndereco();
  });
  formNovaPagina.arquivo.addEventListener('input', () => {
    arquivoEditadoAMao = formNovaPagina.arquivo.value !== '';
    atualizarEndereco();
  });
  formNovaPagina.naPesquisa.addEventListener('change', () => {
    camposPesquisa.hidden = !formNovaPagina.naPesquisa.checked;
  });

  formNovaPagina.addEventListener('submit', async (evento) => {
    evento.preventDefault();

    let imagem = '';
    const arquivoImagem = formNovaPagina.imagem.files[0];
    if (arquivoImagem) {
      if (arquivoImagem.size > 2 * 1024 * 1024) {
        return avisar({ ok: false, dados: { erro: 'A imagem pode ter no máximo 2 MB.' } });
      }
      const envio = await enviarImagem(arquivoImagem);
      if (!envio.ok) return avisar(envio, 'Erro ao enviar a imagem.');
      imagem = envio.dados.caminho;
    }

    const resposta = await api('POST', '/api/conteudo/paginas', {
      titulo: formNovaPagina.titulo.value,
      secao: formNovaPagina.secao.value,
      arquivo: formNovaPagina.arquivo.value,
      resumo: formNovaPagina.resumo.value,
      imagem,
      noMenu: formNovaPagina.noMenu.checked,
      naPesquisa: formNovaPagina.naPesquisa.checked,
      tipo: formNovaPagina.tipo.value,
      palavrasChave: formNovaPagina.palavrasChave.value
    });
    avisar(resposta, 'Erro ao criar a página.');
    if (!resposta.ok) return;

    // Mensagem com o link para abrir a página nova já no modo de edição.
    const link = document.createElement('a');
    link.href = '/' + resposta.dados.url + '?editar';
    link.textContent = 'Abrir e escrever o conteúdo';
    mensagemAdmin.append(' ', link);

    formNovaPagina.reset();
    arquivoEditadoAMao = false;
    camposPesquisa.hidden = false;
    atualizarEndereco();
    carregarConteudo();
    carregarPaginas(); // a página nova também aparece na tabela da pesquisa
  });

  carregarConteudo();
}
