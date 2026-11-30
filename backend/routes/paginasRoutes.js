// =====================================================================
// routes/paginasRoutes.js — Rotas do CRUD de páginas (responsável: Gabriel)
// ---------------------------------------------------------------------
// Ler é público (a pesquisa da Home funciona sem login).
// Cadastrar, editar e excluir passam antes pelos middlewares:
//   exigirLogin -> exigirAdmin -> função do controller
// =====================================================================

const express = require('express');
const { listar, obter, criar, atualizar, excluir } = require('../controllers/paginasController');
const { exigirLogin, exigirAdmin } = require('../middlewares/autenticacao');

const router = express.Router();

router.get('/', listar);                                   // GET    /api/paginas
router.get('/:id', obter);                                 // GET    /api/paginas/7
router.post('/', exigirLogin, exigirAdmin, criar);         // POST   /api/paginas
router.put('/:id', exigirLogin, exigirAdmin, atualizar);   // PUT    /api/paginas/7
router.delete('/:id', exigirLogin, exigirAdmin, excluir);  // DELETE /api/paginas/7

module.exports = router;
