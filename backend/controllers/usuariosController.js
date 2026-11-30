// =====================================================================
// controllers/usuariosController.js — Gerenciamento de contas
// (responsável: Gabriel)
// ---------------------------------------------------------------------
// Todas estas funções são exclusivas do administrador (a proteção está
// em routes/usuariosRoutes.js).
//
//   listar  (Read)   -> lista as contas (sem a senha!)
//   aprovar (Update) -> aprova um pedido de conta de administrador
//   excluir (Delete) -> exclui uma conta
// =====================================================================

const { pool } = require('../config/db');
const { dadosPublicos } = require('./authController');

function lerId(req) {
  const id = Number(req.params.id);
  return Number.isInteger(id) && id > 0 ? id : null;
}

// GET /api/usuarios
async function listar(req, res, next) {
  try {
    // Repare que a coluna "senha" não está no SELECT: o hash nunca sai do banco.
    const [linhas] = await pool.query(
      'SELECT id, nome, email, tipo_conta, status FROM login ORDER BY status DESC, nome'
    );
    res.json(linhas.map(dadosPublicos));
  } catch (erro) {
    next(erro);
  }
}

// PUT /api/usuarios/:id/aprovar
async function aprovar(req, res, next) {
  try {
    const id = lerId(req);
    if (!id) return res.status(400).json({ erro: 'Id inválido.' });

    // Só muda contas que são de administrador E estão pendentes.
    const [resultado] = await pool.query(
      "UPDATE login SET status = 'ativo' WHERE id = ? AND tipo_conta = 'administrador' AND status = 'pendente'",
      [id]
    );
    if (resultado.affectedRows === 0) {
      return res.status(404).json({ erro: 'Não há pedido de administrador pendente para esta conta.' });
    }
    res.json({ mensagem: 'Conta de administrador aprovada.' });
  } catch (erro) {
    next(erro);
  }
}

// DELETE /api/usuarios/:id
async function excluir(req, res, next) {
  try {
    const id = lerId(req);
    if (!id) return res.status(400).json({ erro: 'Id inválido.' });

    // Impede que o administrador apague a própria conta por engano e fique
    // sem acesso à área administrativa.
    if (id === req.usuario.id) {
      return res.status(400).json({ erro: 'Você não pode excluir a sua própria conta.' });
    }

    const [resultado] = await pool.query('DELETE FROM login WHERE id = ?', [id]);
    if (resultado.affectedRows === 0) return res.status(404).json({ erro: 'Conta não encontrada.' });
    res.json({ mensagem: 'Conta excluída.' });
  } catch (erro) {
    next(erro);
  }
}

module.exports = { listar, aprovar, excluir };
