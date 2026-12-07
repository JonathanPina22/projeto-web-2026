fetch("dados-proliga.json")
  .then(function (resposta) {
    return resposta.json();
  })
  .then(function (dados) {
    // Contadores da Académica
    let vitoriasAcademica = 0;
    let derrotasAcademica = 0;

    // Percorrer todos os jogos uma única vez
    for (let i = 0; i < dados.jogos.length; i++) {
      const jogo = dados.jogos[i];

      // Ignorar jogos ainda não realizados
      if (jogo.estado !== "realizado") {
        continue;
      }

      // Verificar quem ganhou
      if (jogo.pontosCasa > jogo.pontosFora) {
        console.log("Vencedor: " + jogo.casa);
      } else if (jogo.pontosFora > jogo.pontosCasa) {
        console.log("Vencedor: " + jogo.fora);
      } else {
        console.log("Empate!");
      }

      // Verificar se a Académica participou no jogo
      if (jogo.casa === "Académica Efapel") {
        if (jogo.pontosCasa > jogo.pontosFora) {
          vitoriasAcademica++;
        } else if (jogo.pontosCasa < jogo.pontosFora) {
          derrotasAcademica++;
        }
      } else if (jogo.fora === "Académica Efapel") {
        if (jogo.pontosFora > jogo.pontosCasa) {
          vitoriasAcademica++;
        } else if (jogo.pontosFora < jogo.pontosCasa) {
          derrotasAcademica++;
        }
      }
    }

    // Mostrar os resultados na consola
    console.log("Vitórias da Académica: " + vitoriasAcademica);
    console.log("Derrotas da Académica: " + derrotasAcademica);

    // Procurar a tabela da página de classificação
    const tabela = document.getElementById("tabela-classificacao");

    // Só executar se estivermos na página classificacao.html
    if (tabela) {
      // Atualizar os dados de cada equipa através dos resultados

      // Calcular a classificação através dos resultados dos jogos
      for (let i = 0; i < dados.classificacao.length; i++) {
        const equipa = dados.classificacao[i];

        // Inicializar os contadores
        let vitorias = 0;
        let derrotas = 0;
        let pontosMarcados = 0;
        let pontosSofridos = 0;

        // Percorrer todos os jogos
        for (let j = 0; j < dados.jogos.length; j++) {
          const jogo = dados.jogos[j];
          // Ignorar jogos que ainda não foram realizados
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

        // Calcular os pontos da classificação
        equipa.pontos = vitorias * 2 + derrotas;

        // Guardar os pontos marcados e sofridos
        equipa.pontosMarcados = pontosMarcados;
        equipa.pontosSofridos = pontosSofridos;
        equipa.diferenca = pontosMarcados - pontosSofridos;
      }

      // Ordenar a classificação pelos pontos e pela diferença pontual
      dados.classificacao.sort(function (a, b) {
        // Primeiro critério: pontos da classificação
        if (b.pontos !== a.pontos) {
          return b.pontos - a.pontos;
        }

        // Segundo critério: diferença entre pontos marcados e sofridos
        return b.diferenca - a.diferenca;
      });

      // Percorrer todas as equipas do JSON
      for (let i = 0; i < dados.classificacao.length; i++) {
        const equipa = dados.classificacao[i];

        // Criar uma nova linha
        const linha = document.createElement("tr");

        // Criar as células com os dados da equipa
        const valores = [
          i + 1,
          equipa.nome,
          equipa.jogos,
          equipa.vitorias,
          equipa.derrotas,
          equipa.pontos,
          equipa.diferenca,
        ];

        // Criar uma célula para cada valor
        for (let j = 0; j < valores.length; j++) {
          const celula = document.createElement("td");

          celula.textContent = valores[j];

          // Definir o alinhamento de cada coluna
          if (j === 1) {
            // Nome da equipa alinhado à esquerda
            celula.className = "px-4 py-3 text-left";
          } else {
            // Restantes valores centrados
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

        // Adicionar a linha à tabela
        tabela.appendChild(linha);
      }
    }

    // Procurar a tabela de resultados da Académica
    const tabelaResultados = document.getElementById("resultados-academica");

    if (tabelaResultados) {
      // Selecionar apenas os jogos da Académica
      const jogosAcademica = dados.jogos.filter(function (jogo) {
        return (
          jogo.estado === "realizado" &&
          (jogo.casa === "Académica Efapel" || jogo.fora === "Académica Efapel")
        );
      });
      // Ordenar os jogos do mais recente para o mais antigo
      jogosAcademica.sort(function (a, b) {
        return b.data.localeCompare(a.data);
      });

      // Percorrer os jogos encontrados
      for (let i = 0; i < jogosAcademica.length; i++) {
        const jogo = jogosAcademica[i];

        // Identificar o adversário e o resultado
        let adversario;
        let resultadoAcademica;
        let resultadoAdversario;

        if (jogo.casa === "Académica Efapel") {
          adversario = jogo.fora;
          resultadoAcademica = jogo.pontosCasa;
          resultadoAdversario = jogo.pontosFora;
        } else {
          adversario = jogo.casa;
          resultadoAcademica = jogo.pontosFora;
          resultadoAdversario = jogo.pontosCasa;
        }

        // Determinar se foi vitória ou derrota
        let estado;

        if (resultadoAcademica > resultadoAdversario) {
          estado = "Vitória";
        } else {
          estado = "Derrota";
        }

        // Converter a data para o formato português
        const partesData = jogo.data.split("-");
        const dataFormatada =
          partesData[2] + "/" + partesData[1] + "/" + partesData[0];

        // Criar uma linha da tabela
        const linha = document.createElement("tr");
        linha.className = "border-t border-gray-700";

        // Criar as células
        const valores = [
          dataFormatada,
          "Académica Efapel vs " + adversario,
          resultadoAcademica + " - " + resultadoAdversario,
          estado,
        ];

        for (let j = 0; j < valores.length; j++) {
          const celula = document.createElement("td");
          celula.textContent = valores[j];
          celula.className = "p-4";

          if (j === 2) {
            celula.className += " text-center font-bold";
          }

          if (j === 3) {
            celula.className += " text-center";

            if (estado === "Vitória") {
              celula.className += " text-green-500";
            } else {
              celula.className += " text-red-500";
            }
          }

          linha.appendChild(celula);
        }

        // Adicionar a linha à tabela
        tabelaResultados.appendChild(linha);
      }
    }

    // Procurar a área dos próximos jogos
    const proximosJogos = document.getElementById("proximos-jogos");

    if (proximosJogos) {
      // Selecionar os jogos futuros da Académica
      const jogosFuturos = dados.jogos.filter(function (jogo) {
        return (
          jogo.estado === "por disputar" &&
          (jogo.casa === "Académica Efapel" || jogo.fora === "Académica Efapel")
        );
      });

      // Ordenar os jogos pela data, do mais próximo para o mais distante
      jogosFuturos.sort(function (a, b) {
        return a.data.localeCompare(b.data);
      });

      // Percorrer os próximos jogos
      for (let i = 0; i < jogosFuturos.length; i++) {
        const jogo = jogosFuturos[i];

        // Converter a data para o formato português
        const partesData = jogo.data.split("-");
        const dataFormatada =
          partesData[2] + "/" + partesData[1] + "/" + partesData[0];

        // Criar o cartão do jogo
        const cartao = document.createElement("article");
        cartao.className =
          "flex h-full min-h-[230px] flex-col rounded-lg border border-gray-700 bg-gray-900 p-5";

        // Identificar as equipas
        const equipaCasa = document.createElement("h3");
        equipaCasa.className =
          "min-w-0 text-left text-sm font-bold break-words";
        equipaCasa.textContent = jogo.casa;

        const vs = document.createElement("span");
        vs.className = "shrink-0 text-sm text-gray-500";
        vs.textContent = "VS";

        const equipaFora = document.createElement("h3");
        equipaFora.className =
          "min-w-0 text-right text-sm font-bold break-words";
        equipaFora.textContent = jogo.fora;

        // Criar a área com as equipas
        const confronto = document.createElement("div");
        confronto.className =
          "mt-2 grid flex-1 grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)] items-center gap-3";
        confronto.appendChild(equipaCasa);
        confronto.appendChild(vs);
        confronto.appendChild(equipaFora);

        // Criar a área com a data e hora
        const informacao = document.createElement("div");
        informacao.className = "mt-auto border-t border-gray-700 pt-4";

        const data = document.createElement("p");
        data.className = "text-sm text-gray-400";
        data.textContent = "Data: " + dataFormatada;

        const hora = document.createElement("p");
        hora.className = "mt-1 text-sm text-gray-400";
        hora.textContent = "Hora: " + jogo.hora;

        informacao.appendChild(data);
        informacao.appendChild(hora);
        // Mostrar o recinto do encontro
        const recinto = document.createElement("p");
        recinto.className = "mt-1 text-sm text-gray-400";
        recinto.textContent = "Recinto: " + jogo.recinto;

        informacao.appendChild(recinto);

        // Adicionar os elementos ao cartão
        cartao.innerHTML =
          '<p class="mb-4 text-sm font-bold text-red-600">PROLIGA</p>';
        cartao.appendChild(confronto);
        cartao.appendChild(informacao);

        // Adicionar o cartão à página
        proximosJogos.appendChild(cartao);
      }
    }

    // Lista de equipas da página inicial, se existir
    const lista = document.getElementById("lista-equipas");

    if (lista) {
      for (let i = 0; i < dados.classificacao.length; i++) {
        const equipa = dados.classificacao[i];

        const elemento = document.createElement("li");
        elemento.textContent = equipa.nome;
        lista.appendChild(elemento);
      }
    }
  });
