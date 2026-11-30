// =====================================================================
// tests/api.test.js — Testes automáticos da API (responsável: Matheus)
// ---------------------------------------------------------------------
// Usa o "node:test", que já vem com o Node (não precisa instalar nada).
// Rodar (dentro da pasta backend, com o MariaDB ligado):  npm test
//
// Os testes criam contas temporárias com e-mail "@teste.local" e senhas
// aleatórias, e apagam tudo no final. Os dados reais não são alterados.
// =====================================================================

const { test, before, after } = require('node:test');
const assert = require('node:assert');
const crypto = require('crypto');
const bcrypt = require('bcrypt');

const app = require('../server');
const { pool, testarConexao } = require('../config/db');

let servidor;
let base;
const sufixo = crypto.randomBytes(4).toString('hex');
const senhaTeste = crypto.randomBytes(12).toString('hex');
const contas = {
  admin: `admin-${sufixo}@teste.local`,
  comum: `comum-${sufixo}@teste.local`,
  pendente: `pendente-${sufixo}@teste.local`
};

// Pequeno "navegador" de teste: guarda o cookie de sessão entre requisições.
function criarCliente() {
  let cookie = '';
  return async function requisitar(metodo, rota, corpo) {
    const resposta = await fetch(base + rota, {
      method: metodo,
      redirect: 'manual',
      headers: { 'Content-Type': 'application/json', Cookie: cookie },
      body: corpo ? JSON.stringify(corpo) : undefined
    });
    const novoCookie = resposta.headers.get('set-cookie');
    if (novoCookie) cookie = novoCookie.split(';')[0];
    const tipo = resposta.headers.get('content-type') || '';
    const dados = tipo.includes('json') ? await resposta.json() : await resposta.text();
    return { status: resposta.status, dados, headers: resposta.headers };
  };
}

before(async () => {
  servidor = app.listen(0); // porta 0 = o sistema escolhe uma porta livre
  await new Promise((ok) => servidor.once('listening', ok));
  base = `http://127.0.0.1:${servidor.address().port}`;

  // Administrador de teste criado direto no banco (como o script criar-admin faz).
  const hash = await bcrypt.hash(senhaTeste, 4);
  await pool.query(
    "INSERT INTO login (nome, email, senha, tipo_conta, status) VALUES ('Admin Teste', ?, ?, 'administrador', 'ativo')",
    [contas.admin, hash]
  );
});

after(async () => {
  await pool.query("DELETE FROM login WHERE email LIKE '%@teste.local'");
  await pool.query("DELETE FROM paginas WHERE titulo_da_pagina LIKE 'Teste automático%'");
  await pool.end();
  servidor.close();
});

test('1. servidor inicia e entrega as páginas do site como HTML', async () => {
  const cliente = criarCliente();
  const raiz = await cliente('GET', '/');
  assert.strictEqual(raiz.status, 302);
  assert.strictEqual(raiz.headers.get('location'), '/HTML/index.php');

  const index = await cliente('GET', '/HTML/index.php');
  assert.strictEqual(index.status, 200);
  assert.match(index.headers.get('content-type'), /text\/html/);
});

test('2. arquivos internos (backend, .env, SQL) não são acessíveis pelo navegador', async () => {
  const cliente = criarCliente();
  for (const rota of ['/backend/.env', '/backend/server.js', '/SQL/conexao.php']) {
    const r = await cliente('GET', rota);
    assert.strictEqual(r.status, 404, rota);
  }
});

test('3. conexão com o banco de dados', async () => {
  const versao = await testarConexao();
  assert.match(versao, /MariaDB|\d+\.\d+/);
});

test('4. cadastro: validações, sucesso e e-mail repetido', async () => {
  const cliente = criarCliente();
  const base = { nome: 'Comum Teste', email: contas.comum, senha: senhaTeste, confirmarSenha: senhaTeste, tipoConta: 'usuario' };

  assert.strictEqual((await cliente('POST', '/api/cadastro', { ...base, confirmarSenha: 'outra-senha' })).status, 400);
  assert.strictEqual((await cliente('POST', '/api/cadastro', { ...base, email: 'invalido' })).status, 400);
  assert.strictEqual((await cliente('POST', '/api/cadastro', { ...base, senha: '123', confirmarSenha: '123' })).status, 400);
  assert.strictEqual((await cliente('POST', '/api/cadastro', { ...base, tipoConta: 'hacker' })).status, 400);

  assert.strictEqual((await cliente('POST', '/api/cadastro', base)).status, 201);
  assert.strictEqual((await cliente('POST', '/api/cadastro', base)).status, 409);

  // A senha deve estar salva como hash bcrypt, nunca em texto puro.
  const [[linha]] = await pool.query('SELECT senha, tipo_conta, status FROM login WHERE email = ?', [contas.comum]);
  assert.notStrictEqual(linha.senha, senhaTeste);
  assert.match(linha.senha, /^\$2[aby]\$/);
  assert.strictEqual(linha.tipo_conta, 'usuário');
  assert.strictEqual(linha.status, 'ativo');
});

