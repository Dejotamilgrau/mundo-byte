// =====================================================================
// controllers/conteudoController.js — Editor de conteúdo das páginas (responsáveis: Leonardo, Gabriel e Machado)
// ---------------------------------------------------------------------
// O CRUD do paginasController mexe só no CATÁLOGO da pesquisa (tabela
// "paginas"). Este controller mexe no CONTEÚDO dos arquivos .php:
//
//   listarEditaveis -> lista as páginas que podem ser editadas
//   salvar          -> grava o novo conteúdo de uma página
//   listarVersoes   -> lista as versões anteriores de uma página
//   restaurar       -> volta uma página para uma versão anterior
//   criarPagina     -> cria um arquivo .php novo a partir de um modelo
//   enviarImagem    -> salva uma imagem enviada pelo administrador
//
// Como funciona a edição:
//   1. O administrador abre a página e edita os textos no próprio site
//      (JS/editor.js deixa o <main> editável).
//   2. O navegador envia o HTML do <main> para PUT /api/conteudo.
//   3. Aqui o HTML passa por uma "lista branca" (sanitize-html): só ficam
//      as tags e atributos de texto. <script>, onclick, style, links
//      "javascript:" etc. são removidos, então ninguém consegue colocar
//      código malicioso no site, nem por engano.
//   4. Antes de gravar, a versão atual do arquivo é copiada para a pasta
//      backend/historico, para poder ser restaurada depois.
//   5. Só o que está entre <main> e </main> é trocado. O cabeçalho, o
//      menu e o rodapé continuam iguais.
// =====================================================================

const fs = require('fs/promises');
const fsSync = require('fs');
const path = require('path');
const sanitizeHtml = require('sanitize-html');
const { pool } = require('../config/db');
const { TIPOS_VALIDOS } = require('./paginasController');

const RAIZ_DO_SITE = path.join(__dirname, '..', '..');
// O histórico fica dentro da pasta backend, que o navegador não acessa.
const PASTA_HISTORICO = path.join(__dirname, '..', 'historico');
const PASTA_IMAGENS = 'IMG/ENVIADAS';
const VERSOES_GUARDADAS = 20; // por página; as mais antigas são apagadas

const REGEX_URL = /^(HARDWARE|SOFTWARE|HTML)\/[A-Za-z0-9_-]+\.php$/;
const REGEX_VERSAO = /^[0-9T-]+Z?\.php$/;

// A "Visão do computador" é montada pelo JavaScript (a imagem interativa),
// e as telas de login, cadastro, admin e a Home têm formulários. Editar
// essas páginas pelo navegador quebraria o funcionamento delas.
const NAO_EDITAVEIS = new Set(['HARDWARE/hardware.php']);
const EDITAVEIS_DA_PASTA_HTML = new Set(['HTML/sobre.php']);

// Modelo usado para criar páginas novas em cada seção, e o menu da seção.
const SECOES = {
  SOFTWARE: { modelo: 'SOFTWARE/sem_internet.php', menu: 'SOFTWARE/problemas_software.php' },
  HARDWARE: { modelo: 'HARDWARE/fonte_defeituosa.php', menu: 'HARDWARE/problemas_hardware.php' }
};

// ---------------------------------------------------------------------
// Lista branca do que pode ficar no conteúdo de uma página.
// Foi montada a partir das tags que as páginas do site já usam.
// ---------------------------------------------------------------------
const OPCOES_LIMPEZA = {
  allowedTags: [
    'h1', 'h2', 'h3', 'h4', 'p', 'br', 'hr', 'ul', 'ol', 'li',
    'strong', 'b', 'em', 'i', 'u', 'code', 'pre', 'blockquote',
    'span', 'div', 'section', 'article', 'figure', 'figcaption', 'img', 'a',
    'table', 'thead', 'tbody', 'tr', 'th', 'td'
  ],
  allowedAttributes: {
    '*': ['class', 'id', 'aria-label'],
    a: ['href', 'target', 'rel'],
    img: ['src', 'alt', 'width', 'height']
  },
  // Links e imagens só podem ser http, https, e-mail ou endereços do próprio site.
  allowedSchemes: ['http', 'https', 'mailto'],
  allowedSchemesAppliedToAttributes: ['href', 'src'],
  allowProtocolRelative: false,
  transformTags: {
    // Link que abre em outra aba recebe rel="noopener", por segurança.
    a: (tag, atributos) => {
      if (atributos.target === '_blank') atributos.rel = 'noopener noreferrer';
      return { tagName: 'a', attribs: atributos };
    }
  }
};

