// =====================================================================
// routes/authRoutes.js — Rotas de autenticação (responsável: Rafael)
// ---------------------------------------------------------------------
// As rotas só dizem "qual endereço chama qual função". A lógica fica no
// controller (controllers/authController.js).
// =====================================================================

const express = require('express');
const { cadastrar, entrar, sair, eu } = require('../controllers/authController');

const router = express.Router();

router.post('/cadastro', cadastrar); // POST /api/cadastro -> cria conta
router.post('/login', entrar);       // POST /api/login    -> faz login
router.post('/logout', sair);        // POST /api/logout   -> sai da conta
router.get('/eu', eu);               // GET  /api/eu       -> quem está logado?

module.exports = router;
