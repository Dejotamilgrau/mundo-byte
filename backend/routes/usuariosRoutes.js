// =====================================================================
// routes/usuariosRoutes.js — Rotas de gerenciamento de contas
// (responsável: Gabriel; proteção feita com os middlewares do Rafael)
// ---------------------------------------------------------------------
// router.use aplica os dois middlewares a TODAS as rotas deste arquivo:
// ninguém chega aqui sem estar logado como administrador aprovado.
// =====================================================================

const express = require('express');
const { listar, aprovar, excluir } = require('../controllers/usuariosController');
const { exigirLogin, exigirAdmin } = require('../middlewares/autenticacao');

const router = express.Router();

router.use(exigirLogin, exigirAdmin);

router.get('/', listar);               // GET    /api/usuarios
router.put('/:id/aprovar', aprovar);   // PUT    /api/usuarios/5/aprovar
router.delete('/:id', excluir);        // DELETE /api/usuarios/5

module.exports = router;