function limparHtml(html) {
  return sanitizeHtml(html, OPCOES_LIMPEZA).trim();
}

// ---------------------------------------------------------------------
// Funções de apoio
// ---------------------------------------------------------------------

function textoDe(valor) {
  return typeof valor === 'string' ? valor.trim() : '';
}

// Troca caracteres especiais para um texto entrar no HTML como texto.
function escapar(texto) {
  return texto.replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
}

// "Computador não liga!" -> "computador_nao_liga"
function nomeDeArquivo(texto) {
  return texto.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase()
    .replace(/[^a-z0-9]+/g, '_').replace(/^_+|_+$/g, '').slice(0, 60);
}

function podeEditar(url) {
  if (!REGEX_URL.test(url) || NAO_EDITAVEIS.has(url)) return false;
  if (url.startsWith('HTML/')) return EDITAVEIS_DA_PASTA_HTML.has(url);
  return true;
}

const caminhoNoSite = (url) => path.join(RAIZ_DO_SITE, url);
const pastaDeVersoes = (url) => path.join(PASTA_HISTORICO, url.replace('/', '__'));

// Encontra o <main> do arquivo. Devolve null se o arquivo não tiver
// exatamente um <main> (aí não é seguro editar).
function localizarMain(arquivo) {
  const inicio = arquivo.indexOf('<main');
  if (inicio === -1 || arquivo.indexOf('<main', inicio + 1) !== -1) return null;
  const fimTagAbertura = arquivo.indexOf('>', inicio) + 1;
  const fechamento = arquivo.indexOf('</main>', fimTagAbertura);
  if (fimTagAbertura === 0 || fechamento === -1) return null;
  return { fimTagAbertura, fechamento };
}

// Lê o texto do <h1> (para mostrar o nome da página na área Admin).
function tituloDoArquivo(arquivo) {
  const h1 = arquivo.match(/<h1[^>]*>([\s\S]*?)<\/h1>/);
  return h1 ? h1[1].replace(/<[^>]+>/g, '').replace(/\s+/g, ' ').trim() : '';
}

// Copia o arquivo atual para o histórico antes de alterá-lo.
async function guardarVersao(url, conteudoAtual) {
  const pasta = pastaDeVersoes(url);
  await fs.mkdir(pasta, { recursive: true });
  const nome = new Date().toISOString().replace(/[:.]/g, '-') + '.php';
  await fs.writeFile(path.join(pasta, nome), conteudoAtual);

  // Mantém só as versões mais recentes.
  const versoes = (await fs.readdir(pasta)).filter((v) => REGEX_VERSAO.test(v)).sort();
  for (const antiga of versoes.slice(0, Math.max(0, versoes.length - VERSOES_GUARDADAS))) {
    await fs.unlink(path.join(pasta, antiga));
  }
}

// Coloca um card novo no fim da lista do menu da seção.
function inserirNoMenu(secao, arquivoMenu, dados) {
  const classe = secao === 'HARDWARE' ? 'class="itemHardware"' : 'class="problema"';
  const ultimo = arquivoMenu.lastIndexOf(classe);
  if (ultimo === -1) return null;
  const posicao = arquivoMenu.indexOf('</a>', ultimo) + '</a>'.length;

  const card = secao === 'HARDWARE'
    ? `

                <a href="${dados.arquivo}.php" class="itemHardware">
                    <span class="iconeHardware">✚</span>
                    <div class="textoHardware">
                        <h3>${escapar(dados.titulo)}</h3>
                        <p>${escapar(dados.resumo)}</p>
                    </div>
                    <span class="setaHardware">→</span>
                </a>`
    : `

            <a href="${dados.arquivo}.php" class="problema">
                <img src="../${dados.imagem || 'IMG/logo-turma.png'}" alt="${escapar(dados.titulo)}">
                <div class="texto-problema">
                    <h2>${escapar(dados.titulo)}</h2>
                    <p>${escapar(dados.resumo)}</p>
                    <span class="ver-solucao">Ver solução &rsaquo;</span>
                </div>
            </a>`;
  return arquivoMenu.slice(0, posicao) + card + arquivoMenu.slice(posicao);
}

