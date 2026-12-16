<?php
// Ligar à base de dados
require __DIR__ . '/db/ligacao.php';

// Calcular os dados de cada equipa através dos jogos realizados

$sqlClassificacao = "
    SELECT
        equipas.nome,
        COUNT(*) AS jogos,

        SUM(desempenho.vitoria) AS vitorias,
        SUM(desempenho.derrota) AS derrotas,

        SUM(desempenho.pontos_marcados)
        - SUM(desempenho.pontos_sofridos) AS diferenca,

        SUM(desempenho.vitoria * 2 + desempenho.derrota) AS pontos

    FROM equipas

    INNER JOIN (
        SELECT
            equipa_casa_id AS equipa_id,
            CASE WHEN pontos_casa > pontos_fora THEN 1 ELSE 0 END AS vitoria,
            CASE WHEN pontos_casa < pontos_fora THEN 1 ELSE 0 END AS derrota,
            pontos_casa AS pontos_marcados,
            pontos_fora AS pontos_sofridos
        FROM jogos
        WHERE estado = 'realizado'

        UNION ALL

        SELECT
            equipa_fora_id AS equipa_id,
            CASE WHEN pontos_fora > pontos_casa THEN 1 ELSE 0 END AS vitoria,
            CASE WHEN pontos_fora < pontos_casa THEN 1 ELSE 0 END AS derrota,
            pontos_fora AS pontos_marcados,
            pontos_casa AS pontos_sofridos
        FROM jogos
        WHERE estado = 'realizado'

    ) AS desempenho
        ON equipas.id = desempenho.equipa_id

    GROUP BY equipas.id, equipas.nome
    ORDER BY pontos DESC, diferenca DESC
";

$equipas = $db->query($sqlClassificacao)->fetchAll();

?>

<!doctype html>
<html lang="pt">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BasketHub | Classificação</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-[#0b0f14] text-white antialiased">

  <?php
  $paginaAtiva = 'classificacao';
  include __DIR__ . '/includes/cabecalho.php';
  ?>

  <!-- CONTEÚDO PRINCIPAL -->
  <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10">

    <!-- TABELA DE CLASSIFICAÇÃO -->
    <section class="mb-12">

      <div class="mb-6">
        <p class="mb-2 text-sm font-bold uppercase tracking-widest text-[#e50920]">
          Tabela classificativa
        </p>

        <h2 class="text-2xl font-bold sm:text-3xl">
          Classificação geral
        </h2>

        <p class="mt-2 text-sm text-gray-400">
          Classificação das equipas da Proliga Betclic.
        </p>
      </div>

      <!-- Permite deslocar a tabela horizontalmente em ecrãs pequenos. -->
      <div class="overflow-x-auto rounded-xl border border-[#252a32] bg-[#151a21]">

        <table class="w-full min-w-[650px] table-auto text-sm">

          <thead class="bg-[#0b0f14] text-[#e50920]">
            <tr>
              <th class="w-16 px-4 py-4 text-center font-bold">Pos.</th>
              <th class="px-4 py-4 text-left font-bold">Equipa</th>
              <th class="w-20 px-4 py-4 text-center font-bold">J</th>
              <th class="w-20 px-4 py-4 text-center font-bold">V</th>
              <th class="w-20 px-4 py-4 text-center font-bold">D</th>
              <th class="w-20 px-4 py-4 text-center font-bold">Pts</th>
              <th class="w-20 px-4 py-4 text-center font-bold">Dif.</th>
            </tr>
          </thead>

          <tbody>

            <?php foreach ($equipas as $indice => $equipa): ?>

              <tr class="border-t border-[#252a32] transition hover:bg-[#1c232d]
                            <?= $equipa['nome'] === 'Académica Efapel'
                              ? 'bg-[#1c232d] font-bold text-[#e50920]'
                              : '' ?>">

                <td class="px-4 py-4 text-center">
                  <?= $indice + 1 ?>
                </td>

                <td class="px-4 py-4 text-left">
                  <?= htmlspecialchars($equipa['nome']) ?>

                </td>

                <td class="px-4 py-4 text-center">
                  <?= $equipa['jogos'] ?>
                </td>

                <td class="px-4 py-4 text-center">
                  <?= $equipa['vitorias'] ?>
                </td>

                <td class="px-4 py-4 text-center">
                  <?= $equipa['derrotas'] ?>
                </td>

                <td class="px-4 py-4 text-center font-bold">
                  <?= $equipa['pontos'] ?>
                </td>

                <td class="px-4 py-4 text-center">
                  <?= $equipa['diferenca'] ?>
                </td>

              </tr>

            <?php endforeach; ?>

            <?php if (empty($equipas)): ?>

              <tr>
                <td colspan="7" class="p-6 text-center text-gray-400">
                  Ainda não existem dados para apresentar na classificação.
                </td>
              </tr>

            <?php endif; ?>

          </tbody>

        </table>

      </div>

      <p class="mt-3 text-xs text-gray-500">
        J = Jogos · V = Vitórias · D = Derrotas · Pts = Pontos · Dif. = Diferença de pontos.
      </p>

      <p class="mt-2 text-xs text-gray-500">
        Em ecrãs pequenos, desliza horizontalmente para consultar todas as colunas.
      </p>

    </section>

  </main>

  <!-- RODAPÉ -->
  <footer class="border-t border-[#252a32] bg-[#151a21] p-6">

    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 sm:flex-row">

      <h2 class="text-xl font-bold text-[#e50920]">
        BasketHub
      </h2>

      <p class="text-sm text-gray-500">
        Basquetebol português
      </p>

    </div>

    <p class="mt-6 text-center text-sm text-gray-500">
      2026 BasketHub
    </p>

  </footer>

</body>

</html>