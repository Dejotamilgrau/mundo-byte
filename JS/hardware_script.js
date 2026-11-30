// ============================================================
// hardware_script.js - explorador interativo da página "Visão do computador"
// Chamado no final do HARDWARE/hardware.php, depois do hardware_textos.js.
// Fica no final do HTML para que os elementos da página já existam
// quando o script rodar.
// ============================================================

// O bloco { } evita que as variáveis daqui entrem em conflito com
// variáveis de outros scripts.
{

// ------------------------------------------------------------
// Imagens
// Caminho de cada imagem, a partir da pasta HARDWARE (por isso o "../").
// Se trocar uma imagem por outra de tamanho diferente, é preciso mudar
// o w e o h da cena e refazer as coordenadas das áreas.
// ------------------------------------------------------------
const PASTA = "../IMG/INTERATIVO/";
const IMG = {
  pc:       PASTA + "pc.png",        // computador por fora
  gabinete: PASTA + "gabinete.png",  // gabinete aberto
  placa:    PASTA + "placa.png",     // diagrama da placa-mãe (do manual)
  cooler:   PASTA + "cooler.png",
  cpu:      PASTA + "cpu.png",
  ram:      PASTA + "ram.png",
  gpu:      PASTA + "gpu.png",
  hd:       PASTA + "hd.png"
};

// ------------------------------------------------------------
// Cenas
//
// Cada cena tem:
//   title = nome da cena (aparece no caminho acima da imagem)
//   img   = chave da imagem no objeto IMG
//   w, h  = largura e altura da imagem, em pixels
//   about = (opcional) id da peça cuja ficha aparece no painel
//   parts = áreas clicáveis da imagem
//
// Cada área tem:
//   id = id da peça (o mesmo usado no hardware_textos.js)
//   t  = tipo: "i" = só mostra a explicação, "g" = abre outra cena
//   e um formato:
//   r  = retângulo: [x, y, largura, altura]
//   c  = círculo: [x do centro, y do centro, raio]
//   p  = polígono: "x,y x,y x,y ..."
//   go = (só no tipo "g") cena que será aberta
//
// Um mesmo id pode ter várias áreas (ex.: as duas ventoinhas da placa
// de vídeo). Elas acendem juntas e aparecem uma vez só na lista.
//
// A ordem importa: as primeiras áreas ficam por baixo. Por isso as
// peças grandes vêm primeiro e as menores ficam por cima.
//
// As coordenadas podem ser conferidas em qualquer editor de imagem
// (Paint, Photopea), que mostra a posição do cursor em pixels.
// ------------------------------------------------------------
const SCENES = {

  // Computador visto por fora
  ext: { title: "Computador", img: "pc", w: 938, h: 600, parts: [
    { id:"monitor",  t:"i", r:[35,38,585,340] },
    { id:"gabinete", t:"g", r:[590,68,312,397], go:"int" },
    { id:"teclado",  t:"i", p:"118,500 590,475 658,520 150,563" },
    { id:"mouse",    t:"i", r:[678,480,115,62] }
  ]},

  // Gabinete aberto
  int: { title: "Gabinete aberto", img: "gabinete", w: 1400, h: 1120, about: "gabinete", parts: [
    { id:"placamae",   t:"g", r:[300,45,800,985], go:"placa" },  // placa inteira, por baixo das outras
    { id:"io",         t:"i", r:[80,55,300,535] },
    { id:"cpu",        t:"g", r:[480,15,355,455], go:"cooler" },
    { id:"ram",        t:"g", r:[876,48,152,540], go:"ram" },
    { id:"psu",        t:"i", r:[1210,200,190,458] },
    { id:"slotspcie",  t:"i", r:[398,836,384,144] },  // slots PCI abaixo da placa de vídeo
    { id:"gpu",        t:"g", r:[80,598,880,240], go:"gpu" },
    { id:"fan",        t:"i", r:[25,945,320,175] },
    { id:"hd",         t:"g", r:[1170,878,230,242], go:"hd" }
  ]},

  // Diagrama da placa-mãe
  placa: { title: "Placa-mãe", img: "placa", w: 650, h: 900, about: "placamae", parts: [
    { id:"io",        t:"i", r:[10,25,95,415] },      // todas as portas traseiras juntas
    { id:"soquete",   t:"i", r:[195,55,215,250] },
    { id:"slotsram",  t:"i", r:[460,30,110,415] },
    { id:"atx",       t:"i", r:[590,85,40,175] },
    { id:"slotspcie", t:"i", r:[122,450,300,30] },    // PCIe x16
    { id:"slotspcie", t:"i", r:[122,505,60,25] },     // PCIe x1
    { id:"slotspcie", t:"i", r:[122,560,60,25] },
    { id:"slotspcie", t:"i", r:[118,615,250,202] },   // os 4 slots PCI
    { id:"bateria",   t:"i", c:[318,550,30] },
    { id:"chipset",   t:"i", r:[380,537,135,113] },
    { id:"sata",      t:"i", r:[575,650,40,85] }
  ]},

  // Cooler do processador
  cooler: { title: "Cooler", img: "cooler", w: 892, h: 980, about: "cooler", parts: [
    { id:"dissipador",      t:"i", r:[0,95,892,705] },
    { id:"ventoinhacooler", t:"i", c:[447,445,335] },
    { id:"vercpu",          t:"g", c:[447,445,95], go:"cpuchip" }  // centro: remove o cooler
  ]},

  // Processador
  cpuchip: { title: "Processador", img: "cpu", w: 900, h: 900, about: "cpu", parts: [
    { id:"pinos", t:"i", r:[30,30,840,840] },
    { id:"ihs",   t:"i", r:[208,208,485,485] }
  ]},

  // Pentes de memória RAM
  ram: { title: "Memória RAM", img: "ram", w: 900, h: 682, about: "ram", parts: [
    { id:"chipsram",    t:"i", r:[112,88,694,128] },
    { id:"chipsram",    t:"i", r:[112,428,694,128] },
    { id:"contatosram", t:"i", r:[115,242,690,68] },
    { id:"contatosram", t:"i", r:[115,582,690,68] }
  ]},

  // Placa de vídeo
  gpu: { title: "Placa de vídeo", img: "gpu", w: 900, h: 479, about: "gpu", parts: [
    { id:"dissipadorgpu", t:"i", r:[95,80,770,275] },
    { id:"espelho",       t:"i", r:[30,80,62,370] },
    { id:"contatospcie",  t:"i", r:[235,355,262,35] }
  ]},

  // HD aberto
  hd: { title: "HD", img: "hd", w: 640, h: 900, about: "hd", parts: [
    { id:"prato", t:"i", c:[318,320,265] },
    { id:"braco", t:"i", p:"188,402 250,402 445,650 400,690 340,665" }  // braço com a cabeça de leitura
  ]}
};

// Junta a posição de cada área com o texto da peça (procurado pelo id).
// Se faltar o texto de alguma peça, aparece um aviso no console (F12)
// e a área recebe um texto provisório.
for (const s of Object.values(SCENES)) {
  s.parts = s.parts.map(p => {
    const txt = TEXTOS[p.id];
    if (!txt) console.warn("Falta o texto da peça:", p.id);
    return { name: p.id, text: "(sem texto)", ...txt, ...p };
  });
}

// ------------------------------------------------------------
// Funções e variáveis de apoio
// ------------------------------------------------------------

// Namespace usado para criar elementos SVG
const NS = "http://www.w3.org/2000/svg";

// Atalho para document.getElementById
const $ = id => document.getElementById(id);

const svg = $("svg"), stage = $("stage"), tip = $("tip"), panel = $("panel");

// true quando o sistema do usuário pede menos animação
const reduce = matchMedia("(prefers-reduced-motion: reduce)").matches;

// Troca caracteres especiais (< > & " ') para o texto não ser lido como HTML
const esc = s => String(s).replace(/[&<>"']/g, c => ({"&":"&amp;","<":"&lt;",">":"&gt;","\"":"&quot;","'":"&#39;"}[c]));