// ---------------------------------------------------------------------
// GET /api/conteudo/paginas — páginas que podem ser editadas
// ---------------------------------------------------------------------
async function listarEditaveis(req, res, next) {
  try {
    const lista = [];
    for (const pasta of ['HARDWARE', 'SOFTWARE', 'HTML']) {
      for (const nome of (await fs.readdir(path.join(RAIZ_DO_SITE, pasta))).sort()) {
        const url = `${pasta}/${nome}`;
        if (!podeEditar(url)) continue;
        const arquivo = await fs.readFile(caminhoNoSite(url), 'utf8');
        if (localizarMain(arquivo)) lista.push({ url, titulo: tituloDoArquivo(arquivo) || nome });
      }
    }
    res.json(lista);
  } catch (erro) {
    next(erro);
  }
}

// ---------------------------------------------------------------------
// PUT /api/conteudo — grava o conteúdo novo de uma página
// Corpo: { url: "SOFTWARE/sem_internet.php", html: "<h1>...</h1>..." }
// ---------------------------------------------------------------------
async function salvar(req, res, next) {
  try {
    const url = textoDe(req.body.url);
    const html = typeof req.body.html === 'string' ? req.body.html : '';
    if (!podeEditar(url)) return res.status(400).json({ erro: 'Esta página não pode ser editada.' });
    if (!fsSync.existsSync(caminhoNoSite(url))) return res.status(404).json({ erro: 'Página não encontrada.' });

    const limpo = limparHtml(html);
    if (limpo.replace(/<[^>]+>/g, '').trim().length === 0) {
      return res.status(400).json({ erro: 'A página não pode ficar sem texto.' });
    }

    const arquivo = await fs.readFile(caminhoNoSite(url), 'utf8');
    const main = localizarMain(arquivo);
    if (!main) return res.status(400).json({ erro: 'Não foi possível localizar o conteúdo desta página.' });

    await guardarVersao(url, arquivo);
    const novo = arquivo.slice(0, main.fimTagAbertura) + '\n' + limpo + '\n    ' + arquivo.slice(main.fechamento);
    await fs.writeFile(caminhoNoSite(url), novo);

    res.json({ mensagem: 'Página salva com sucesso.', removido: limpo.length < html.trim().length });
  } catch (erro) {
    next(erro);
  }
}

// ---------------------------------------------------------------------
// GET /api/conteudo/versoes?url=... — versões anteriores, da mais nova
// ---------------------------------------------------------------------
async function listarVersoes(req, res, next) {
  try {
    const url = textoDe(req.query.url);
    if (!podeEditar(url)) return res.status(400).json({ erro: 'Página inválida.' });

    const pasta = pastaDeVersoes(url);
    const nomes = fsSync.existsSync(pasta) ? await fs.readdir(pasta) : [];
    const versoes = nomes.filter((v) => REGEX_VERSAO.test(v)).sort().reverse().map((versao) => ({
      versao,
      // "2026-11-30T15-04-05-123Z.php" -> data de verdade, para o navegador formatar
      data: versao.replace(/^(\d{4}-\d{2}-\d{2})T(\d{2})-(\d{2})-(\d{2})-(\d{3})Z\.php$/, '$1T$2:$3:$4.$5Z')
    }));
    res.json(versoes);
  } catch (erro) {
    next(erro);
  }
}

// ---------------------------------------------------------------------
// POST /api/conteudo/restaurar — Corpo: { url, versao }
// A versão atual também vai para o histórico, então dá para desfazer.
// ---------------------------------------------------------------------
async function restaurar(req, res, next) {
  try {
    const url = textoDe(req.body.url);
    const versao = textoDe(req.body.versao);
    if (!podeEditar(url) || !REGEX_VERSAO.test(versao)) return res.status(400).json({ erro: 'Dados inválidos.' });

    const arquivoVersao = path.join(pastaDeVersoes(url), versao);
    if (!fsSync.existsSync(arquivoVersao)) return res.status(404).json({ erro: 'Versão não encontrada.' });

    const antigo = await fs.readFile(arquivoVersao, 'utf8');
    await guardarVersao(url, await fs.readFile(caminhoNoSite(url), 'utf8'));
    await fs.writeFile(caminhoNoSite(url), antigo);
    res.json({ mensagem: 'Versão restaurada.' });
  } catch (erro) {
    next(erro);
  }
}

