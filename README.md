# Mundo Byte

Site sobre montagem e manutenção de computadores, feito pela turma **TINF4V** (4º ano do Curso Técnico em Informática Integrado de 2026) do **Instituto Federal Sul-rio-grandense (IFSul), câmpus Camaquã**, na disciplina de Tópicos Especiais.

O objetivo é reunir os problemas, diagnósticos e soluções que a turma encontrou nas aulas práticas do laboratório de montagem e manutenção, para ajudar as próximas turmas e qualquer pessoa que precise resolver problemas comuns de computador.

Nesta etapa do projeto foi desenvolvido o **backend**: um servidor em Node.js que se conecta ao banco de dados, faz o **login** dos usuários, separa **usuários comuns e administradores** e permite ao administrador **cadastrar, consultar, editar e excluir** as páginas que aparecem na pesquisa do site.

## Conteúdo do site

- **Home** – apresentação do site e **pesquisa de problemas** (agora busca de verdade no banco de dados, com filtros por categoria e botões Voltar/Avançar).
- **Visão do computador** – explorador interativo: ao passar o mouse sobre uma peça aparece a explicação dela, e as áreas destacadas abrem com um clique (gabinete → placa-mãe, processador, memória RAM, placa de vídeo e HD).
- **Problemas de hardware** – menu com os problemas de hardware (fonte defeituosa, computador não liga, tela etc.) e a página de problemas comuns em computadores antigos.
- **Problemas de software** – tutoriais e soluções para Windows e Linux (pen drive de boot, sistema corrompido, drivers, som, disco cheio etc.).
- **Sobre nós** – quem somos, missão e visão da turma.
- **Entrar** e **Cadastro** – login e criação de conta. No cadastro dá para escolher entre conta de usuário ou de administrador; a de administrador fica **pendente** até ser aprovada por um administrador.
- **Admin** (só para administradores) – gerenciamento das páginas da pesquisa, do **conteúdo das páginas** (editar textos e criar páginas novas) e das contas.

## Tecnologias

| Parte | Tecnologia | Para que serve |
|---|---|---|
| Frontend | HTML5, CSS3, JavaScript | Páginas do site (já existiam) e comunicação com o backend (`fetch`) |
| Backend | Node.js + Express | Servidor que recebe as requisições e responde em JSON |
| Banco de dados | MariaDB (MySQL) via XAMPP | Guarda as contas (`login`) e o catálogo de páginas (`paginas`) |
| Conexão com o banco | `mysql2` | Biblioteca que executa as consultas SQL a partir do Node |
| Senhas | `bcrypt` | Guarda as senhas como *hash* (código irreversível) |
| Login | `express-session` | Lembra quem fez login por meio de um cookie |
| Testes | `node:test` (já vem com o Node) | Testes automáticos da API |

> **Por que MariaDB e não PostgreSQL?** O banco que a equipe já tinha (`mundobyte.sql`, exportado do phpMyAdmin) é MariaDB, e o arquivo `SQL/conexao.php` também usava MySQL. Manter o banco existente evitou uma migração desnecessária.

## Estrutura de pastas