// ------------------------------------------------------------
// Estado da página
// ------------------------------------------------------------

// Pilha das cenas visitadas: entrar numa cena adiciona, Voltar remove
let stack = [];

// Parte da imagem visível no momento: [x, y, largura, altura]. Mudar isso faz o zoom
let view = [0,0,1,1];

// true durante uma animação, para evitar cliques repetidos
let busy = false;

// ------------------------------------------------------------
// Cálculos de posição
// ------------------------------------------------------------

// Retângulo que envolve uma área: [x, y, largura, altura]
const bbox = p => {
  if (p.r) return p.r.slice();
  if (p.c) return [p.c[0] - p.c[2], p.c[1] - p.c[2], p.c[2] * 2, p.c[2] * 2];
  const pts = p.p.split(" ").map(s => s.split(",").map(Number));
  const xs = pts.map(a => a[0]), ys = pts.map(a => a[1]);
  return [Math.min(...xs), Math.min(...ys), Math.max(...xs) - Math.min(...xs), Math.max(...ys) - Math.min(...ys)];
};

// Aumenta o retângulo em uma margem (k = proporção), para o zoom não colar na borda
const pad = (b, k) => { const dx = b[2]*k, dy = b[3]*k; return [b[0]-dx, b[1]-dy, b[2]+2*dx, b[3]+2*dy]; };

