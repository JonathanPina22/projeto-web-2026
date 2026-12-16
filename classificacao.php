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

<body class="bg-black text-white">
  <!-- CABEÇALHO -->
  <header class="bg-gray-900 p-4">
    <div
      class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 md:flex-row">
      <!-- LOGO E NOME -->
      <a href="index.php" class="flex items-center gap-2">
        <img src="logo web.png" alt="Logo BasketHub" class="h-10 w-10" />

        <span class="text-2xl font-bold text-red-600"> BasketHub </span>
      </a>

      <nav
        class="flex flex-wrap justify-center gap-x-5 gap-y-3 text-sm sm:text-base">
        <a href="index.php" class="hover:text-red-600">Início</a>
        <a href="jogos.php" class="hover:text-red-600">Jogos</a>
        <a href="classificacao.php" class="text-red-600">Classificação</a>
        <a href="equipa.php" class="hover:text-red-600">Equipa</a>
        <a href="noticias.php" class="hover:text-red-600">Notícias</a>
      </nav>
    </div>
  </header>

  <!-- CONTEÚDO PRINCIPAL -->
  <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6">


    <!-- TABELA DE CLASSIFICAÇÃO -->
    <section class="mb-12">
      <div class="mb-6">
        <h2 class="text-2xl font-bold">Classificação geral</h2>

        <p class="mt-2 text-sm text-gray-400">
          Classificação das equipas da Proliga Betclic.
        </p>
      </div>

      <!-- Permite deslocar a tabela horizontalmente em ecrãs pequenos. -->
      <div class="overflow-x-auto rounded-lg border border-gray-700">
        <table class="w-full min-w-[650px] table-auto text-sm">
          <thead class="bg-gray-900 text-red-600">
            <tr>
              <th class="w-16 px-4 py-3 text-center">Pos.</th>
              <th class="px-4 py-3 text-left">Equipa</th>
              <th class="w-20 px-4 py-3 text-center">J</th>
              <th class="w-20 px-4 py-3 text-center">V</th>
              <th class="w-20 px-4 py-3 text-center">D</th>
              <th class="w-20 px-4 py-3 text-center">Pts</th>
              <th class="w-20 px-4 py-3 text-center">Dif.</th>
            </tr>
          </thead>

          <tbody>
            <?php foreach ($equipas as $indice => $equipa): ?>

              <tr class="border-t border-gray-700
            <?= $equipa['nome'] === 'Académica Efapel'
                ? 'bg-gray-900 font-bold text-red-600'
                : '' ?>">

                <td class="px-4 py-3 text-center">
                  <?= $indice + 1 ?>
                </td>

                <td class="px-4 py-3 text-left">
                  <?= htmlspecialchars($equipa['nome']) ?>
                </td>

                <td class="px-4 py-3 text-center">
                  <?= $equipa['jogos'] ?>
                </td>

                <td class="px-4 py-3 text-center">
                  <?= $equipa['vitorias'] ?>
                </td>

                <td class="px-4 py-3 text-center">
                  <?= $equipa['derrotas'] ?>
                </td>

                <td class="px-4 py-3 text-center">
                  <?= $equipa['pontos'] ?>
                </td>

                <td class="px-4 py-3 text-center">
                  <?= $equipa['diferenca'] ?>
                </td>

              </tr>

            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>

  <!-- RODAPÉ -->
  <footer class="border-t border-gray-700 bg-gray-900 p-6">
    <div
      class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 sm:flex-row">
      <h2 class="text-xl font-bold text-red-600">BasketHub</h2>
      <p class="text-sm text-gray-500">Basquetebol português</p>
    </div>

    <p class="mt-6 text-center text-sm text-gray-500">2026 BasketHub</p>
  </footer>
</body>

</html>