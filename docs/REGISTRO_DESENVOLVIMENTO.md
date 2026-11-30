# Registro do desenvolvimento (base para o relatório técnico)

Este arquivo registra, na ordem em que aconteceram, as decisões, alterações, problemas e testes do backend. Ele serve de fonte para o relatório: nada aqui foi inventado.

## 29/11/2026 – Análise inicial

**Situação encontrada**
- Frontend com 40 páginas em `.php`, mas **sem código PHP**: são HTML + CSS puros. O único PHP era `SQL/conexao.php` (conexão MySQL com `root` sem senha).
- Formulários de login e cadastro com `action="#"` (não enviavam nada). Pesquisa da Home com resultados fixos ("Resultado 1...5").
- Banco `mundobyte.sql` exportado do phpMyAdmin (**MariaDB 10.11**): tabela `login` vazia e tabela `paginas` com 31 registros.
- `SQL/funcoes_sql.php` contém uma anotação da equipe e uma sequência de caracteres que parece um token colado por engano (deixada como está e avisada à equipe).

**Problemas identificados**
1. Banco é MariaDB, não PostgreSQL.
2. Falta coluna para a conta de administrador "pendente" prometida no cadastro.
3. Enum com `'usuário'` (acento) × formulário com `usuario`.
4. Filtro `sistemaOperacional` na Home não existe na coluna `tipo` (`hardware`, `software`, `tutorial`, `indice`).
5. Três páginas sem registro na tabela `paginas`.
6. Express não reconhece `.php` como HTML.
7. Card "Menu de boot não aparece" com link `#` (página inexistente).

## Decisões técnicas

| Decisão | Motivo |
|---|---|
| Manter **MariaDB** com `mysql2` (aprovado pela equipe) | O banco, o dump e o phpMyAdmin já eram MariaDB; migrar seria trabalho sem ganho |
| **Sessão** (`express-session`) em vez de token (JWT) | O navegador envia o cookie sozinho; mais simples de explicar e usar no frontend |
| `node --env-file=.env` em vez da biblioteca `dotenv` | Recurso nativo do Node ≥ 20.6, uma dependência a menos |
| `node:test` para os testes | Já vem com o Node, sem instalar nada |
| Servir o frontend pelo próprio Express | Mesmo endereço para site e API: sem configuração de CORS e o cookie funciona direto |
| Entregar `.php` com `Content-Type: text/html` | Evita renomear 40 arquivos e mexer em todos os links |
| Servir só as pastas do site (HTML, HARDWARE, SOFTWARE, CSS, IMG, JS) | A pasta `backend` (com o `.env`) nunca chega ao navegador |
| Não alterar o enum `tipo_conta`; traduzir no backend | Evita alteração estrutural desnecessária |
| Conta de admin criada pelo site nasce **pendente**; o primeiro admin é criado por script de terminal | Cumpre o que o formulário já dizia e não deixa senha no código |
| Excluir página = tirar do catálogo, sem apagar o arquivo | Operação reversível; os arquivos são o conteúdo da turma |
| Validar se o arquivo da página existe | Impede links quebrados e links maliciosos (`javascript:`) |

## Alterações no banco

- Backup do original: `backend/sql/backup/mundobyte_original.sql` (cópia exata do dump recebido).
- Banco importado no MariaDB do XAMPP (o banco `mundobyte` ainda não existia na máquina).
- `backend/sql/ajustes.sql` (executado e testado duas vezes seguidas sem erro nem duplicação):
  - `ALTER TABLE login ADD COLUMN status ENUM('ativo','pendente') NOT NULL DEFAULT 'ativo'`;
  - `INSERT` de 3 páginas: `aplicativos_padrao`, `arquivos_bloqueados`, `atalhos_area_trabalho` (31 → 34 registros).
- Nenhuma tabela, coluna ou registro foi apagado.

## Alterações no frontend

- `HTML/login.php` e `HTML/cadastro.php`: um parágrafo `#mensagem` e a inclusão dos scripts.
- `HTML/index.php`: filtro "Sistema operacional" trocado por "Tutoriais" (valor `tutorial`, que existe no banco); lista de resultados fixa trocada por "Carregando..."; botões Voltar/Avançar sem link interno.
- `CSS/login_estilo.css` e `CSS/index_estilo.css`: estilos acrescentados no final (mensagens e botões), sem mudar os existentes.
- Novos: `HTML/admin.php`, `CSS/admin_estilo.css`, pasta `JS/`.
- O visual do site foi preservado (mesmo cabeçalho, rodapé, cores e fontes).

## Problemas encontrados durante o desenvolvimento e soluções

| Problema | Solução |
|---|---|
| Node.js não instalado na máquina | Instalado pela equipe (Node v26.13.1) |
| npm avisou que o script de instalação do `bcrypt` não foi executado | O `bcrypt` 6 já traz versões pré-compiladas; testado com `hash` + `compare` e funcionou |
| Teste 9 falhou: editar id inexistente respondia 409 | Ordem das verificações corrigida em `atualizar` (404 primeiro) |
| No `admin.js`, `formPagina.id` devolvia o atributo `id` do formulário, e não o campo escondido chamado `id` | Campo renomeado para `paginaId` |
| `confirm()` não aparece no navegador automatizado | Confirmação simulada nos testes automatizados; precisa de conferência manual |

## Testes

Ver [TESTES.md](TESTES.md): 13 testes automáticos (todos passaram) e testes manuais no navegador com 18 prints.

## Itens que dependem da equipe

- Prints que precisam ser feitos manualmente: estrutura do backend no editor (VS Code), terminal com `npm start` mostrando "Banco de dados conectado", tabelas no phpMyAdmin, janela de confirmação de exclusão.
- Conferir se a sequência em `SQL/funcoes_sql.php` é uma chave real (se for, revogar).
- Apagar a conta de demonstração `admin.demo@mundobyte.test` antes da entrega (ela existe só no banco local de testes).
