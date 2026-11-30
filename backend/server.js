// =====================================================================
// server.js — Ponto de partida do backend
// ---------------------------------------------------------------------
// Este arquivo:
//   1. cria o servidor Express;
//   2. liga a sessão (é ela que "lembra" quem fez login);
//   3. registra as rotas da API (/api/...), incluindo o editor de conteúdo;
//   4. entrega as páginas do site (HTML, CSS, imagens) para o navegador;
//   5. trata erros e inicia o servidor na porta definida no .env.
//
// Para rodar:  npm start   (dentro da pasta backend)
// =====================================================================

const path = require('path');
const express = require('express');
const session = require('express-session');

const { testarConexao } = require('./config/db');
const authRoutes = require('./routes/authRoutes');
const paginasRoutes = require('./routes/paginasRoutes');
const usuariosRoutes = require('./routes/usuariosRoutes');
const conteudoRoutes = require('./routes/conteudoRoutes');

const app = express();

// Sem o segredo da sessão, qualquer pessoa poderia forjar o cookie de login.
// Por isso o servidor se recusa a iniciar se ele não estiver no .env.
if (!process.env.SESSAO_SEGREDO) {
  console.error('ERRO: defina SESSAO_SEGREDO no arquivo backend/.env (veja o .env.example).');
  process.exit(1);
}

// ---------------------------------------------------------------------
// Sessão: depois do login, o servidor guarda o id do usuário na sessão e
// manda ao navegador um cookie com um código. Nas próximas requisições o
// navegador devolve o cookie sozinho, e assim o servidor sabe quem é.
// ---------------------------------------------------------------------
app.use(session({
  secret: process.env.SESSAO_SEGREDO,
  resave: false,
  saveUninitialized: false, // só cria a sessão quando alguém faz login
  cookie: {
    httpOnly: true,   // o JavaScript da página não consegue ler o cookie (protege contra roubo)
    sameSite: 'lax',  // o cookie não é enviado por formulários de outros sites
    maxAge: 2 * 60 * 60 * 1000 // 2 horas (o "Lembrar de mim" aumenta para 30 dias)
  }
}));

// Editor de conteúdo das páginas (só administrador). Fica ANTES do
// express.json de 20 KB porque recebe páginas inteiras e imagens, e por
// isso tem o próprio limite de 3 MB (veja routes/conteudoRoutes.js).
app.use('/api/conteudo', conteudoRoutes);

// Permite ler o corpo das requisições em JSON (o frontend envia os
// formulários nesse formato usando fetch).
app.use(express.json({ limit: '20kb' }));

// ---------------------------------------------------------------------
// Rotas da API. Todas começam com /api para não se misturar com as páginas.
// ---------------------------------------------------------------------
app.use('/api', authRoutes);              // cadastro, login, logout, "quem sou eu"
app.use('/api/paginas', paginasRoutes);   // CRUD das páginas do site
app.use('/api/usuarios', usuariosRoutes); // gerenciamento de contas (só administrador)

// Qualquer outra rota /api que não exista responde 404 em JSON.
app.use('/api', (req, res) => {
  res.status(404).json({ erro: 'Rota da API não encontrada.' });
});

// ---------------------------------------------------------------------
// Arquivos do site (frontend). As páginas já existiam e terminam em .php,
// mas são HTML puro. O Express não conhece ".php", então avisamos o
// navegador que esses arquivos são HTML (senão ele baixaria o arquivo).
//
// Servimos SOMENTE as pastas do site. A pasta backend (com o .env) e a
// pasta SQL nunca são entregues ao navegador.
// ---------------------------------------------------------------------
const raizDoSite = path.join(__dirname, '..');
const pastasPublicas = ['HTML', 'HARDWARE', 'SOFTWARE', 'CSS', 'IMG', 'JS'];

for (const pasta of pastasPublicas) {
  app.use('/' + pasta, express.static(path.join(raizDoSite, pasta), {
    setHeaders(res, caminho) {
      if (caminho.endsWith('.php')) {
        res.setHeader('Content-Type', 'text/html; charset=utf-8');
      }
    }
  }));
}

// O endereço principal (http://localhost:3000/) abre a página inicial.
app.get('/', (req, res) => res.redirect('/HTML/index.php'));

// Página não encontrada.
app.use((req, res) => res.status(404).send('Página não encontrada.'));

// ---------------------------------------------------------------------
// Tratamento de erros: se algo der errado (ex.: banco desligado), o erro
// aparece no terminal e o usuário recebe uma mensagem genérica, sem
// detalhes internos que poderiam ajudar um invasor.
// ---------------------------------------------------------------------
app.use((erro, req, res, next) => {
  if (erro.type === 'entity.parse.failed') {
    return res.status(400).json({ erro: 'Dados enviados em formato inválido.' });
  }
  console.error(erro);
  res.status(500).json({ erro: 'Erro interno no servidor. Tente novamente mais tarde.' });
});

// Só inicia o servidor quando este arquivo é executado diretamente
// (npm start). Nos testes, o arquivo é importado e o teste inicia o servidor.
if (require.main === module) {
  const porta = Number(process.env.PORTA) || 3000;
  testarConexao()
    .then((versao) => {
      console.log(`Banco de dados conectado (${versao}).`);
      app.listen(porta, () => console.log(`Servidor rodando em http://localhost:${porta}`));
    })
    .catch((erro) => {
      console.error('Não foi possível conectar ao banco de dados:', erro.message);
      console.error('Verifique se o MariaDB/MySQL está ligado e se o .env está correto.');
      process.exit(1);
    });
}

module.exports = app;