test('5. login com credenciais inválidas e campos vazios', async () => {
  const cliente = criarCliente();
  assert.strictEqual((await cliente('POST', '/api/login', { email: contas.comum, senha: 'senha-errada' })).status, 401);
  assert.strictEqual((await cliente('POST', '/api/login', { email: 'naoexiste@teste.local', senha: senhaTeste })).status, 401);
  assert.strictEqual((await cliente('POST', '/api/login', { email: '', senha: '' })).status, 400);
  const eu = await cliente('GET', '/api/eu');
  assert.strictEqual(eu.dados.logado, false);
});

test('6. sem login: rotas protegidas respondem 401', async () => {
  const cliente = criarCliente();
  assert.strictEqual((await cliente('POST', '/api/paginas', {})).status, 401);
  assert.strictEqual((await cliente('GET', '/api/usuarios')).status, 401);
});

test('7. usuário comum: faz login, consulta, mas é bloqueado nas rotas de administrador', async () => {
  const cliente = criarCliente();
  const login = await cliente('POST', '/api/login', { email: contas.comum, senha: senhaTeste });
  assert.strictEqual(login.status, 200);
  assert.strictEqual(login.dados.usuario.admin, false);
  assert.strictEqual(login.dados.usuario.senha, undefined); // senha nunca volta

  const eu = await cliente('GET', '/api/eu');
  assert.strictEqual(eu.dados.logado, true);

  assert.strictEqual((await cliente('GET', '/api/paginas')).status, 200);
  assert.strictEqual((await cliente('POST', '/api/paginas', { titulo: 'x' })).status, 403);
  assert.strictEqual((await cliente('PUT', '/api/paginas/1', { titulo: 'x' })).status, 403);
  assert.strictEqual((await cliente('DELETE', '/api/paginas/1')).status, 403);
  assert.strictEqual((await cliente('GET', '/api/usuarios')).status, 403);
});

test('8. pedido de administrador fica pendente e só vale depois de aprovado', async () => {
  const pendente = criarCliente();
  const cadastro = await pendente('POST', '/api/cadastro', {
    nome: 'Pendente Teste', email: contas.pendente, senha: senhaTeste, confirmarSenha: senhaTeste, tipoConta: 'administrador'
  });
  assert.strictEqual(cadastro.status, 201);

  const login = await pendente('POST', '/api/login', { email: contas.pendente, senha: senhaTeste });
  assert.strictEqual(login.dados.usuario.status, 'pendente');
  assert.strictEqual(login.dados.usuario.admin, false);
  assert.strictEqual((await pendente('GET', '/api/usuarios')).status, 403);

  // O administrador aprova o pedido...
  const admin = criarCliente();
  await admin('POST', '/api/login', { email: contas.admin, senha: senhaTeste });
  const lista = await admin('GET', '/api/usuarios');
  const conta = lista.dados.find((u) => u.email === contas.pendente);
  assert.strictEqual((await admin('PUT', `/api/usuarios/${conta.id}/aprovar`)).status, 200);
  assert.strictEqual((await admin('PUT', `/api/usuarios/${conta.id}/aprovar`)).status, 404); // já aprovado

  // ...e a mesma sessão do usuário passa a ter acesso, sem novo login.
  assert.strictEqual((await pendente('GET', '/api/usuarios')).status, 200);
});

