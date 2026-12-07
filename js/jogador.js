fetch("dados-equipa.json")
  .then((resposta) => resposta.json())
  .then((dados) => {
    // Obter o nome do jogador através do URL
    const parametros = new URLSearchParams(window.location.search);
    const nome = parametros.get("nome");

    // Função para comparar nomes ignorando os acentos
    function normalizarNome(nome) {
      return nome
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .toLowerCase()
        .trim();
    }

    // Procurar o jogador no JSON
    const jogador = dados.jogadores.find(
      (jogador) => normalizarNome(jogador.nome) === normalizarNome(nome),
    );

    // Verificar se o jogador existe
    if (!jogador) {
      document.getElementById("nome-jogador").textContent =
        "Jogador não encontrado";
      return;
    }

    // Apresentar a fotografia
    const imagem = document.getElementById("imagem-jogador");
    imagem.src = jogador.imagem;
    imagem.alt = jogador.nome;

    // Apresentar os dados pessoais
    document.getElementById("nome-jogador").textContent = jogador.nome;

    document.getElementById("numero-jogador").textContent =
      "Camisola n.º " + jogador.numero;

    document.getElementById("posicao-jogador").textContent = jogador.posicao;

    // Obter as estatísticas
    const estatisticas = jogador.estatisticas;

    // Selecionar a área das estatísticas
    const area = document.getElementById("estatisticas-jogador");

    // Lista das estatísticas que queremos apresentar
    const dadosEstatisticas = [
      { nome: "Jogos", valor: estatisticas.jogos },
      { nome: "Pontos", valor: estatisticas.pontos },
      { nome: "Ressaltos", valor: estatisticas.ressaltos },
      { nome: "Assistências", valor: estatisticas.assistencias },
      { nome: "Minutos", valor: estatisticas.minutos },
      { nome: "Roubos de bola", valor: estatisticas.roubosBola },
      {
        nome: "Desarmes de lançamento",
        valor: estatisticas.desarmesLancamento,
      },
      { nome: "Valorização", valor: estatisticas.valorizacao },
    ];

    // Percorrer as estatísticas
    for (let i = 0; i < dadosEstatisticas.length; i++) {
      const estatistica = dadosEstatisticas[i];

      // Criar o cartão
      const cartao = document.createElement("div");

      cartao.className =
        "rounded-lg border border-gray-700 bg-gray-900 p-5 text-center";

      // Criar o valor
      const valor = document.createElement("p");

      valor.className = "text-2xl font-bold text-red-600";

      valor.textContent = estatistica.valor ?? "-";

      // Criar o nome da estatística
      const titulo = document.createElement("p");

      titulo.className = "mt-2 text-sm text-gray-400";

      titulo.textContent = estatistica.nome;

      // Adicionar os elementos ao cartão
      cartao.appendChild(valor);
      cartao.appendChild(titulo);

      // Adicionar o cartão à página
      area.appendChild(cartao);
    }
  })
  .catch((erro) => console.log("Erro ao carregar jogador:", erro));