// Muda a parte visível da imagem
const setView = v => { view = v; svg.setAttribute("viewBox", v.join(" ")); };

// Curva de suavização: começa devagar, acelera e desacelera no final
const ease = t => t < .5 ? 4*t*t*t : 1 - (-2*t+2)**3/2;

// ------------------------------------------------------------
// Zoom animado até "target" em "ms" milissegundos.
// Retorna uma Promise que termina quando a animação acaba.
// ------------------------------------------------------------
function zoomTo(target, ms) {
  return new Promise(done => {
    if (reduce || !ms) { setView(target); return done(); }
    const from = view.slice(), t0 = performance.now();
    const step = now => {
      const k = Math.min(1, (now - t0) / ms), e = ease(k);   // k vai de 0 a 1
      setView(from.map((v, i) => v + (target[i] - v) * e));
      k < 1 ? requestAnimationFrame(step) : done();
    };
    requestAnimationFrame(step);
  });
}

// Esconde (on = true) ou mostra (on = false) a imagem com transição
const fade = on => new Promise(r => { svg.classList.toggle("fade", on); setTimeout(r, reduce ? 0 : 230); });

// ------------------------------------------------------------
// Desenha uma cena: a imagem e as áreas por cima.
// Na tela de detalhe (detail = true), as áreas não são desenhadas.
// ------------------------------------------------------------
function draw(sceneId, detail) {
  const s = SCENES[sceneId];
  svg.innerHTML = "";

  // Ajusta o formato do palco ao da imagem (largura ÷ altura)
  stage.style.setProperty("--ar", s.w / s.h);

  const img = document.createElementNS(NS, "image");
  img.setAttribute("href", IMG[s.img]);
  img.setAttribute("width", s.w); img.setAttribute("height", s.h);
  svg.appendChild(img);

  stage.classList.toggle("hide-hs", !!detail);
  if (detail) return;

  for (const p of s.parts) {
    let el;
    if (p.r) {
      el = document.createElementNS(NS, "rect");
      ["x","y","width","height"].forEach((a, i) => el.setAttribute(a, p.r[i]));
      el.setAttribute("rx", s.w * 0.006);   // cantos arredondados proporcionais à imagem
    } else if (p.c) {
      el = document.createElementNS(NS, "circle");
      ["cx","cy","r"].forEach((a, i) => el.setAttribute(a, p.c[i]));
    } else {
      el = document.createElementNS(NS, "polygon");
      el.setAttribute("points", p.p);
    }
    el.setAttribute("class", "hs " + p.t);
    el.setAttribute("tabindex", "0");        // permite chegar na área com a tecla Tab
    el.setAttribute("role", "button");
    el.setAttribute("aria-label", p.name);   // nome lido pelos leitores de tela
    el.dataset.id = p.id;
    svg.appendChild(el);
  }
}