test('9. administrador: CRUD completo de páginas', async () => {
  const admin = criarCliente();
  const login = await admin('POST', '/api/login', { email: contas.admin, senha: senhaTeste });
  assert.strictEqual(login.dados.usuario.admin, true);

  const nova = { titulo: 'Teste automático', tipo: 'software', palavrasChave: 'teste, automatico', url: 'HTML/sobre.php' };

  // Validações
  assert.strictEqual((await admin('POST', '/api/paginas', { ...nova, url: 'javascript:alert(1)' })).status, 400);
  assert.strictEqual((await admin('POST', '/api/paginas', { ...nova, url: 'SOFTWARE/nao_existe.php' })).status, 400);
  assert.strictEqual((await admin('POST', '/api/paginas', { ...nova, tipo: 'outro' })).status, 400);
  assert.strictEqual((await admin('POST', '/api/paginas', { ...nova, url: 'SOFTWARE/sem_internet.php' })).status, 409);

  // Create
  const criada = await admin('POST', '/api/paginas', nova);
  assert.strictEqual(criada.status, 201);
  const id = criada.dados.id;

  // Read
  const lida = await admin('GET', `/api/paginas/${id}`);
  assert.strictEqual(lida.dados.titulo, 'Teste automático');

  // Update
  assert.strictEqual((await admin('PUT', `/api/paginas/${id}`, { ...nova, titulo: 'Teste automático editado' })).status, 200);
  assert.strictEqual((await admin('GET', `/api/paginas/${id}`)).dados.titulo, 'Teste automático editado');
  assert.strictEqual((await admin('PUT', '/api/paginas/999999', nova)).status, 404);

  // Delete
  assert.strictEqual((await admin('DELETE', `/api/paginas/${id}`)).status, 200);
  assert.strictEqual((await admin('GET', `/api/paginas/${id}`)).status, 404);
  assert.strictEqual((await admin('DELETE', `/api/paginas/${id}`)).status, 404);
});

test('10. administrador: exclui contas, mas não a própria', async () => {
  const admin = criarCliente();
  const login = await admin('POST', '/api/login', { email: contas.admin, senha: senhaTeste });
  assert.strictEqual((await admin('DELETE', `/api/usuarios/${login.dados.usuario.id}`)).status, 400);

  const lista = await admin('GET', '/api/usuarios');
  const comum = lista.dados.find((u) => u.email === contas.comum);
  assert.strictEqual((await admin('DELETE', `/api/usuarios/${comum.id}`)).status, 200);

  // A conta excluída não consegue mais entrar.
  const ex = criarCliente();
  assert.strictEqual((await ex('POST', '/api/login', { email: contas.comum, senha: senhaTeste })).status, 401);
});

test('11. pesquisa: busca, filtro por tipo, paginação e tentativa de SQL Injection', async () => {
  const cliente = criarCliente();

  const som = await cliente('GET', '/api/paginas?busca=som');
  assert.ok(som.dados.total >= 1);
  assert.ok(som.dados.paginas.some((p) => p.url === 'SOFTWARE/windows_sem_som.php'));

  const hardware = await cliente('GET', '/api/paginas?tipo=hardware&limite=100');
  assert.ok(hardware.dados.paginas.length >= 2);
  assert.ok(hardware.dados.paginas.every((p) => p.tipo === 'hardware'));

  const p1 = await cliente('GET', '/api/paginas?limite=5&pagina=1');
  const p2 = await cliente('GET', '/api/paginas?limite=5&pagina=2');
  assert.strictEqual(p1.dados.paginas.length, 5);
  assert.notStrictEqual(p1.dados.paginas[0].id, p2.dados.paginas[0].id);

  const injecao = await cliente('GET', '/api/paginas?busca=' + encodeURIComponent("' OR 1=1 -- "));
  assert.strictEqual(injecao.status, 200);
  assert.strictEqual(injecao.dados.total, 0);
});

test('12. logout encerra a sessão', async () => {
  const cliente = criarCliente();
  await cliente('POST', '/api/login', { email: contas.admin, senha: senhaTeste });
  assert.strictEqual((await cliente('GET', '/api/eu')).dados.logado, true);
  assert.strictEqual((await cliente('POST', '/api/logout')).status, 200);
  assert.strictEqual((await cliente('GET', '/api/eu')).dados.logado, false);
  assert.strictEqual((await cliente('GET', '/api/usuarios')).status, 401);
});

test('13. JSON malformado e rota inexistente', async () => {
  const r = await fetch(base + '/api/login', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: '{quebrado' });
  assert.strictEqual(r.status, 400);
  const cliente = criarCliente();
  assert.strictEqual((await cliente('GET', '/api/nao-existe')).status, 404);
});

// =====================================================================
// Editor de conteúdo das páginas (/api/conteudo) (responsáveis: Leonardo, Gabriel e Machado)
// ---------------------------------------------------------------------
// Estes testes criam uma página temporária (SOFTWARE/teste_conteudo_XXXX.php)
// e editam só ela, nunca as páginas reais. No final, apagam a página, a
// imagem de teste, o histórico criado e devolvem o menu de Software ao
// que era antes.
// =====================================================================

const fs = require('fs');
const path = require('path');
const { PASTA_HISTORICO } = require('../controllers/conteudoController');

