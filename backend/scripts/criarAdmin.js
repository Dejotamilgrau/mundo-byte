// =====================================================================
// scripts/criarAdmin.js — Cria o PRIMEIRO administrador (responsável: Rafael)
// ---------------------------------------------------------------------
// Problema: contas de administrador criadas pelo site ficam "pendentes" até
// outro administrador aprovar. Mas quem aprova o primeiro?
//
// Solução: este script, executado no terminal por quem tem acesso ao
// servidor. Ele pergunta nome, e-mail e senha e grava a conta já aprovada.
// Assim nenhuma senha de administrador fica escrita no código.
//
// Uso (dentro da pasta backend):  npm run criar-admin
// =====================================================================

const readline = require('readline');
const bcrypt = require('bcrypt');
const { pool } = require('../config/db');
const { CUSTO_BCRYPT } = require('../controllers/authController');

const leitor = readline.createInterface({ input: process.stdin, output: process.stdout });

// Lê as linhas digitadas uma por vez.
const linhas = leitor[Symbol.asyncIterator]();
async function perguntar(texto) {
  process.stdout.write(texto);
  const { value } = await linhas.next();
  return (value || '').trim();
}

// Esconde o que é digitado (para a senha não aparecer na tela).
async function perguntarSenha(texto) {
  process.stdout.write(texto);
  const escreverOriginal = leitor._writeToOutput;
  leitor._writeToOutput = () => {}; // não mostra os caracteres
  const { value } = await linhas.next();
  leitor._writeToOutput = escreverOriginal;
  process.stdout.write('\n');
  return value || '';
}

async function principal() {
  console.log('=== Criar administrador do Mundo Byte ===');
  const nome = await perguntar('Nome: ');
  const email = (await perguntar('E-mail: ')).toLowerCase();
  const senha = await perguntarSenha('Senha (mínimo 8 caracteres): ');
  const confirmar = await perguntarSenha('Confirme a senha: ');

  if (nome.length < 2) throw new Error('Nome muito curto.');
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) throw new Error('E-mail inválido.');
  if (senha.length < 8 || Buffer.byteLength(senha) > 72) throw new Error('A senha deve ter entre 8 e 72 caracteres.');
  if (senha !== confirmar) throw new Error('As senhas não conferem.');

  const hash = await bcrypt.hash(senha, CUSTO_BCRYPT);

  // Se o e-mail já existir, a conta é promovida a administrador aprovado
  // (e a senha é trocada pela nova). Senão, uma conta nova é criada.
  await pool.query(
    `INSERT INTO login (nome, email, senha, tipo_conta, status)
     VALUES (?, ?, ?, 'administrador', 'ativo')
     ON DUPLICATE KEY UPDATE nome = VALUES(nome), senha = VALUES(senha),
                             tipo_conta = 'administrador', status = 'ativo'`,
    [nome, email, hash]
  );
  console.log(`Administrador ${email} pronto para uso.`);
}

principal()
  .catch((erro) => {
    console.error('Erro:', erro.message);
    process.exitCode = 1;
  })
  .finally(() => {
    leitor.close();
    pool.end();
  });