// Cena atual (topo da pilha)
const cur = () => stack[stack.length - 1];
// Procura uma peça da cena atual pelo id
const partOf = id => SCENES[cur().scene].parts.find(p => p.id === id);

// ------------------------------------------------------------
// Atualiza o caminho (Computador › Gabinete aberto › ...) e o painel
// ------------------------------------------------------------
function render() {
  const c = cur(), s = SCENES[c.scene];
  pecaNoPainel = null;

  $("back").disabled = stack.length < 2;

  // Um nome para cada cena da pilha; a atual fica em negrito
  $("crumbs").innerHTML = stack.map((st, i) => {
    const name = st.detail ? SCENES[st.scene].parts.find(p => p.id === st.detail).detail.title : SCENES[st.scene].title;
    return i === stack.length - 1 ? `<b>${esc(name)}</b>` : `<span>${esc(name)}</span><span aria-hidden="true">›</span>`;
  }).join("");

  if (c.detail) {
    // Detalhe de uma peça: título, texto e ficha
    const p = s.parts.find(x => x.id === c.detail), d = p.detail;
    panel.innerHTML = `<span class="kind g">Componente</span><h2>${esc(d.title)}</h2><p>${esc(d.text)}</p>
      <ul class="facts">${d.facts.map(f => `<li><b>${esc(f[0])}</b><span>${esc(f[1])}</span></li>`).join("")}</ul>`;
  } else {
    painelCena();
  }
}

// Painel da cena normal: ficha da peça principal (se houver) ou o nome da cena
function painelCena() {
  const s = SCENES[cur().scene];
  const a = s.about && TEXTOS[s.about] && TEXTOS[s.about].detail;
  const ficha = a ? `<span class="kind g">Componente</span><h2>${esc(a.title)}</h2><p>${esc(a.text)}</p>
    <ul class="facts">${a.facts.map(f => `<li><b>${esc(f[0])}</b><span>${esc(f[1])}</span></li>`).join("")}</ul>` : `<h2>${esc(s.title)}</h2>`;
  panel.innerHTML = `${ficha}<p class="info">Passe o mouse sobre uma peça.</p>`;
}

// Painel de uma peça sob o mouse: nome como título e a explicação dela
function painelPeca(p) {
  const etiqueta = p.t === "g" ? `<span class="kind g">Clique para abrir</span>` : `<span class="kind i">Peça</span>`;
  panel.innerHTML = `${etiqueta}<h2>${esc(p.name)}</h2><p class="info">${esc(p.text)}</p>`;
}

// ------------------------------------------------------------
// Destaca uma peça na imagem e mostra ela no painel (on = false volta ao painel da cena)
// ------------------------------------------------------------
let pecaNoPainel = null;   // evita redesenhar o painel a cada movimento do mouse
function highlight(id, on) {
  svg.querySelectorAll(".hs").forEach(e => e.classList.toggle("on", on && e.dataset.id === id));
  const p = on ? partOf(id) : null;
  if (cur().detail || (p ? p.id : null) === pecaNoPainel) return;
  pecaNoPainel = p ? p.id : null;
  if (p) painelPeca(p); else painelCena();
}

// ------------------------------------------------------------
// Caixa de dica: mostra o texto da peça perto da posição (x, y)
// ------------------------------------------------------------
function showTip(p, x, y) {
  tip.innerHTML = `<strong>${esc(p.name)}</strong>${esc(p.text)}${p.t === "g" ? `<em>Clique para abrir →</em>` : ""}`;

  const W = stage.clientWidth, H = stage.clientHeight, tw = tip.offsetWidth, th = tip.offsetHeight;
  // Posição padrão: abaixo e à direita do cursor
  let left = x + 16, top = y + 16;
  // Se passar da borda direita ou de baixo, vai para o outro lado do cursor
  if (left + tw > W - 8) left = x - tw - 16;
  if (top + th > H - 8) top = y - th - 16;
  tip.style.left = Math.max(8, left) + "px"; tip.style.top = Math.max(8, top) + "px";
  tip.classList.add("vis");
}
const hideTip = () => tip.classList.remove("vis");