const RAIZ = path.join(__dirname, '..', '..');
const MENU_SOFTWARE = path.join(RAIZ, 'SOFTWARE', 'problemas_software.php');
const menuOriginal = fs.readFileSync(MENU_SOFTWARE, 'utf8');
const historicoMenu = path.join(PASTA_HISTORICO, 'SOFTWARE__problemas_software.php');
const versoesMenuAntes = fs.existsSync(historicoMenu) ? fs.readdirSync(historicoMenu) : [];
const arquivoTeste = `teste_conteudo_${sufixo}`;
const urlTeste = `SOFTWARE/${arquivoTeste}.php`;
const imagensEnviadas = [];
// PNG de 1x1 pixel
const PNG = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';

after(() => {
  fs.rmSync(path.join(RAIZ, urlTeste), { force: true });
  fs.rmSync(path.join(PASTA_HISTORICO, `SOFTWARE__${arquivoTeste}.php`), { recursive: true, force: true });
  fs.writeFileSync(MENU_SOFTWARE, menuOriginal);
  if (fs.existsSync(historicoMenu)) {
    for (const v of fs.readdirSync(historicoMenu)) {
      if (!versoesMenuAntes.includes(v)) fs.rmSync(path.join(historicoMenu, v));
    }
  }
  for (const imagem of imagensEnviadas) fs.rmSync(path.join(RAIZ, imagem), { force: true });

  // Pastas que os testes criaram e ficaram vazias.
  for (const pasta of [historicoMenu, PASTA_HISTORICO, path.join(RAIZ, 'IMG', 'ENVIADAS')]) {
    if (fs.existsSync(pasta) && fs.readdirSync(pasta).length === 0) fs.rmdirSync(pasta);
  }
});

async function entrarComoAdmin() {
  const admin = criarCliente();
  await admin('POST', '/api/login', { email: contas.admin, senha: senhaTeste });
  return admin;
}

test('14. editor de conteúdo: sem login 401 e usuário comum 403', async () => {
  const anonimo = criarCliente();
  assert.strictEqual((await anonimo('PUT', '/api/conteudo', { url: 'HTML/sobre.php', html: '<p>x</p>' })).status, 401);
  assert.strictEqual((await anonimo('POST', '/api/conteudo/paginas', {})).status, 401);

  const comum = criarCliente();
  const email = `editor-comum-${sufixo}@teste.local`;
  await comum('POST', '/api/cadastro', { nome: 'Comum Editor', email, senha: senhaTeste, confirmarSenha: senhaTeste, tipoConta: 'usuario' });
  await comum('POST', '/api/login', { email, senha: senhaTeste });
  assert.strictEqual((await comum('PUT', '/api/conteudo', { url: 'HTML/sobre.php', html: '<p>x</p>' })).status, 403);
  assert.strictEqual((await comum('GET', '/api/conteudo/paginas')).status, 403);
  assert.strictEqual((await comum('POST', '/api/conteudo/imagens', { dados: PNG })).status, 403);
});

test('15. editor de conteúdo: cria página nova com menu e pesquisa', async () => {
  const admin = await entrarComoAdmin();
  const nova = {
    titulo: 'Teste automático <b>conteúdo</b>', secao: 'SOFTWARE', arquivo: arquivoTeste,
    resumo: 'Página criada pelos testes automáticos.', noMenu: true, naPesquisa: true,
    tipo: 'software', palavrasChave: 'teste automatico, editor'
  };

  assert.strictEqual((await admin('POST', '/api/conteudo/paginas', { ...nova, secao: 'HTML' })).status, 400);
  assert.strictEqual((await admin('POST', '/api/conteudo/paginas', { ...nova, arquivo: '../backend/x' })).status, 400);
  assert.strictEqual((await admin('POST', '/api/conteudo/paginas', { ...nova, arquivo: 'sem_internet' })).status, 409);
  assert.strictEqual((await admin('POST', '/api/conteudo/paginas', { ...nova, imagem: 'backend/.env' })).status, 400);

  const criada = await admin('POST', '/api/conteudo/paginas', nova);
  assert.strictEqual(criada.status, 201);
  assert.strictEqual(criada.dados.url, urlTeste);

  // O arquivo tem o menu, o rodapé e o editor do modelo, e o título vira texto (não HTML).
  const arquivo = fs.readFileSync(path.join(RAIZ, urlTeste), 'utf8');
  assert.ok(arquivo.includes('id="headerNav"') && arquivo.includes('id="footerContainer"'));
  assert.ok(arquivo.includes('JS/editor.js'));
  assert.ok(arquivo.includes('Teste automático &lt;b&gt;conteúdo&lt;/b&gt;'));

  // A página é entregue pelo servidor, entra no menu da seção e na pesquisa.
  assert.strictEqual((await admin('GET', '/' + urlTeste)).status, 200);
  assert.ok(fs.readFileSync(MENU_SOFTWARE, 'utf8').includes(`href="${arquivoTeste}.php"`));
  const busca = await admin('GET', '/api/paginas?busca=' + encodeURIComponent('teste automatico, editor'));
  assert.ok(busca.dados.paginas.some((p) => p.url === urlTeste));

  const editaveis = await admin('GET', '/api/conteudo/paginas');
  assert.ok(editaveis.dados.some((p) => p.url === urlTeste));
  assert.ok(!editaveis.dados.some((p) => p.url === 'HARDWARE/hardware.php'));
});

