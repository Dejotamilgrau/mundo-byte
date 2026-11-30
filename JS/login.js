// =====================================================================
// JS/login.js — Liga o formulário de login ao backend (responsável: Matheus)
// Chama a rota POST /api/login, feita pelo Rafael.
// =====================================================================

const formLogin = document.getElementById('formulario-login');
const mensagemLogin = document.getElementById('mensagem');

// Se a pessoa já estiver logada, avisa em vez de pedir login de novo.
atualizarMenu().then((usuario) => {
  if (usuario) {
    mostrarMensagem(mensagemLogin, `Você já está conectado como ${usuario.nome}. Use "Sair" no menu para trocar de conta.`, 'sucesso');
  }
});

formLogin.addEventListener('submit', async (evento) => {
  // Impede o envio "tradicional" do formulário (que recarregaria a página).
  evento.preventDefault();

  const botao = formLogin.querySelector('button[type="submit"]');
  botao.disabled = true; // evita cliques repetidos enquanto espera a resposta

  const resposta = await api('POST', '/api/login', {
    email: formLogin.email.value,
    senha: formLogin.senha.value,
    lembrar: formLogin.lembrar.checked
  });

  botao.disabled = false;

  if (!resposta.ok) {
    mostrarMensagem(mensagemLogin, resposta.dados.erro || 'Não foi possível entrar.', 'erro');
    formLogin.senha.value = '';
    return;
  }

  mostrarMensagem(mensagemLogin, resposta.dados.mensagem, 'sucesso');
  // Administrador vai para a área administrativa; usuário comum, para a Home.
  const destino = resposta.dados.usuario.admin ? 'admin.php' : 'index.php';
  setTimeout(() => { window.location.href = destino; }, 800);
});