// Posição do mouse em relação ao palco
const local = e => { const r = stage.getBoundingClientRect(); return [e.clientX - r.left, e.clientY - r.top]; };
// Centro de uma área em relação ao palco (usado quando não há mouse, como no Tab)
const centerOf = el => { const r = el.getBoundingClientRect(), s = stage.getBoundingClientRect(); return [r.left - s.left + r.width/2, r.top - s.top + r.height/2]; };

// ------------------------------------------------------------
// Abre uma peça do tipo "g": dá zoom nela e troca de cena
// ------------------------------------------------------------
async function open(p) {
  if (busy || p.t !== "g") return;
  busy = true; hideTip(); highlight(null, false);

  const c = cur(), target = pad(bbox(p), .08);

  await zoomTo(target, 750);

  if (p.go) {
    // Troca para outra cena
    await fade(true);
    stack.push({ scene: p.go, from: target });
    const n = SCENES[p.go];
    draw(p.go);
    // Começa um pouco afastado e aproxima, dando a impressão de entrar na peça
    setView([n.w*-.04, n.h*-.04, n.w*1.08, n.h*1.08]);
    render();
    await fade(false);
    await zoomTo([0, 0, n.w, n.h], 450);
  } else {
    // Sem cena nova: fica no zoom e mostra a ficha da peça
    stack.push({ scene: c.scene, detail: p.id, from: target });
    draw(c.scene, true); render();
  }
  busy = false;
}

// ------------------------------------------------------------
// Voltar: faz o caminho inverso do open()
// ------------------------------------------------------------
async function back() {
  if (busy || stack.length < 2) return;
  busy = true; hideTip();

  const leaving = stack.pop(), c = cur(), s = SCENES[c.scene];

  if (leaving.detail) {
    draw(c.scene); render();
    await zoomTo([0, 0, s.w, s.h], 600);
  } else {
    await fade(true);
    draw(c.scene); render();
    // Começa com zoom na peça de onde saiu e afasta até a imagem inteira
    const part = s.parts.find(p => p.go === leaving.scene);
    setView(pad(bbox(part), .08));
    await fade(false);
    await zoomTo([0, 0, s.w, s.h], 650);
  }
  busy = false;
}

// ============================================================
// Eventos
// ============================================================

// Mouse sobre uma área: destaca e mostra a dica
svg.addEventListener("mousemove", e => {
  const el = e.target.closest(".hs"); if (!el || busy) return;
  const p = partOf(el.dataset.id); highlight(p.id, true);
  const [x, y] = local(e); showTip(p, x, y);
});

// Mouse saiu de uma área sem entrar em outra: apaga o destaque
svg.addEventListener("mouseout", e => {
  if (e.target.closest(".hs") && !e.relatedTarget?.closest?.(".hs")) { hideTip(); highlight(null, false); }
});

// Clique numa área: abre a peça
svg.addEventListener("click", e => {
  const el = e.target.closest(".hs"); if (!el) return;
  open(partOf(el.dataset.id));
});

// Teclado: Tab chega na área e mostra a dica, Enter ou Espaço abre
svg.addEventListener("focusin", e => {
  const el = e.target.closest(".hs"); if (!el) return;
  const p = partOf(el.dataset.id); highlight(p.id, true); const [x, y] = centerOf(el); showTip(p, x, y);
});
svg.addEventListener("focusout", () => { hideTip(); highlight(null, false); });
svg.addEventListener("keydown", e => {
  const el = e.target.closest(".hs");
  if (el && (e.key === "Enter" || e.key === " ")) { e.preventDefault(); open(partOf(el.dataset.id)); }
});

// Botão Voltar, tecla Esc e Backspace (fora de campos de texto)
$("back").addEventListener("click", back);
document.addEventListener("keydown", e => { if (e.key === "Escape" || e.key === "Backspace" && e.target === document.body) back(); });

// Caixa "Mostrar áreas"
$("showAreas").addEventListener("change", e => stage.classList.toggle("show", e.target.checked));

// ============================================================
// Início: abre a primeira cena (computador por fora)
// ============================================================
stack = [{ scene: "ext" }];
draw("ext"); setView([0, 0, SCENES.ext.w, SCENES.ext.h]); render();
}
