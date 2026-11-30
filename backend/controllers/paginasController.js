// =====================================================================
// controllers/paginasController.js — CRUD das páginas (responsável: Gabriel)
// ---------------------------------------------------------------------
// A tabela "paginas" é o catálogo de conteúdos do site: título, tipo,
// palavras-chave e o endereço do arquivo. É ela que alimenta a pesquisa
// da página inicial.
//
//   listar    (Read)   -> pesquisa com filtro e paginação   — público
//   obter     (Read)   -> uma página pelo id                — público
//   criar     (Create) -> cadastra uma página no catálogo   — administrador
//   atualizar (Update) -> altera uma página                 — administrador
//   excluir   (Delete) -> remove uma página do catálogo     — administrador
//
// Importante: excluir aqui tira a página do CATÁLOGO (ela some da pesquisa),
// mas não apaga o arquivo .php do site.
// =====================================================================

const fs = require('fs');
const path = require('path');
const { pool } = require('../config/db');

// Tipos que já existem no banco. Aceitar só estes evita erros de digitação
// e mantém os filtros da pesquisa funcionando.
const TIPOS_VALIDOS = ['hardware', 'software', 'tutorial', 'indice'];

// O endereço precisa ser um arquivo .php de uma das pastas do site.
// Isso impede, por exemplo, que alguém cadastre um link "javascript:..."
// que executaria código no navegador de quem clicasse no resultado.
const REGEX_URL = /^(HARDWARE|SOFTWARE|HTML)\/[A-Za-z0-9_-]+\.php$/;
const RAIZ_DO_SITE = path.join(__dirname, '..', '..');

function textoDe(valor) {
  return typeof valor === 'string' ? valor.trim() : '';
}

// Confere os dados enviados no cadastro e na edição.
// Devolve uma mensagem de erro, ou null se estiver tudo certo.
function validarPagina(dados) {
  if (dados.titulo.length < 3 || dados.titulo.length > 150) {
    return 'O título deve ter entre 3 e 150 caracteres.';
  }
  if (!TIPOS_VALIDOS.includes(dados.tipo)) {
    return 'Tipo inválido. Use: ' + TIPOS_VALIDOS.join(', ') + '.';
  }
  if (dados.palavrasChave.length < 3) {
    return 'Informe ao menos uma palavra-chave.';
  }
  if (!REGEX_URL.test(dados.url)) {
    return 'Endereço inválido. Exemplo correto: SOFTWARE/sem_internet.php';
  }
  // Só aceitamos páginas que existem de verdade, para a pesquisa não levar
  // o visitante a um link quebrado.
  if (!fs.existsSync(path.join(RAIZ_DO_SITE, dados.url))) {
    return 'O arquivo informado não existe no site.';
  }
  return null;
}

function lerDadosDoCorpo(corpo) {
  return {
    titulo: textoDe(corpo.titulo),
    tipo: textoDe(corpo.tipo).toLowerCase(),
    palavrasChave: textoDe(corpo.palavrasChave),
    url: textoDe(corpo.url)
  };
}

// Converte o id da URL (/api/paginas/7) em número e confere se é válido.
function lerId(req) {
  const id = Number(req.params.id);
  return Number.isInteger(id) && id > 0 ? id : null;
}

// Converte uma linha do banco no formato usado pelo frontend.
function formatar(linha) {
  return {
    id: linha.id,
    titulo: linha.titulo_da_pagina,
    tipo: linha.tipo,
    palavrasChave: linha.palavras_chave,
    url: linha.url_pagina
  };
}

