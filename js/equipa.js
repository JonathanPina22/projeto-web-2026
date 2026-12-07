fetch("dados-equipa.json")
  .then((resposta) => resposta.json())
  .then((dados) => {
    const tabela = document.getElementById("tabela-estatisticas");

    for (let i = 0; i < dados.jogadores.length; i++) {
      const jogador = dados.jogadores[i];
      const estatisticas = jogador.estatisticas;

      const linha = document.createElement("tr");

      linha.innerHTML = `
                <td class="p-4">${jogador.nome}</td>
                <td class="p-4 text-center">${estatisticas.jogos}</td>
                <td class="p-4 text-center">${estatisticas.pontos}</td>
                <td class="p-4 text-center">${estatisticas.ressaltos}</td>
                <td class="p-4 text-center">${estatisticas.assistencias}</td>
            `;

      tabela.appendChild(linha);
    }
  })
  .catch((erro) => console.log("Erro ao carregar estatísticas:", erro));
