// =====================================================================
// config/db.js — Conexão com o banco de dados (responsável: Guilherme)
// ---------------------------------------------------------------------
// Cria um "pool" de conexões com o MariaDB. Pool é um grupo de conexões
// que ficam abertas e são reaproveitadas: cada requisição pega uma
// conexão emprestada e devolve ao terminar. Isso é mais rápido do que
// abrir e fechar uma conexão nova a cada consulta.
//
// Os dados de acesso vêm do arquivo .env (process.env), e não ficam
// escritos aqui no código, para que a senha do banco não vá para o GitHub.
// =====================================================================

const mysql = require('mysql2/promise');

const pool = mysql.createPool({
  host: process.env.DB_HOST || '127.0.0.1',
  port: Number(process.env.DB_PORTA) || 3306,
  user: process.env.DB_USUARIO || 'root',
  password: process.env.DB_SENHA || '',
  database: process.env.DB_NOME || 'mundobyte',
  charset: 'utf8mb4', // aceita acentos e caracteres especiais
  connectionLimit: 10
});

// Faz uma consulta simples só para confirmar que o banco está respondendo.
// É chamada quando o servidor inicia (server.js).
async function testarConexao() {
  const [linhas] = await pool.query('SELECT VERSION() AS versao');
  return linhas[0].versao;
}

module.exports = { pool, testarConexao };
