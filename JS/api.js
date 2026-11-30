// =====================================================================
// JS/api.js — Comunicação do frontend com o backend (responsável: Matheus)
// ---------------------------------------------------------------------
// Este arquivo é incluído nas páginas que conversam com o servidor:
// index.php (pesquisa), login.php, cadastro.php e admin.php.
//
// Como funciona a comunicação:
//   1. A página chama api('POST', '/api/login', { email, senha }).
//   2. O fetch envia os dados em JSON para o backend (Node/Express).
//   3. O backend responde em JSON, por exemplo { mensagem: '...' } ou
//      { erro: '...' }, junto com um código de status (200, 401, 403...).
//   4. A página mostra a mensagem para o usuário.
// O cookie da sessão vai junto automaticamente, porque o site e a API
// estão no mesmo endereço (http://localhost:3000).
// =====================================================================

async function api(metodo, rota, dados) {
  try {
    const resposta = await fetch(rota, {
      method: metodo,
      headers: dados ? { 'Content-Type': 'application/json' } : {},
      body: dados ? JSON.stringify(dados) : undefined
    });
    const corpo = await resposta.json().catch(() => ({}));
    return { ok: resposta.ok, status: resposta.status, dados: corpo };
  } catch (erro) {
    // Cai aqui quando o servidor está desligado ou a página foi aberta com
    // dois cliques (file://), sem passar pelo servidor.
    return { ok: false, status: 0, dados: { erro: 'Não foi possível falar com o servidor. Ele está ligado?' } };
  }
}

// Mostra uma mensagem de sucesso (verde) ou erro (vermelho) num elemento.
function mostrarMensagem(elemento, texto, tipo) {
  elemento.textContent = texto;
  elemento.className = 'mensagem mensagem-' + tipo;
  elemento.hidden = false;
}

// Ajusta o menu conforme quem está logado: troca "Entrar" por "Sair" e,
// para administradores, acrescenta o link "Admin".
async function atualizarMenu() {
  const resposta = await api('GET', '/api/eu');
  if (!resposta.ok || !resposta.dados.logado) return null;

  const usuario = resposta.dados.usuario;
  const linkEntrar = document.querySelector('#headerNav a[href$="login.php"]');
  if (linkEntrar) {
    linkEntrar.textContent = 'Sair';
    linkEntrar.removeAttribute('aria-current');
    linkEntrar.title = 'Conectado como ' + usuario.nome;
    linkEntrar.addEventListener('click', async (evento) => {
      evento.preventDefault();
      await api('POST', '/api/logout');
      window.location.href = '/HTML/index.php';
    });

    if (usuario.admin && !document.querySelector('#headerNav a[href$="admin.php"]')) {
      const linkAdmin = document.createElement('a');
      linkAdmin.href = '/HTML/admin.php';
      linkAdmin.className = 'navItem';
      linkAdmin.textContent = 'Admin';
      if (location.pathname.endsWith('admin.php')) linkAdmin.setAttribute('aria-current', 'page');
      linkEntrar.before(linkAdmin);
    }
  }
  return usuario;
}