```
mundo-byte/
├── HTML/          # Home, Sobre nós, login, cadastro e admin.php (área administrativa)
├── HARDWARE/      # Visão do computador, menu de problemas de hardware e uma página por problema
├── SOFTWARE/      # Páginas de problemas e tutoriais de software
├── CSS/           # Folhas de estilo (admin_estilo.css é nova)
├── IMG/           # Imagens, logos e ícones
├── JS/            # NOVO: JavaScript que liga as páginas ao backend
│   ├── api.js         # função api() usada por todas as páginas + menu Entrar/Sair/Admin
│   ├── pesquisa.js    # pesquisa da Home
│   ├── login.js       # formulário de login
│   ├── cadastro.js    # formulário de cadastro
│   ├── admin.js       # área administrativa
│   ├── admin_conteudo.js   # seção "Conteúdo das páginas" da área Admin
│   ├── editor.js      # editor de texto das páginas (só aparece para administradores)
│   ├── hardware_script.js  # explorador interativo da Visão do computador
│   └── hardware_textos.js  # textos das peças do explorador
├── SQL/           # arquivos antigos da conexão em PHP (não são mais usados)
├── backend/       # NOVO: servidor Node.js
│   ├── server.js          # inicia o servidor, a sessão, as rotas e entrega o site
│   ├── config/db.js       # conexão com o banco
│   ├── middlewares/       # autenticacao.js: exigirLogin e exigirAdmin
│   ├── routes/            # quais endereços (URLs) chamam quais funções
│   ├── controllers/       # o que cada rota faz (login, CRUD de páginas, contas e editor de conteúdo)
│   ├── scripts/           # criarAdmin.js: cria o primeiro administrador
│   ├── sql/               # ajustes.sql e backup do banco original
│   ├── tests/             # testes automáticos
│   ├── historico/         # versões anteriores das páginas editadas (criada sozinha, fica fora do Git)
│   ├── .env.example       # modelo das configurações (copiar para .env)
│   └── package.json       # dependências e comandos (npm start, npm test...)
├── docs/          # registro do desenvolvimento, testes e prints
├── DIVISAO_EQUIPE.md
└── README.md
```

## Como instalar e executar

### 1. Programas necessários

- **Node.js** versão 20.6 ou mais nova (LTS): <https://nodejs.org>
- **XAMPP** (traz o MariaDB e o phpMyAdmin): <https://www.apachefriends.org>

### 2. Banco de dados

