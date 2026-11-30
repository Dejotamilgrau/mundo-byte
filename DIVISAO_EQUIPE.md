# Divisão da equipe – Backend do Mundo Byte

Cinco integrantes, cada um responsável por uma parte do sistema. Os comentários no código indicam o responsável de cada arquivo (ex.: `(responsável: Rafael)`).

> Observação: o código desta etapa foi desenvolvido com apoio de uma ferramenta de IA (Claude). A divisão abaixo indica **pelo que cada integrante responde**: estudar, revisar, conseguir explicar e apresentar a sua parte. Ajustem a lista se a participação real de alguém for diferente.

## Visão geral: como as partes se conectam

```
Navegador (HTML/CSS/JS)  ──fetch──►  Express (server.js)  ──►  rotas  ──►  middlewares  ──►  controllers  ──►  MariaDB
      Matheus                         todos                    Rafael/Gabriel   Rafael          Rafael/Gabriel     Guilherme
```

1. A página (ex.: login) envia os dados com `fetch` para uma rota `/api/...`.
2. O `server.js` encaminha para o arquivo de rotas certo.
3. Se a rota for protegida, os **middlewares** conferem login e permissão.
4. O **controller** valida os dados e consulta o banco pelo **pool** de conexões.
5. A resposta volta em JSON e a página mostra a mensagem.

---

## Leonardo – Documentação e organização geral

**Responsabilidades:** README, organização da documentação, instruções de instalação e roteiro da apresentação.

| Arquivos | O que é |
|---|---|
| `README.md` | O que é o projeto, tecnologias, estrutura de pastas, como instalar, rodar e testar |
| `DIVISAO_EQUIPE.md` | Este arquivo |
| `backend/.env.example` | Modelo das configurações (explica cada variável) |
| `docs/REGISTRO_DESENVOLVIMENTO.md` | Histórico de decisões, problemas e soluções (base do relatório) |

**Como funciona (explicação simples):** o README é o "manual" do projeto. O `.env.example` mostra quais configurações existem sem expor senhas: cada pessoa copia para `.env` e preenche com os dados da própria máquina.

**Sugestão para a apresentação:** apresentar o projeto (objetivo, tecnologias, estrutura de pastas usando o diagrama acima) e mostrar o passo a passo para instalar e iniciar o sistema (`npm install`, `npm run criar-admin`, `npm start`).

---

## Guilherme – Banco de dados

**Responsabilidades:** análise do banco existente, conexão do Node com o MariaDB, correção de inconsistências.

| Arquivos | O que é |
|---|---|
| `backend/config/db.js` | Pool de conexões com o MariaDB (dados vêm do `.env`) e `testarConexao()` |
| `backend/sql/ajustes.sql` | Coluna `status` na tabela `login` + 3 páginas que faltavam em `paginas` |
| `backend/sql/backup/mundobyte_original.sql` | Backup do banco original, sem alterações |

**Funcionalidades:** conexão com o banco; banco importado no MariaDB do XAMPP; ajustes sem apagar dados.

**Problemas encontrados e tratados:**
- O banco é **MariaDB**, não PostgreSQL → foi mantido o banco existente com a biblioteca `mysql2`.
- O cadastro promete conta de administrador "pendente", mas não havia onde guardar isso → coluna `status ('ativo','pendente')`.
- O enum `tipo_conta` usa `'usuário'` (com acento) e o formulário envia `usuario` → tradução feita no backend, sem alterar o enum.
- 3 páginas do site não estavam na tabela `paginas` → incluídas.
- Os filtros da Home usavam `sistemaOperacional`, que não existe na coluna `tipo` → filtro trocado por `tutorial`.

**Sugestão para a apresentação:** mostrar as duas tabelas no phpMyAdmin, explicar cada coluna, mostrar o `ajustes.sql` e explicar por que nada foi apagado (backup + só `ADD COLUMN`/`INSERT`). Explicar o que é um *pool* de conexões.

---

## Rafael – Login e autenticação

**Responsabilidades:** cadastro, login, logout, sessão, níveis de acesso e proteção de rotas.

| Arquivos | O que é |
|---|---|
| `backend/controllers/authController.js` | `cadastrar`, `entrar`, `sair`, `eu` |
| `backend/routes/authRoutes.js` | Liga as URLs às funções acima |
| `backend/middlewares/autenticacao.js` | `exigirLogin` (401) e `exigirAdmin` (403) |
| `backend/scripts/criarAdmin.js` | Cria o primeiro administrador pelo terminal |
| Trecho de `backend/server.js` | Configuração da sessão (`express-session`) |

**Rotas:** `POST /api/cadastro`, `POST /api/login`, `POST /api/logout`, `GET /api/eu`.

**Como funciona:**
- No cadastro, a senha passa pelo `bcrypt.hash` e só o *hash* vai para o banco.
- No login, `bcrypt.compare` confere a senha. Se estiver certa, o id do usuário fica guardado na **sessão** e o navegador recebe um cookie.
- A mensagem de erro é a mesma para "e-mail não existe" e "senha errada", para não revelar quais e-mails estão cadastrados.
- Administrador só é administrador se `tipo_conta = 'administrador'` **e** `status = 'ativo'`.
- O primeiro administrador é criado com `npm run criar-admin`, assim nenhuma senha fica no código.

**Sugestão para a apresentação:** fazer login errado e certo ao vivo; mostrar no phpMyAdmin que a senha salva é um código `$2b$10$...`; explicar a diferença entre **401** (não está logado) e **403** (está logado mas não tem permissão).