test('16. editor de conteúdo: salva limpando código perigoso e restaura versão', async () => {
  const admin = await entrarComoAdmin();
  const antes = fs.readFileSync(path.join(RAIZ, urlTeste), 'utf8');

  const html = '<h1>Título editado</h1><p onclick="alert(1)" style="color:red">Texto <strong>novo</strong>'
    + '<a href="javascript:alert(1)">ruim</a> <a href="sem_internet.php">bom</a></p>'
    + '<script>alert(1)</script><img src="x.png" onerror="alert(1)">';
  const salva = await admin('PUT', '/api/conteudo', { url: urlTeste, html });
  assert.strictEqual(salva.status, 200);
  assert.strictEqual(salva.dados.removido, true);

  const depois = fs.readFileSync(path.join(RAIZ, urlTeste), 'utf8');
  const main = depois.slice(depois.indexOf('<main'), depois.indexOf('</main>'));
  assert.ok(main.includes('<h1>Título editado</h1>') && main.includes('<strong>novo</strong>'));
  assert.ok(main.includes('<a href="sem_internet.php">bom</a>'));
  for (const proibido of ['<script', 'onclick', 'onerror', 'javascript:', 'style=']) {
    assert.ok(!main.includes(proibido), `não deveria conter ${proibido}`);
  }
  // Fora do <main> nada muda.
  assert.strictEqual(depois.slice(0, depois.indexOf('<main')), antes.slice(0, antes.indexOf('<main')));

  // Páginas que não podem ser editadas e endereços inválidos.
  for (const url of ['HARDWARE/hardware.php', 'HTML/index.php', 'HTML/admin.php', '../backend/.env', 'SOFTWARE/nao_existe.php']) {
    assert.ok([400, 404].includes((await admin('PUT', '/api/conteudo', { url, html: '<p>x</p>' })).status), url);
  }
  assert.strictEqual((await admin('PUT', '/api/conteudo', { url: urlTeste, html: '<script>x</script>' })).status, 400);

  // A versão anterior foi guardada e pode ser restaurada.
  const versoes = await admin('GET', '/api/conteudo/versoes?url=' + encodeURIComponent(urlTeste));
  assert.strictEqual(versoes.dados.length, 1);
  assert.ok(!Number.isNaN(Date.parse(versoes.dados[0].data)));
  assert.strictEqual((await admin('POST', '/api/conteudo/restaurar', { url: urlTeste, versao: '../../.env' })).status, 400);
  assert.strictEqual((await admin('POST', '/api/conteudo/restaurar', { url: urlTeste, versao: versoes.dados[0].versao })).status, 200);
  assert.strictEqual(fs.readFileSync(path.join(RAIZ, urlTeste), 'utf8'), antes);
});

test('17. editor de conteúdo: envio de imagem confere o tipo do arquivo', async () => {
  const admin = await entrarComoAdmin();

  const ok = await admin('POST', '/api/conteudo/imagens', { nome: 'Foto de Teste.png', dados: PNG });
  assert.strictEqual(ok.status, 201);
  imagensEnviadas.push(ok.dados.caminho);
  assert.match(ok.dados.caminho, /^IMG\/ENVIADAS\/\d+-foto_de_teste\.png$/);
  assert.strictEqual((await admin('GET', '/' + ok.dados.caminho)).status, 200);

  // Um arquivo de texto com nome de imagem é recusado.
  const falso = 'data:image/png;base64,' + Buffer.from('<?php echo 1; ?>').toString('base64');
  assert.strictEqual((await admin('POST', '/api/conteudo/imagens', { nome: 'x.png', dados: falso })).status, 400);
});
