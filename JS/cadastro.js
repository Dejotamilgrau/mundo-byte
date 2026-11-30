// =====================================================================
// JS/cadastro.js — Liga o formulário de cadastro ao backend (responsável: Matheus)
// Chama a rota POST /api/cadastro, feita pelo Rafael.
// =====================================================================

const formCadastro = document.getElementById('formulario-login'); // o id veio do estilo do login
const mensagemCadastro = document.getElementById('mensagem');

atualizarMenu();

formCadastro.addEventListener('submit', async (evento) => {
  evento.preventDefault();

  const senha = formCadastro.senha.value;
  const confirmarSenha = formCadastro['confirmar-senha'].value;

  // Conferência rápida no navegador para avisar antes de enviar.
  // O servidor confere de novo, porque o navegador pode ser burlado.
  if (senha !== confirmarSenha) {
    mostrarMensagem(mensagemCadastro, 'As senhas não conferem.', 'erro');
    return;
  }

  const botao = formCadastro.querySelector('button[type="submit"]');
  botao.disabled = true;

  const resposta = await api('POST', '/api/cadastro', {
    nome: formCadastro.nome.value,
    email: formCadastro.email.value,
    senha,
    confirmarSenha,
    tipoConta: formCadastro['tipo-conta'].value // "usuario" ou "administrador"
  });

  botao.disabled = false;

  if (!resposta.ok) {
    mostrarMensagem(mensagemCadastro, resposta.dados.erro || 'Não foi possível criar a conta.', 'erro');
    return;
  }

  mostrarMensagem(mensagemCadastro, resposta.dados.mensagem + ' Redirecionando para o login...', 'sucesso');
  formCadastro.reset();
  setTimeout(() => { window.location.href = 'login.php'; }, 2500);
});
