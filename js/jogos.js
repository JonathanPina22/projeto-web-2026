fetch("dados-proliga.json")
  .then(function (resposta) {
    return resposta.json();
  })
  .then(function (dados) {
    // Procurar a tabela de resultados da Académica
    const tabelaResultados = document.getElementById("resultados-academica");

    if (tabelaResultados) {
      // Selecionar apenas os jogos realizados pela Académica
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

        const valores = [
          dataFormatada,
          "Académica Efapel vs " + adversario,
          resultadoAcademica + " - " + resultadoAdversario,
          estado,
        ];

        // Criar as células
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

      // Ordenar os jogos pela data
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

        // Mostrar o recinto
        const recinto = document.createElement("p");
        recinto.className = "mt-1 text-sm text-gray-400";
        recinto.textContent = "Recinto: " + jogo.recinto;

        informacao.appendChild(recinto);

        // Adicionar os elementos ao cartão
        cartao.innerHTML =
          '<p class="mb-4 text-sm font-bold text-red-600">PROLIGA</p>';
        cartao.appendChild(confronto);
        cartao.appendChild(informacao);

        proximosJogos.appendChild(cartao);
      }
    }
  })
  .catch(function (erro) {
    console.error("Erro ao carregar os jogos:", erro);
  });
