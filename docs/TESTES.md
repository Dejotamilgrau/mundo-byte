# Testes realizados (responsável: Matheus)

Data dos testes: 29/11/2026. Ambiente: Windows 11, Node.js v26.13.1, MariaDB 10.11.16 (XAMPP), Microsoft Edge.

## 1. Testes automáticos (`npm test`)

Arquivo: `backend/tests/api.test.js`. Saída completa em [resultado_testes.txt](resultado_testes.txt).

| # | Teste | Resultado |
|---|---|---|
| 1 | Servidor inicia e entrega as páginas `.php` como HTML | ✔ passou |
| 2 | `backend/.env`, `backend/server.js` e `SQL/conexao.php` não são acessíveis (404) | ✔ passou |
| 3 | Conexão com o banco de dados | ✔ passou |
| 4 | Cadastro: senhas diferentes, e-mail inválido, senha curta e tipo inválido (400); sucesso (201); e-mail repetido (409); senha salva como hash bcrypt | ✔ passou |
| 5 | Login com senha errada e e-mail inexistente (401); campos vazios (400) | ✔ passou |
| 6 | Sem login: rotas protegidas respondem 401 | ✔ passou |
| 7 | Usuário comum: login OK, consulta OK, criar/editar/excluir página e listar contas bloqueados (403) | ✔ passou |
| 8 | Pedido de administrador fica pendente (403) e passa a valer após aprovação | ✔ passou |
| 9 | Administrador: validações (URL `javascript:`, arquivo inexistente, tipo inválido, URL duplicada) e CRUD completo de páginas | ✔ passou |
| 10 | Administrador exclui contas, mas não a própria; conta excluída não entra mais | ✔ passou |
| 11 | Pesquisa por palavra, filtro por tipo, paginação e tentativa de SQL Injection (`' OR 1=1 --` → 0 resultados) | ✔ passou |
| 12 | Logout encerra a sessão | ✔ passou |
| 13 | JSON malformado (400) e rota inexistente (404) | ✔ passou |

**Total: 13 testes, 13 passaram, 0 falharam.**

Problema encontrado pelos testes: na primeira execução o teste 9 falhou, porque editar uma página com id inexistente respondia **409** (endereço duplicado) em vez de **404**. A ordem das verificações em `paginasController.atualizar` foi corrigida (primeiro confere se a página existe) e o teste passou.

Depois dos testes, o banco foi conferido: nenhuma conta `@teste.local` sobrou e a tabela `paginas` continuou com 34 registros.

## 2. Testes manuais no navegador

Feitos com o servidor rodando em `http://localhost:3000`, usando contas de teste com e-mail `@mundobyte.test`.

| Funcionalidade | Passos | Resultado | Print |
|---|---|---|---|
| Página inicial com dados do banco | Abrir a Home | Lista de páginas carregada do banco, 5 por vez | 01, 02 |
| Pesquisa | Digitar "boot" | 5 resultados relacionados; "Voltar" desativado na 1ª página | 03 |
| Filtro | "boot" + marcar Hardware | "Nenhum problema encontrado" (correto: nenhuma página de hardware fala de boot) | – |
| Login incorreto | Senha errada | Mensagem vermelha "E-mail ou senha incorretos." | 04 |
| Login de administrador | Senha correta | Mensagem verde e redirecionamento para a área Admin; menu mostra "Admin" e "Sair" | 05, 06 |
| Cadastrar página | Preencher formulário e clicar em Cadastrar | "Página cadastrada com sucesso." e a página aparece na tabela | 07, 08, 09 |
| Editar página | Editar → mudar palavras-chave → Salvar | "Página atualizada com sucesso." | 10, 11 |
| Excluir página | Excluir → confirmar | "Página removida do catálogo." e some da tabela | 12 |
| Cadastro de conta | Cadastro como Administrador | Aviso de pendente; "Conta criada!..." e ida para o login | 13, 14 |
| Usuário sem permissão | Entrar com a conta pendente e abrir admin.php | "Seu pedido de conta de administrador ainda está pendente"; API responde 403 | 15, 16 |
| Aprovar conta | Admin → Contas → Aprovar | "Conta de administrador aprovada." | 17 |
| Excluir conta | Admin → Contas → Excluir | "Conta excluída." | – |
| Sem login | Abrir `/api/usuarios` sem estar logado | 401 com mensagem em JSON | 18 |
| Logout | Clicar em "Sair" | Volta para a Home e o menu mostra "Entrar" | – |
| Páginas de conteúdo | Abrir `SOFTWARE/sem_internet.php` | Página exibida normalmente | – |

Os prints estão em [docs/prints](prints/).

### Observações honestas sobre os testes manuais

- No navegador automatizado, a janela de confirmação (`confirm`) das exclusões não aparece e é tratada como "Cancelar". Para testar a exclusão, a confirmação foi simulada como "OK". **Em um navegador normal a janela aparece**; vale conferir isso manualmente antes da apresentação.
- Os prints foram gerados pelo Microsoft Edge em modo automático (headless), com o sistema funcionando de verdade.

## 3. Limitações conhecidas (não são erros, mas ficam registradas)

- O menu só troca "Entrar" por "Sair/Admin" nas páginas Home, Entrar, Cadastro e Admin. Nas páginas de conteúdo (HARDWARE/SOFTWARE) continua aparecendo "Entrar". Para mudar, basta incluir `<script src="../JS/api.js"></script>` e `<script>atualizarMenu()</script>` nessas páginas.
- "Esqueci minha senha" não foi implementado (fora do escopo pedido).
- As sessões ficam na memória do servidor: ao reiniciar o servidor, todos precisam entrar de novo. Para um projeto escolar isso é aceitável.
- O card "Menu de boot não aparece" em `SOFTWARE/problemas_software.php` aponta para `#` porque a página ainda não existe.
