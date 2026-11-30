// ============================================================
// hardware_textos.js - textos das peças da página "Visão do computador"
// Usado pelo hardware_script.js, que procura cada texto pelo id da peça.
//
// Cada peça tem:
//   name   = nome exibido na tela
//   text   = explicação curta (exibida na caixa de dica)
//   detail = ficha exibida no painel, apenas nas peças que abrem uma cena
//     title = título da ficha
//     text  = explicação
//     facts = linhas da ficha: ["item", "descrição"]
// ============================================================

const TEXTOS = {

  // ==========================================================
  // Computador por fora
  // ==========================================================

  monitor: { name: "Monitor", text: "Periférico de saída. Exibe a imagem gerada pela placa de vídeo." },
  teclado: { name: "Teclado", text: "Periférico de entrada. Envia ao computador as letras e os comandos digitados." },
  mouse:   { name: "Mouse", text: "Periférico de entrada. Controla o cursor na tela." },

  gabinete: {
    name: "Gabinete",
    text: "Estrutura que abriga e protege os componentes internos do computador.",
    detail: {
      title: "Gabinete",
      text: "O gabinete fixa e protege os componentes internos e permite a circulação de ar necessária ao resfriamento.",
      facts: [
        ["Função", "Abrigar e proteger os componentes"],
        ["Formatos", "Full Tower, Mid Tower e Mini Tower"],
        ["Painel frontal", "Botão de energia, portas USB e conectores de áudio"]
      ]
    }
  },

  // ==========================================================
  // Gabinete aberto
  // ==========================================================

  placamae: {
    name: "Placa-mãe",
    text: "Placa principal do computador, que interliga todos os componentes.",
    detail: {
      title: "Placa-mãe",
      text: "A placa-mãe conecta o processador, a memória, a placa de vídeo e os dispositivos de armazenamento, permitindo a comunicação entre eles. Também distribui a energia fornecida pela fonte.",
      facts: [
        ["Função", "Interligar e alimentar os componentes"],
        ["Formatos", "ATX, Micro-ATX e Mini-ITX"],
        ["Compatibilidade", "Deve ser compatível com o processador e com a memória RAM"]
      ]
    }
  },

  cpu: {
    name: "Processador + cooler",
    text: "O processador executa as instruções dos programas. O cooler, instalado sobre ele, remove o calor gerado.",
    detail: {
      title: "Processador (CPU)",
      text: "O processador interpreta e executa as instruções de todos os programas e realiza os cálculos necessários ao funcionamento do sistema.",
      facts: [
        ["Função", "Executar as instruções dos programas"],
        ["Desempenho", "Depende do número de núcleos e da frequência (GHz)"],
        ["Fabricantes", "Intel e AMD"]
      ]
    }
  },

  ram: {
    name: "Memória RAM",
    text: "Armazena temporariamente os dados dos programas em execução.",
    detail: {
      title: "Memória RAM",
      text: "A memória RAM guarda os dados dos programas abertos, pois é muito mais rápida que o HD ou o SSD. Seu conteúdo é apagado quando o computador é desligado.",
      facts: [
        ["Tipo", "Memória volátil"],
        ["Capacidade", "8, 16, 32 GB ou mais"],
        ["Gerações", "DDR3, DDR4 e DDR5, incompatíveis entre si"]
      ]
    }
  },

  gpu: {
    name: "Placa de vídeo (GPU)",
    text: "Processa as imagens e os gráficos exibidos no monitor.",
    detail: {
      title: "Placa de vídeo (GPU)",
      text: "A placa de vídeo possui processador e memória próprios, dedicados ao processamento de imagens. É essencial para jogos, edição de vídeo e modelagem 3D.",
      facts: [
        ["Encaixe", "Slot PCI Express x16"],
        ["Memória", "VRAM dedicada"],
        ["Fabricantes", "NVIDIA, AMD e Intel"]
      ]
    }
  },

  hd: {
    name: "HD (disco rígido)",
    text: "Armazena os arquivos de forma permanente, mesmo com o computador desligado.",
    detail: {
      title: "HD (disco rígido)",
      text: "O HD grava os dados magneticamente em discos que giram em alta velocidade. Oferece grande capacidade a baixo custo, mas é mais lento que um SSD.",
      facts: [
        ["Tipo", "Memória não volátil"],
        ["Conexão", "SATA"],
        ["Alternativa", "SSD, mais rápido e sem partes móveis"]
      ]
    }
  },

  io:        { name: "Painel traseiro (I/O)", text: "Portas USB, de rede, de áudio e de vídeo, acessíveis pela parte traseira do gabinete. Fazem a comunicação com os periféricos." },
  psu:       { name: "Fonte de alimentação", text: "Converte a energia da tomada na energia utilizada pelos componentes do computador." },
  slotspcie: { name: "Slots de expansão", text: "Encaixes para placas adicionais, como placas de vídeo, de rede e de som." },
  fan:       { name: "Ventoinha do gabinete", text: "Faz o ar circular dentro do gabinete para evitar o superaquecimento." },

  // ==========================================================
  // Placa-mãe
  // ==========================================================

  soquete:  { name: "Soquete do processador", text: "Encaixe onde o processador é instalado." },
  slotsram: { name: "Slots de memória", text: "Encaixes onde são instalados os módulos de memória RAM." },
  atx:      { name: "Conector de energia", text: "Recebe o cabo principal da fonte, que alimenta a placa-mãe." },
  bateria:  { name: "Bateria", text: "Mantém o relógio e as configurações do computador quando ele está desligado da tomada." },
  chipset:  { name: "Chipset", text: "Gerencia a comunicação entre o processador e os demais componentes da placa." },
  sata:     { name: "Portas SATA", text: "Conectam os dispositivos de armazenamento, como HD e SSD." },

  // ==========================================================
  // Cooler
  // ==========================================================

  cooler: {
    name: "Cooler do processador",
    text: "Remove o calor do processador.",
    detail: {
      title: "Cooler do processador",
      text: "O cooler retira o calor do processador por meio de um dissipador de metal e de uma ventoinha, evitando o superaquecimento.",
      facts: [
        ["Função", "Resfriar o processador"],
        ["Tipos", "A ar ou líquido (water cooler)"],
        ["Instalação", "Sobre o processador, com pasta térmica entre os dois"]
      ]
    }
  },

  dissipador:      { name: "Dissipador", text: "Peça de metal que absorve o calor do processador e o transfere para o ar." },
  ventoinhacooler: { name: "Ventoinha", text: "Sopra ar no dissipador para remover o calor." },
  vercpu:          { name: "Remover o cooler", text: "Sob o cooler fica o processador." },

  // ==========================================================
  // Processador
  // ==========================================================

  ihs:   { name: "Tampa metálica", text: "Protege o chip do processador e transfere o calor para o cooler." },
  pinos: { name: "Contatos", text: "Ligam o processador à placa-mãe e conduzem energia e dados." },

  // ==========================================================
  // Memória RAM
  // ==========================================================

  chipsram:    { name: "Chips de memória", text: "Armazenam os dados. A capacidade do módulo é a soma de todos os chips." },
  contatosram: { name: "Contatos", text: "Encaixam no slot da placa-mãe e conduzem os dados." },

  // ==========================================================
  // Placa de vídeo
  // ==========================================================

  dissipadorgpu: { name: "Sistema de refrigeração", text: "Dissipador e ventoinhas que resfriam o processador gráfico." },
  espelho:       { name: "Saídas de vídeo", text: "Conectores HDMI e DisplayPort, onde o monitor é ligado." },
  contatospcie:  { name: "Contatos PCI Express", text: "Encaixam no slot PCIe x16 da placa-mãe." },

  // ==========================================================
  // HD
  // ==========================================================

  prato: { name: "Disco", text: "Disco magnético onde os dados ficam gravados." },
  braco: { name: "Braço e cabeça de leitura", text: "Movimenta a cabeça de leitura sobre o disco para ler e gravar os dados." }
};
