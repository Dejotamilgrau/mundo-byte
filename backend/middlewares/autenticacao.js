// =====================================================================
// middlewares/autenticacao.js — Proteção das rotas (responsável: Rafael)
// ---------------------------------------------------------------------
// Middleware é uma função que roda ANTES da função principal da rota.
// Ela pode deixar a requisição seguir (next()) ou barrar com um erro.
//
//   exigirLogin  -> só deixa passar quem fez login            (erro 401)
//   exigirAdmin  -> só deixa passar administrador aprovado    (erro 403)
//
// Uso numa rota:  router.post('/', exigirLogin, exigirAdmin, criar)
// =====================================================================

const { pool } = require('../config/db');

// Um usuário só tem poderes de administrador se o tipo for "administrador"
// E a conta já tiver sido aprovada (status "ativo"). Conta de administrador
// "pendente" funciona como conta comum até ser aprovada.
function ehAdministrador(usuario) {
  return usuario.tipo_conta === 'administrador' && usuario.status === 'ativo';
}

async function exigirLogin(req, res, next) {
  try {
    if (!req.session.usuarioId) {
      return res.status(401).json({ erro: 'Você precisa entrar na sua conta.' });
    }

    // Buscamos o usuário no banco a cada requisição protegida. Assim, se um
    // administrador excluir a conta ou ela mudar de tipo, a mudança vale na
    // hora, e não só quando a pessoa fizer login de novo.
    const [linhas] = await pool.query(
      'SELECT id, nome, email, tipo_conta, status FROM login WHERE id = ?',
      [req.session.usuarioId]
    );

    if (linhas.length === 0) {
      req.session.destroy(() => {});
      return res.status(401).json({ erro: 'Sua conta não existe mais. Entre novamente.' });
    }

    req.usuario = linhas[0]; // fica disponível para as próximas funções da rota
    next();
  } catch (erro) {
    next(erro);
  }
}

// Deve ser usado sempre DEPOIS de exigirLogin (precisa de req.usuario).
function exigirAdmin(req, res, next) {
  if (!ehAdministrador(req.usuario)) {
    return res.status(403).json({ erro: 'Acesso permitido somente para administradores.' });
  }
  next();
}

module.exports = { exigirLogin, exigirAdmin, ehAdministrador };