---

## Gabriel – CRUD e gerenciamento de conteúdos

**Responsabilidades:** cadastrar, consultar, atualizar e excluir páginas; gerenciamento de contas pelo administrador.

| Arquivos | O que é |
|---|---|
| `backend/controllers/paginasController.js` | `listar` (com busca, filtro e paginação), `obter`, `criar`, `atualizar`, `excluir` |
| `backend/routes/paginasRoutes.js` | Rotas de páginas (leitura pública; escrita só administrador) |
| `backend/controllers/usuariosController.js` | `listar`, `aprovar`, `excluir` contas |
| `backend/routes/usuariosRoutes.js` | Rotas de contas (todas só administrador) |

**Rotas:** `GET/POST /api/paginas`, `GET/PUT/DELETE /api/paginas/:id`, `GET /api/usuarios`, `PUT /api/usuarios/:id/aprovar`, `DELETE /api/usuarios/:id`.

**Como funciona:**
- Todas as consultas usam `?` (consultas parametrizadas), o que impede SQL Injection.
- Antes de salvar, os dados são validados: título com tamanho certo, tipo da lista permitida, endereço no formato `PASTA/arquivo.php` e arquivo que **existe** no site (evita links quebrados e links maliciosos como `javascript:`).
- Excluir uma página tira ela da pesquisa, mas não apaga o arquivo.
- O administrador não consegue excluir a própria conta.

**Sugestão para a apresentação:** na área Admin, cadastrar, editar e excluir uma página ao vivo, e mostrar a página aparecendo e sumindo na pesquisa da Home. Explicar o que significa cada letra do CRUD e qual método HTTP corresponde a cada uma (POST, GET, PUT, DELETE).

---

## Matheus – Integração e testes

**Responsabilidades:** ligar o frontend ao backend, testar e documentar os testes.

| Arquivos | O que é |
|---|---|
| `JS/api.js` | Função `api()` com `fetch`, mensagens na tela e menu Entrar/Sair/Admin |
| `JS/login.js`, `JS/cadastro.js` | Formulários de login e cadastro |
| `JS/pesquisa.js` | Pesquisa da Home com filtros e paginação |
| `JS/admin.js` + `HTML/admin.php` + `CSS/admin_estilo.css` | Área administrativa |
| Alterações pequenas em `HTML/index.php`, `login.php`, `cadastro.php`, `CSS/login_estilo.css`, `CSS/index_estilo.css` | Campo de mensagem, inclusão dos scripts, filtros e botões |
| `backend/tests/api.test.js` | 13 testes automáticos |
| `docs/TESTES.md` | Resultado dos testes automáticos e manuais |

**Como funciona:** as páginas continuam iguais visualmente. O JavaScript impede o envio "tradicional" do formulário (`preventDefault`), envia os dados em JSON com `fetch` e mostra a resposta (verde para sucesso, vermelho para erro). Os textos vindos do banco são colocados com `textContent`, nunca `innerHTML`, para evitar injeção de HTML.

**Sugestão para a apresentação:** abrir o DevTools (F12 → aba Rede/Network) e mostrar a requisição do login indo para `/api/login` e a resposta JSON voltando. Rodar `npm test` ao vivo e mostrar os 13 testes passando.

---

## Editor de conteúdo das páginas (acrescentado depois)

**Responsáveis:** Leonardo, Gabriel e Machado.

**O que faz:** deixa o administrador editar o texto das páginas pelo próprio site, criar páginas novas e voltar versões anteriores. O catálogo da pesquisa (CRUD do Gabriel) continua igual: os dois sistemas funcionam juntos.

| Arquivos | O que é |
|---|---|
| `backend/controllers/conteudoController.js` | `listarEditaveis`, `salvar`, `listarVersoes`, `restaurar`, `criarPagina`, `enviarImagem` |
| `backend/routes/conteudoRoutes.js` | Rotas `/api/conteudo/...` (todas só administrador, limite de 3 MB) |
| `JS/editor.js` + `CSS/editor_estilo.css` | Barra "Editar esta página" e modo de edição nas páginas |
| `JS/admin_conteudo.js` + seção nova em `HTML/admin.php` | Lista de páginas editáveis e formulário "Criar página nova" |
| Testes 14 a 17 em `backend/tests/api.test.js` | Permissões, criação, limpeza de código perigoso, versões e imagens |

**Como funciona:**
- O `editor.js` liga o `contenteditable` no `<main>` da página e usa `document.execCommand` para negrito, títulos, listas e links.
- Ao salvar, o navegador envia o HTML do `<main>` (`PUT /api/conteudo`). O servidor passa ele pelo `sanitize-html` (lista branca de tags), copia a versão atual para `backend/historico/` e troca **só** o que está entre `<main>` e `</main>`.
- Uma página nova é criada a partir de um modelo da seção (`sem_internet.php` em Software, `fonte_defeituosa.php` em Hardware), com o mesmo cabeçalho e rodapé. Opcionalmente entra no menu da seção e na tabela `paginas`.
- Imagens enviadas vão para `IMG/ENVIADAS/`. O tipo é conferido pelos primeiros bytes (assinatura do arquivo), e não pelo nome.

**Sugestão para a apresentação:** editar um texto ao vivo, salvar, mostrar a versão anterior em "Versões anteriores" e restaurar. Depois, tentar salvar um `<script>` e mostrar que ele é removido. Explicar por que é usada uma lista branca (o que pode) em vez de uma lista negra (o que não pode).