// GET /api/paginas?busca=som&tipo=software,hardware&pagina=1&limite=5
async function listar(req, res, next) {
  try {
    const busca = textoDe(req.query.busca);
    const tipos = textoDe(req.query.tipo).split(',').filter((t) => TIPOS_VALIDOS.includes(t));
    const limite = Math.min(Math.max(Number(req.query.limite) || 5, 1), 100);
    const pagina = Math.max(Number(req.query.pagina) || 1, 1);

    // O WHERE é montado aos poucos, mas os VALORES sempre vão separados
    // no array "parametros" (nunca colados no texto do SQL).
    const condicoes = [];
    const parametros = [];

    if (busca) {
      // % e _ são "curingas" do LIKE; escapamos para serem tratados como texto.
      const termo = '%' + busca.replace(/[\\%_]/g, '\\$&') + '%';
      condicoes.push('(titulo_da_pagina LIKE ? OR palavras_chave LIKE ?)');
      parametros.push(termo, termo);
    }
    if (tipos.length > 0) {
      condicoes.push('tipo IN (?)'); // o mysql2 transforma o array em ('a', 'b')
      parametros.push(tipos);
    }

    const where = condicoes.length ? 'WHERE ' + condicoes.join(' AND ') : '';

    const [[{ total }]] = await pool.query(`SELECT COUNT(*) AS total FROM paginas ${where}`, parametros);
    const [linhas] = await pool.query(
      `SELECT * FROM paginas ${where} ORDER BY titulo_da_pagina LIMIT ? OFFSET ?`,
      [...parametros, limite, (pagina - 1) * limite]
    );

    res.json({
      paginas: linhas.map(formatar),
      total,
      pagina,
      totalPaginas: Math.max(Math.ceil(total / limite), 1)
    });
  } catch (erro) {
    next(erro);
  }
}

// GET /api/paginas/:id
async function obter(req, res, next) {
  try {
    const id = lerId(req);
    if (!id) return res.status(400).json({ erro: 'Id inválido.' });

    const [linhas] = await pool.query('SELECT * FROM paginas WHERE id = ?', [id]);
    if (linhas.length === 0) return res.status(404).json({ erro: 'Página não encontrada.' });
    res.json(formatar(linhas[0]));
  } catch (erro) {
    next(erro);
  }
}

// Verifica se outra página já usa o mesmo endereço (evita resultados repetidos).
async function urlJaCadastrada(url, ignorarId = 0) {
  const [linhas] = await pool.query(
    'SELECT id FROM paginas WHERE url_pagina = ? AND id <> ?',
    [url, ignorarId]
  );
  return linhas.length > 0;
}

// POST /api/paginas
async function criar(req, res, next) {
  try {
    const dados = lerDadosDoCorpo(req.body);
    const erroValidacao = validarPagina(dados);
    if (erroValidacao) return res.status(400).json({ erro: erroValidacao });
    if (await urlJaCadastrada(dados.url)) {
      return res.status(409).json({ erro: 'Já existe uma página cadastrada com este endereço.' });
    }

    const [resultado] = await pool.query(
      'INSERT INTO paginas (titulo_da_pagina, tipo, palavras_chave, url_pagina) VALUES (?, ?, ?, ?)',
      [dados.titulo, dados.tipo, dados.palavrasChave, dados.url]
    );
    res.status(201).json({ mensagem: 'Página cadastrada com sucesso.', id: resultado.insertId });
  } catch (erro) {
    next(erro);
  }
}

// PUT /api/paginas/:id
async function atualizar(req, res, next) {
  try {
    const id = lerId(req);
    if (!id) return res.status(400).json({ erro: 'Id inválido.' });

    // Primeiro confere se a página existe, para responder 404 (e não outro erro).
    const [existente] = await pool.query('SELECT id FROM paginas WHERE id = ?', [id]);
    if (existente.length === 0) return res.status(404).json({ erro: 'Página não encontrada.' });

    const dados = lerDadosDoCorpo(req.body);
    const erroValidacao = validarPagina(dados);
    if (erroValidacao) return res.status(400).json({ erro: erroValidacao });
    if (await urlJaCadastrada(dados.url, id)) {
      return res.status(409).json({ erro: 'Já existe outra página cadastrada com este endereço.' });
    }

    await pool.query(
      'UPDATE paginas SET titulo_da_pagina = ?, tipo = ?, palavras_chave = ?, url_pagina = ? WHERE id = ?',
      [dados.titulo, dados.tipo, dados.palavrasChave, dados.url, id]
    );
    res.json({ mensagem: 'Página atualizada com sucesso.' });
  } catch (erro) {
    next(erro);
  }
}

// DELETE /api/paginas/:id
async function excluir(req, res, next) {
  try {
    const id = lerId(req);
    if (!id) return res.status(400).json({ erro: 'Id inválido.' });

    const [resultado] = await pool.query('DELETE FROM paginas WHERE id = ?', [id]);
    if (resultado.affectedRows === 0) return res.status(404).json({ erro: 'Página não encontrada.' });
    res.json({ mensagem: 'Página removida do catálogo.' });
  } catch (erro) {
    next(erro);
  }
}

module.exports = { listar, obter, criar, atualizar, excluir, TIPOS_VALIDOS };