// ---------------------------------------------------------------------
// POST /api/conteudo/paginas — cria uma página nova
// Corpo: { titulo, secao: "SOFTWARE"|"HARDWARE", arquivo (opcional),
//          resumo, imagem (opcional), noMenu, naPesquisa, tipo, palavrasChave }
// ---------------------------------------------------------------------
async function criarPagina(req, res, next) {
  try {
    const dados = {
      titulo: textoDe(req.body.titulo),
      secao: textoDe(req.body.secao),
      arquivo: textoDe(req.body.arquivo) || nomeDeArquivo(textoDe(req.body.titulo)),
      resumo: textoDe(req.body.resumo),
      imagem: textoDe(req.body.imagem),
      noMenu: req.body.noMenu === true,
      naPesquisa: req.body.naPesquisa === true,
      tipo: textoDe(req.body.tipo),
      palavrasChave: textoDe(req.body.palavrasChave)
    };

    if (dados.titulo.length < 3 || dados.titulo.length > 150) {
      return res.status(400).json({ erro: 'O título deve ter entre 3 e 150 caracteres.' });
    }
    if (!SECOES[dados.secao]) return res.status(400).json({ erro: 'Escolha a seção: Software ou Hardware.' });
    if (!/^[a-z0-9_]{3,60}$/.test(dados.arquivo)) {
      return res.status(400).json({ erro: 'Nome do arquivo inválido. Use só letras minúsculas, números e _ (ex.: tela_azul).' });
    }
    if (dados.resumo.length < 10 || dados.resumo.length > 300) {
      return res.status(400).json({ erro: 'O resumo deve ter entre 10 e 300 caracteres.' });
    }
    if (dados.imagem && !(new RegExp(`^${PASTA_IMAGENS}/[A-Za-z0-9_.-]+$`).test(dados.imagem) && fsSync.existsSync(caminhoNoSite(dados.imagem)))) {
      return res.status(400).json({ erro: 'Imagem inválida. Envie a imagem pelo formulário.' });
    }
    if (dados.naPesquisa) {
      if (!TIPOS_VALIDOS.includes(dados.tipo)) return res.status(400).json({ erro: 'Tipo da pesquisa inválido.' });
      if (dados.palavrasChave.length < 3) return res.status(400).json({ erro: 'Informe ao menos uma palavra-chave para a pesquisa.' });
    }

    const url = `${dados.secao}/${dados.arquivo}.php`;
    if (fsSync.existsSync(caminhoNoSite(url))) {
      return res.status(409).json({ erro: 'Já existe uma página com esse nome de arquivo.' });
    }

    // Monta a página a partir do modelo da seção: mantém o <head>, o menu e o
    // rodapé, e troca o título da aba, o comentário de autoria e o <main>.
    const { modelo, menu } = SECOES[dados.secao];
    let pagina = await fs.readFile(caminhoNoSite(modelo), 'utf8');
    const main = localizarMain(pagina);
    if (!main) return res.status(500).json({ erro: 'O modelo da seção está com problema.' });

    const figura = dados.imagem
      ? `\n            <figure class="foto">\n                <img src="../${dados.imagem}" alt="${escapar(dados.titulo)}">\n            </figure>`
      : '';
    const conteudo = `
        <h1>${escapar(dados.titulo)}</h1>
        <hr>
        <section${dados.imagem ? ' class="secao"' : ''}>
            <div>
                <h2>O problema</h2>
                <p>${escapar(dados.resumo)}</p>
            </div>${figura}
        </section>
        <hr>
        <section>
            <h2>Solução</h2>
            <p>Escreva aqui a solução. Para editar, clique em "Editar esta página".</p>
        </section>
    `;
    const inicioMain = pagina.lastIndexOf('<main', main.fimTagAbertura);
    const fimHeader = pagina.indexOf('</header>') + '</header>'.length;
    if (inicioMain < fimHeader) return res.status(500).json({ erro: 'O modelo da seção está com problema.' });
    pagina = pagina.slice(0, fimHeader)
      + '\n\n    <!-- Página criada pela área administrativa -->\n\n    <main>'
      + conteudo + pagina.slice(main.fechamento);
    pagina = pagina.replace(/<title>[\s\S]*?<\/title>/, `<title>${escapar(dados.titulo)} - MundoByte</title>`)
      .replace(/ aria-current="page"/g, '');

    await fs.writeFile(caminhoNoSite(url), pagina);

    // Catálogo da pesquisa. Se der erro no banco, desfaz a criação do arquivo.
    if (dados.naPesquisa) {
      try {
        await pool.query(
          'INSERT INTO paginas (titulo_da_pagina, tipo, palavras_chave, url_pagina) VALUES (?, ?, ?, ?)',
          [dados.titulo, dados.tipo, dados.palavrasChave, url]
        );
      } catch (erroBanco) {
        await fs.unlink(caminhoNoSite(url));
        throw erroBanco;
      }
    }

    // Card no menu da seção (o menu também vai para o histórico antes).
    let aviso = '';
    if (dados.noMenu) {
      const arquivoMenu = await fs.readFile(caminhoNoSite(menu), 'utf8');
      const novoMenu = inserirNoMenu(dados.secao, arquivoMenu, dados);
      if (novoMenu) {
        await guardarVersao(menu, arquivoMenu);
        await fs.writeFile(caminhoNoSite(menu), novoMenu);
      } else {
        aviso = ' Não foi possível colocar no menu da seção: adicione o link editando o menu.';
      }
    }

    res.status(201).json({ mensagem: 'Página criada.' + aviso, url });
  } catch (erro) {
    next(erro);
  }
}