1. Abra o **XAMPP Control Panel** e clique em **Start** no **MySQL**.
2. Abra o phpMyAdmin (<http://localhost/phpmyadmin>, precisa do Apache ligado também) e crie um banco chamado **`mundobyte`** (agrupamento `utf8mb4_general_ci`).
3. Na aba **Importar**, importe o arquivo `backend/sql/backup/mundobyte_original.sql`.
4. Ainda em **Importar**, importe `backend/sql/ajustes.sql`. Ele **não apaga nada**: só acrescenta a coluna `status` e três páginas que faltavam.

Pelo terminal, o mesmo pode ser feito assim:

```powershell
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE mundobyte CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"
cmd /c "C:\xampp\mysql\bin\mysql.exe -u root mundobyte < backend\sql\backup\mundobyte_original.sql"
cmd /c "C:\xampp\mysql\bin\mysql.exe -u root mundobyte < backend\sql\ajustes.sql"
```

No Linux (XAMPP em `/opt/lampp`, ligado com `sudo /opt/lampp/lampp start`):

```bash
/opt/lampp/bin/mysql -u root -e "CREATE DATABASE mundobyte CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"
/opt/lampp/bin/mysql -u root mundobyte < backend/sql/backup/mundobyte_original.sql
/opt/lampp/bin/mysql -u root mundobyte < backend/sql/ajustes.sql
```

### 3. Backend

Dentro da pasta `backend`:

```powershell
cd backend
npm install
copy .env.example .env
```

No Linux, troque `copy` por `cp`.

Abra o `.env` e troque `SESSAO_SEGREDO` por um texto longo e aleatório (o próprio arquivo mostra um comando que gera um). Se o seu MariaDB tiver senha, preencha `DB_SENHA`.

### 4. Criar o primeiro administrador

```powershell
npm run criar-admin
```

O script pergunta nome, e-mail e senha (a senha não aparece enquanto você digita). Nenhuma senha de administrador fica escrita no código.

### 5. Iniciar o servidor

```powershell
npm start
```

Se aparecer `Banco de dados conectado` e `Servidor rodando em http://localhost:3000`, abra **<http://localhost:3000>** no navegador.

> Atenção: abrir os arquivos com dois cliques (`file://`) não funciona mais para login e pesquisa, porque eles precisam do servidor.

### 6. Rodar os testes

Com o MariaDB ligado, dentro de `backend`:

```powershell
npm test
```

São 17 testes automáticos (login, permissões, CRUD, pesquisa, editor de conteúdo, segurança). Eles criam contas e uma página temporárias e apagam tudo no final. Detalhes em [docs/TESTES.md](docs/TESTES.md).

## Rotas da API

| Método | Rota | Quem pode | O que faz |
|---|---|---|---|
| POST | `/api/cadastro` | todos | Cria uma conta |
| POST | `/api/login` | todos | Faz login |
| POST | `/api/logout` | todos | Sai da conta |
| GET | `/api/eu` | todos | Diz quem está logado |
| GET | `/api/paginas` | todos | Pesquisa páginas (`?busca=&tipo=&pagina=&limite=`) |
| GET | `/api/paginas/:id` | todos | Mostra uma página |
| POST | `/api/paginas` | administrador | Cadastra uma página |
| PUT | `/api/paginas/:id` | administrador | Edita uma página |
| DELETE | `/api/paginas/:id` | administrador | Remove uma página da pesquisa |
| GET | `/api/usuarios` | administrador | Lista as contas |
| PUT | `/api/usuarios/:id/aprovar` | administrador | Aprova um pedido de administrador |
| DELETE | `/api/usuarios/:id` | administrador | Exclui uma conta |
| GET | `/api/conteudo/paginas` | administrador | Lista as páginas que podem ser editadas |
| POST | `/api/conteudo/paginas` | administrador | Cria uma página nova (arquivo, menu da seção e pesquisa) |
| PUT | `/api/conteudo` | administrador | Salva o novo conteúdo de uma página |
| GET | `/api/conteudo/versoes?url=` | administrador | Lista as versões anteriores de uma página |
| POST | `/api/conteudo/restaurar` | administrador | Volta uma página para uma versão anterior |
| POST | `/api/conteudo/imagens` | administrador | Envia uma imagem (PNG, JPG, GIF ou WEBP, até 2 MB) |

## Editor de conteúdo das páginas

Além do catálogo da pesquisa, o administrador pode mudar o **texto das páginas** e **criar páginas novas** pelo próprio site.

- **Editar:** com uma conta de administrador, abra qualquer página de Software, de Hardware ou o "Sobre nós" e clique em **Editar esta página** (barra no canto da tela). O conteúdo fica editável como num editor de texto, com botões de negrito, título, lista, link e imagem. O cabeçalho, o menu e o rodapé não mudam.
- **Versões anteriores:** antes de cada salvamento, a versão atual vai para `backend/historico/` (até 20 por página). Pelo botão **Versões anteriores** dá para voltar a qualquer uma delas.
- **Criar página:** na área Admin, seção **Conteúdo das páginas**. A página nova sai com o mesmo cabeçalho e rodapé do site e pode entrar automaticamente no menu da seção e na pesquisa.
- **Segurança:** o servidor passa o HTML recebido por uma lista branca (biblioteca `sanitize-html`). Ficam só tags de texto; `<script>`, `onclick`, `style` e links `javascript:` são removidos. Imagens têm o tipo conferido pelos primeiros bytes do arquivo.
- **Não editáveis:** a Visão do computador (montada pelo JavaScript), a Home, o login, o cadastro e a própria área Admin.

> Quem já tinha rodado `npm install` precisa rodar de novo, por causa da biblioteca nova (`sanitize-html`).

## Segurança (nível básico)

- Senhas guardadas com **bcrypt** (nunca em texto puro).
- Credenciais do banco e segredo da sessão no **`.env`**, que está no `.gitignore`.
- Consultas **parametrizadas** (`?`) contra SQL Injection.
- **Validação** de todos os dados no servidor.
- Rotas de administrador protegidas por **middlewares** (401 sem login, 403 sem permissão).
- Cookie de sessão `httpOnly` e `sameSite`.
- A pasta `backend` (com o `.env`) **não é entregue** ao navegador.
- O conteúdo salvo pelo editor passa por uma **lista branca de HTML** (sem scripts nem eventos), e a versão anterior fica guardada.

## Autores

Alunos da turma TINF4V de 2026 – IFSul câmpus Camaquã.
Instagram: [@tinf4ve](https://www.instagram.com/tinf4ve)

Divisão do trabalho de backend: veja [DIVISAO_EQUIPE.md](DIVISAO_EQUIPE.md).
