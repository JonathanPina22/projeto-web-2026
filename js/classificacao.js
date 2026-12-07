fetch("dados-proliga.json")
  .then(function (resposta) {
    return resposta.json();
  })
  .then(function (dados) {
    // Procurar a tabela da página de classificação
    const tabela = document.getElementById("tabela-classificacao");

    // Só executar se estivermos na página classificacao.html
    if (tabela) {
      // Calcular a classificação através dos resultados dos jogos
      for (let i = 0; i < dados.classificacao.length; i++) {
        const equipa = dados.classificacao[i];

        let vitorias = 0;
        let derrotas = 0;
        let pontosMarcados = 0;
        let pontosSofridos = 0;

        // Percorrer todos os jogos
        for (let j = 0; j < dados.jogos.length; j++) {
          const jogo = dados.jogos[j];

          // Ignorar jogos ainda não realizados
          if (jogo.estado !== "realizado") {
            continue;
          }

          // Verificar se a equipa jogou em casa
          if (jogo.casa === equipa.nome) {
            pontosMarcados += jogo.pontosCasa;
            pontosSofridos += jogo.pontosFora;

            if (jogo.pontosCasa > jogo.pontosFora) {
              vitorias++;
            } else {
              derrotas++;
            }
          }

          // Verificar se a equipa jogou fora
          else if (jogo.fora === equipa.nome) {
            pontosMarcados += jogo.pontosFora;
            pontosSofridos += jogo.pontosCasa;

            if (jogo.pontosFora > jogo.pontosCasa) {
              vitorias++;
            } else {
              derrotas++;
            }
          }
        }

        // Atualizar os dados da equipa
        equipa.vitorias = vitorias;
        equipa.derrotas = derrotas;
        equipa.jogos = vitorias + derrotas;
        equipa.pontos = vitorias * 2 + derrotas;
        equipa.pontosMarcados = pontosMarcados;
        equipa.pontosSofridos = pontosSofridos;
        equipa.diferenca = pontosMarcados - pontosSofridos;
      }

      // Ordenar a classificação
      dados.classificacao.sort(function (a, b) {
        if (b.pontos !== a.pontos) {
          return b.pontos - a.pontos;
        }

        return b.diferenca - a.diferenca;
      });

      // Construir a tabela
      for (let i = 0; i < dados.classificacao.length; i++) {
        const equipa = dados.classificacao[i];
        const linha = document.createElement("tr");

        const valores = [
          i + 1,
          equipa.nome,
          equipa.jogos,
          equipa.vitorias,
          equipa.derrotas,
          equipa.pontos,
          equipa.diferenca,
        ];

        for (let j = 0; j < valores.length; j++) {
          const celula = document.createElement("td");
          celula.textContent = valores[j];

          if (j === 1) {
            celula.className = "px-4 py-3 text-left";
          } else {
            celula.className = "px-4 py-3 text-center";
          }

          linha.appendChild(celula);
        }

        // Destacar a Académica
        if (equipa.nome === "Académica Efapel") {
          linha.className = "bg-gray-900 font-bold text-red-600";
        } else {
          linha.className = "border-t border-gray-700";
        }

        tabela.appendChild(linha);
      }
    }
  })
  .catch(function (erro) {
    console.error("Erro ao carregar a classificação:", erro);
  });