// ---------------------------------------------------------------------
// POST /api/conteudo/imagens — Corpo: { nome, dados: "data:image/png;base64,..." }
// O tipo é conferido pelos primeiros bytes do arquivo (e não pelo nome),
// para ninguém enviar outro tipo de arquivo renomeado para .png.
// ---------------------------------------------------------------------
const ASSINATURAS = [
  { ext: '.png', confere: (b) => b.subarray(0, 8).equals(Buffer.from([0x89, 0x50, 0x4e, 0x47, 0x0d, 0x0a, 0x1a, 0x0a])) },
  { ext: '.jpg', confere: (b) => b[0] === 0xff && b[1] === 0xd8 && b[2] === 0xff },
  { ext: '.gif', confere: (b) => b.subarray(0, 4).toString('latin1') === 'GIF8' },
  { ext: '.webp', confere: (b) => b.subarray(0, 4).toString('latin1') === 'RIFF' && b.subarray(8, 12).toString('latin1') === 'WEBP' }
];
const TAMANHO_MAXIMO = 2 * 1024 * 1024; // 2 MB

async function enviarImagem(req, res, next) {
  try {
    const dados = textoDe(req.body.dados);
    const base64 = dados.replace(/^data:image\/[a-z+]+;base64,/, '');
    const bytes = Buffer.from(base64, 'base64');
    if (bytes.length === 0) return res.status(400).json({ erro: 'Nenhuma imagem enviada.' });
    if (bytes.length > TAMANHO_MAXIMO) return res.status(400).json({ erro: 'A imagem pode ter no máximo 2 MB.' });

    const tipo = ASSINATURAS.find((a) => a.confere(bytes));
    if (!tipo) return res.status(400).json({ erro: 'Envie uma imagem PNG, JPG, GIF ou WEBP.' });

    const base = nomeDeArquivo(textoDe(req.body.nome).replace(/\.[^.]+$/, '')).slice(0, 40) || 'imagem';
    const caminho = `${PASTA_IMAGENS}/${Date.now()}-${base}${tipo.ext}`;
    await fs.mkdir(caminhoNoSite(PASTA_IMAGENS), { recursive: true });
    await fs.writeFile(caminhoNoSite(caminho), bytes);
    res.status(201).json({ mensagem: 'Imagem enviada.', caminho });
  } catch (erro) {
    next(erro);
  }
}

module.exports = {
  listarEditaveis, salvar, listarVersoes, restaurar, criarPagina, enviarImagem,
  limparHtml, PASTA_HISTORICO, PASTA_IMAGENS
};
