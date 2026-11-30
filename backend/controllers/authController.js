// =====================================================================
// controllers/authController.js — Cadastro e login (responsável: Rafael)
// ---------------------------------------------------------------------
// Funções:
//   cadastrar -> cria uma conta nova (senha guardada com bcrypt)
//   entrar    -> confere e-mail e senha e inicia a sessão
//   sair      -> encerra a sessão (logout)
//   eu        -> diz ao frontend quem está logado (ou que ninguém está)
// =====================================================================

const bcrypt = require('bcrypt');
const { pool } = require('../config/db');
const { ehAdministrador } = require('../middlewares/autenticacao');

// "Custo" do bcrypt: quanto maior, mais lento para calcular o hash e mais
// difícil para um invasor testar milhões de senhas. 10 é o valor comum.
const CUSTO_BCRYPT = 10;

const REGEX_EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

// No banco o tipo comum foi criado com acento ('usuário'), mas o formulário
// envia sem acento ('usuario'). Esta tabela faz a "tradução".
const TIPO_NO_BANCO = { usuario: 'usuário', administrador: 'administrador' };

// Monta os dados do usuário que podem ir para o navegador.
// A senha (mesmo em hash) NUNCA é enviada.
function dadosPublicos(usuario) {
  return {
    id: usuario.id,
    nome: usuario.nome,
    email: usuario.email,
    tipo: usuario.tipo_conta === 'administrador' ? 'administrador' : 'usuario',
    status: usuario.status,
    admin: ehAdministrador(usuario)
  };
}

// Nunca confiamos só na validação do HTML (required, minlength...), porque
// qualquer pessoa pode enviar uma requisição direto para a API sem usar o
// formulário. Por isso validamos tudo de novo aqui no servidor.
function textoDe(valor) {
  return typeof valor === 'string' ? valor.trim() : '';
}

async function cadastrar(req, res, next) {
  try {
    const nome = textoDe(req.body.nome);
    const email = textoDe(req.body.email).toLowerCase();
    const senha = typeof req.body.senha === 'string' ? req.body.senha : '';
    const confirmarSenha = typeof req.body.confirmarSenha === 'string' ? req.body.confirmarSenha : '';
    const tipoConta = req.body.tipoConta || 'usuario';

    if (nome.length < 2 || nome.length > 150) {
      return res.status(400).json({ erro: 'Informe um nome entre 2 e 150 caracteres.' });
    }
    if (!REGEX_EMAIL.test(email) || email.length > 150) {
      return res.status(400).json({ erro: 'Informe um e-mail válido.' });
    }
    // O bcrypt só considera os primeiros 72 bytes da senha, por isso o limite.
    if (senha.length < 8 || Buffer.byteLength(senha) > 72) {
      return res.status(400).json({ erro: 'A senha deve ter entre 8 e 72 caracteres.' });
    }
    if (senha !== confirmarSenha) {
      return res.status(400).json({ erro: 'As senhas não conferem.' });
    }
    if (!TIPO_NO_BANCO[tipoConta]) {
      return res.status(400).json({ erro: 'Tipo de conta inválido.' });
    }

    // Conta de administrador nasce "pendente": só vira administrador de
    // verdade depois que outro administrador aprovar (como diz o formulário).
    const status = tipoConta === 'administrador' ? 'pendente' : 'ativo';

    // bcrypt.hash transforma a senha em um código irreversível. No banco fica
    // só esse código; nem quem tem acesso ao banco consegue ver a senha.
    const hash = await bcrypt.hash(senha, CUSTO_BCRYPT);

    // Os "?" são consultas parametrizadas: o banco recebe os valores
    // separados do comando SQL, o que impede ataques de SQL Injection.
    await pool.query(
      'INSERT INTO login (nome, email, senha, tipo_conta, status) VALUES (?, ?, ?, ?, ?)',
      [nome, email, hash, TIPO_NO_BANCO[tipoConta], status]
    );

    const mensagem = status === 'pendente'
      ? 'Conta criada! Ela funciona como conta comum até um administrador aprovar o acesso de administrador.'
      : 'Conta criada com sucesso! Agora é só entrar.';
    res.status(201).json({ mensagem });
  } catch (erro) {
    // A coluna email é UNIQUE no banco; se já existir, o MariaDB avisa com este código.
    if (erro.code === 'ER_DUP_ENTRY') {
      return res.status(409).json({ erro: 'Já existe uma conta com este e-mail.' });
    }
    next(erro);
  }
}

async function entrar(req, res, next) {
  try {
    const email = textoDe(req.body.email).toLowerCase();
    const senha = typeof req.body.senha === 'string' ? req.body.senha : '';

    if (!email || !senha) {
      return res.status(400).json({ erro: 'Preencha o e-mail e a senha.' });
    }

    const [linhas] = await pool.query(
      'SELECT id, nome, email, senha, tipo_conta, status FROM login WHERE email = ?',
      [email]
    );
    const usuario = linhas[0];

    // bcrypt.compare calcula o hash da senha digitada e compara com o salvo.
    const senhaCorreta = usuario ? await bcrypt.compare(senha, usuario.senha) : false;

    // A mensagem é a mesma para "e-mail não existe" e "senha errada", para
    // não revelar a um invasor quais e-mails estão cadastrados.
    if (!senhaCorreta) {
      return res.status(401).json({ erro: 'E-mail ou senha incorretos.' });
    }

    // regenerate cria uma sessão nova no login (evita que alguém reaproveite
    // um código de sessão antigo — ataque chamado "fixação de sessão").
    req.session.regenerate((erro) => {
      if (erro) return next(erro);

      req.session.usuarioId = usuario.id;
      if (req.body.lembrar === true) {
        req.session.cookie.maxAge = 30 * 24 * 60 * 60 * 1000; // 30 dias
      }
      res.json({ mensagem: `Bem-vindo(a), ${usuario.nome}!`, usuario: dadosPublicos(usuario) });
    });
  } catch (erro) {
    next(erro);
  }
}

function sair(req, res, next) {
  req.session.destroy((erro) => {
    if (erro) return next(erro);
    res.clearCookie('connect.sid');
    res.json({ mensagem: 'Você saiu da sua conta.' });
  });
}

// Usada pelo frontend para saber se mostra "Entrar" ou "Sair" no menu e se
// mostra o link da área administrativa.
async function eu(req, res, next) {
  try {
    if (!req.session.usuarioId) {
      return res.json({ logado: false });
    }
    const [linhas] = await pool.query(
      'SELECT id, nome, email, tipo_conta, status FROM login WHERE id = ?',
      [req.session.usuarioId]
    );
    if (linhas.length === 0) {
      return res.json({ logado: false });
    }
    res.json({ logado: true, usuario: dadosPublicos(linhas[0]) });
  } catch (erro) {
    next(erro);
  }
}

module.exports = { cadastrar, entrar, sair, eu, dadosPublicos, CUSTO_BCRYPT };
