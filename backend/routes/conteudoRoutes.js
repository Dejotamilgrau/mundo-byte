// =====================================================================
// routes/conteudoRoutes.js — Rotas do editor de conteúdo (responsáveis: Leonardo, Gabriel e Machado)
// ---------------------------------------------------------------------
// Todas as rotas são só para administradores:
//   exigirLogin -> exigirAdmin -> função do controller
//
// Estas rotas aceitam requisições maiores (até 3 MB), porque recebem o
// conteúdo inteiro de uma página ou uma imagem. As outras rotas da API
// continuam com o limite de 20 KB definido no server.js.
// =====================================================================

const express = require('express');
const {
  listarEditaveis, salvar, listarVersoes, restaurar, criarPagina, enviarImagem
} = require('../controllers/conteudoController');
const { exigirLogin, exigirAdmin } = require('../middlewares/autenticacao');

const router = express.Router();

router.use(express.json({ limit: '3mb' }));
router.use(exigirLogin, exigirAdmin);

router.get('/paginas', listarEditaveis);   // GET  /api/conteudo/paginas
router.post('/paginas', criarPagina);      // POST /api/conteudo/paginas
router.put('/', salvar);                   // PUT  /api/conteudo
router.get('/versoes', listarVersoes);     // GET  /api/conteudo/versoes?url=...
router.post('/restaurar', restaurar);      // POST /api/conteudo/restaurar
router.post('/imagens', enviarImagem);     // POST /api/conteudo/imagens

module.exports = router;
